<?php declare(strict_types=1); namespace users;

use database\Query;
use email\SendMail;
use http\Response;
use http\ApiException;
use http\JsonBody;
use users\Users;

class PasswordReset
{
  //@param array $require
  //@param array $body
  function checkbody(array $body, array $require):void
  {
    foreach ($require as $key => $keymap){
      if (!isset($body[$keymap]))
        throw new ApiException(400, [
          'message' => 'Bad request',
          'error' => "NULL_ARGUMENT"
        ]);
    }
  }

  function resetPassword():Response
  {
    $body = JsonBody::get();
    $this->checkbody($body, ['token', 'password']);
    $time = date('Y-m-d H:i:s');

    $result = Query::select([
      'table' => 'verify',
      'fields' => ['user_id'],
      'where' => ['token = :t and verify_type = :p' => [ 't' => $body['token'], 'p' => 'password' ]]
    ])->get();

    if ($result === null)
      throw new ApiException(400, [
        'message' => 'Invalid token',
        'error' => 'WRONG_TOKEN'
      ]);

    $result = Query::select([
      'table' => 'verify',
      'fields' => ['user_id'],
      'where' => ['token = :t and verify_type = :p and expired_at > :time' => [
        't' => $body['token'],
        'p' => 'password',
        'time' => $time
      ]]
    ])->get();

    if ($result === null)
      throw new ApiException(410, [
        'message' => 'Token expired',
        'error' => 'TOKEN_EXPIRED'
      ]);

    Query::update([
      'table' => 'users',
      'set' => ['password' => password_hash($body['password'], PASSWORD_DEFAULT)],
      'where' => ['user_id = :u' => ['u' => $result['user_id']]]
    ]);

    Query::delete([
      'table' => 'verify',
      'where' => ['user_id = :u and verify_type = :p' => ['u' => $result['user_id'], 'p' => 'password']]
    ]);
    return new Response(200, "Reset password success");
  }

  function resendReset():Response
  {
    $body = JsonBody::get();
    $this->checkbody($body, ['email']);

    $result = Query::select([
      'table' => 'users',
      'fields' => 'user_id',
      'where' => ['email = :e' => ['e' => $body['email']]]
    ])->get();

    if ($result === null)
      throw new ApiException(400, [
        'message' => 'User not found',
        'error' => 'WRONG_EMAIL'
      ]);

    $token = Users::uuid();
    $expired_time = date('Y-m-d H:i:s', strtotime("+3 minutes"));

    Query::insert([
      'table' => 'verify',
      'set' => [
        'user_id' => $result['user_id'],
        'token' => $token,
        'expired_at' => $expired_time,
        'verify_type' => 'password'
      ],
      'on_duplicate' => ['token' => $token, 'expired_at' => $expired_time]
    ]);
    SendMail::send($body['email'], $token, 'reset');
    return new Response(200, 'Resend reset password success');
  }

  function resetValidCheck():Response
  {
    $body = $_GET;
    $this->checkbody($body, ['token']);
    $time = date('Y-m-d H:i:s');

    $result = Query::select([
      'table' => 'verify',
      'fields' => ['user_id'],
      'where' => ['token = :t and verify_type = :p' => [ 't' => $body['token'], 'p' => 'password' ]]
    ])->get();

    if ($result === null)
      throw new ApiException(400, [
        'message' => 'Invalid token',
        'error' => 'WRONG_TOKEN'
      ]);

    $result = Query::select([
      'table' => 'verify',
      'fields' => ['user_id'],
      'where' => ['token = :t and verify_type = :p and expired_at > :time' => [
        't' => $body['token'],
        'p' => 'password',
        'time' => $time
      ]]
    ])->get();

    if ($result === null)
      throw new ApiException(410, [
        'message' => 'Token expired',
        'error' => 'TOKEN_EXPIRED'
      ]);

    return new Response(200, "Valid token");
  }
}
