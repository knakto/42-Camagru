<?php declare(strict_types=1); namespace users;

use database\Query;
use email\SendMail;
use users\Users;
use http\ResponseHelper;
use http\RequestHelper;

class PasswordReset
{
  function resetPassword():never
  {
    RequestHelper::checkAllowedBody(['token', 'password']);
    $body = RequestHelper::getJsonBody();
    $time = date('Y-m-d H:i:s');

    $findAll = Query::select([
      'table' => 'verify',
      'fields' => ['user_id'],
      'where' => ['token = :t and verify_type = :p' => [ 't' => $body['token'], 'p' => 'password' ]]
    ])->get();

    if ($findAll === null)
      ResponseHelper::invalidRequest("Invalid token");

    $findWithDate = Query::select([
      'table' => 'verify',
      'fields' => ['user_id'],
      'where' => ['token = :t and verify_type = :p and expired_at > :time' => [
        't' => $body['token'],
        'p' => 'password',
        'time' => $time
      ]]
    ])->get();

    if ($findWithDate === null)
      ResponseHelper::gone("Token expired");

    Query::update([
      'table' => 'users',
      'set' => ['password' => password_hash($body['password'], PASSWORD_DEFAULT)],
      'where' => ['user_id = :u' => ['u' => $findWithDate['user_id']]]
    ]);

    Query::delete([
      'table' => 'verify',
      'where' => ['user_id = :u and verify_type = :p' => ['u' => $findWithDate['user_id'], 'p' => 'password']]
    ]);
    ResponseHelper::success("Reset password successfully");
  }

  function resendReset():never
  {
    RequestHelper::checkAllowedBody(['email']);
    $body = RequestHelper::getJsonBody();

    $result = Query::select([
      'table' => 'users',
      'fields' => 'user_id',
      'where' => ['email = :e' => ['e' => $body['email']]]
    ])->get();

    if ($result === null)
      ResponseHelper::invalidRequest("Missing user");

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
    ResponseHelper::success("Resend reset password successfully");
  }
}
