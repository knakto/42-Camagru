<?php declare(strict_types=1); namespace users;

use Exception;
use database\Query;
use email\SendMail;
use http\ApiException;
use http\Response;
use http\JsonBody;
use users\Users;

class Auth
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

  function login():Response
  {
    $body = JsonBody::get();
    $this->checkbody($body, ["email", 'password']);

    $result = Query::select([
      'table' => 'users',
      'fields' => ['user_id', 'password', 'status'],
      'where' => ["email = :e" => ["e" => $body['email']]]
    ])->get();

    if ($result === null)
      throw new ApiException(400, [
        "message" => 'Invalid email',
        'error' => 'EMAIL_NOT_FOUND'
      ]);

    if (!password_verify($body['password'], $result['password']))
      throw new ApiException(400, [
        "message" => 'Invalid request',
        'error' => 'WRONG_EMAIL_OR_PASSWORD'
      ]);

    if ($result['status'] === 'pending')
      throw new ApiException(403, [
        "message" => "Please verify your email before logging in",
        'error' => 'EMAIL_NOT_VERIFIED'
      ]);

    $result = Query::select([
      'table' => 'users',
      'fields' => ['user_id', 'username', 'fullname', 'email', 'created_at'],
      'where' => ["user_id = :u" => ["u" => $result['user_id']]]
    ])->get();

    $_SESSION['user_id'] = $result['user_id'];
    $_SESSION['email'] = $result['user_id'];
    return new Response(200, "Login success.", $result);
  }

  function register():Response
  {
    $body = JsonBody::get();
    $this->checkbody($body, ["email", 'password', 'username']);
    $token = Users::uuid();
    $id = Users::uuid();

    try {

      Query::insert([
        'table' => 'users',
        'set' => [
          'user_id' => $id,
          'username' => $body['username'],
          'fullname' => $body['username'],
          'email' => $body['email'],
          'profile_image' => '/profile',
          'password' => password_hash($body['password'], PASSWORD_DEFAULT),
        ]
      ]);

      Query::insert([
        'table' => 'settings',
        'set' => [
          'user_id' => $id,
        ]
      ]);

      Query::insert([
        'table' => 'verify',
        'set' => [
          'user_id' => $id,
          'token' => $token,
          'expired_at' => date('Y-m-d H:i:s', strtotime("+3 minutes")),
          'verify_type' => 'email'
        ]
      ]);

      SendMail::send($body['email'], $token);
      return new Response(201, "Create user success");

    }catch(Exception $e) {
      $mysqlErrorCode = $e->errorInfo[1] ?? null;
      $mysqlErrorMessage = $e->errorInfo[2] ?? '';

      if ($mysqlErrorCode === 1062) {
        if (str_contains($mysqlErrorMessage, 'email'))
          throw new ApiException(409, [
            'message' => 'Email already exists',
            'error' => "DATA_CONFLICT",
            'conflict' => 'email'
          ]);
        if (str_contains($mysqlErrorMessage, 'username'))
          throw new ApiException(409, [
            'message' => 'Username already exists',
            'error' => "DATA_CONFLICT",
            'conflict' => 'username'
          ]);
      }
      throw $e;
    }
  }

  function logout():Response
  {
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
      $params = session_get_cookie_params();

      setcookie(
        session_name(),
        "",
        time() - 3600,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
      );
    }

    session_destroy();
    return new Response(204);
  }
}
