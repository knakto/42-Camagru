<?php declare(strict_types=1); namespace email;

use database\Query;
use email\SendMail;
use users\Users;
use http\ResponseHelper;
use http\RequestHelper;

class EmailVerify
{
  function emailVerify():never
  {
    RequestHelper::checkAllowedBody(['token']);
    $body = RequestHelper::getJsonBody();
    $time = date('Y-m-d H:i:s');

    $result = Query::select([
      'table' => 'verify',
      'fields' => ['user_id'],
      'where' => ['token = :t and verify_type = :p' => [ 't' => $body['token'], 'p' => 'email' ]]
    ])->get();

    if ($result === null)
      ResponseHelper::invalidRequest("Invalid token");

    $result = Query::select([
      'table' => 'verify',
      'fields' => ['user_id'],
      'where' => ['token = :t and verify_type = :p and expired_at > :time' => [
        't' => $body['token'],
        'p' => 'email',
        'time' => $time
      ]]
    ])->get();

    if ($result === null)
      ResponseHelper::gone("Token expired");

    Query::update([
      'table' => 'users',
      'set' => ['status' => 'active'],
      'where' => ['user_id = :u' => ['u' => $result['user_id']]]
    ]);

    Query::delete([
      'table' => 'verify',
      'where' => ['user_id = :u and verify_type = :p' => ['u' => $result['user_id'], 'p' => 'email']]
    ]);
    ResponseHelper::success("Email verification successfully");
  }

  function resendVerify():never
  {
    RequestHelper::checkAllowedBody(['email'], 'session');
    $body = $_SESSION;

    $result = Query::select([
      'table' => 'users',
      'fields' => 'user_id',
      'where' => ['email = :e' => ['e' => $body['email']]]
    ])->get();

    if ($result === null)
      ResponseHelper::invalidRequest("Missiong user");

    $token = Users::uuid();
    $expired_time = date('Y-m-d H:i:s', strtotime("+3 minutes"));

    Query::insert([
      'table' => 'verify',
      'set' => [
        'user_id' => $result['user_id'],
        'token' => $token,
        'expired_at' => $expired_time,
        'verify_type' => 'email'
      ],
      'on_duplicate' => ['token' => $token, 'expired_at' => $expired_time]
    ]);
    SendMail::send($body['email'], $token, 'verify');
    ResponseHelper::success("Resend email verification successfully");
  }
}
