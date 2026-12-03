<?php declare(strict_types=1); namespace users;

use Exception;
use database\Query;
use email\SendMail;
use http\RequestHelper;
use http\ResponseHelper;
use users\Users;

class Auth
{
  function login():never
  {
    RequestHelper::checkAllowedBody(['email', 'password']);
    $body = RequestHelper::getJsonBody();

    $result = Query::select([
      'table' => 'users',
      'fields' => ['user_id', 'password', 'status'],
      'where' => ["email = :e" => ["e" => $body['email']]]
    ])->get();

    if ($result === null)
      ResponseHelper::invalidRequest("Invalid email");

    if (!password_verify($body['password'], $result['password']))
      ResponseHelper::invalidRequest("Wrong email or password");

    if ($result['status'] === 'pending')
      ResponseHelper::forbidden("Email not verify");

    $result = Query::select([
      'table' => 'users',
      'fields' => ['user_id', 'username', 'fullname', 'email', 'created_at'],
      'where' => ["user_id = :u" => ["u" => $result['user_id']]]
    ])->get();

    $_SESSION['user_id'] = $result['user_id'];
    $_SESSION['email'] = $result['user_id'];
    ResponseHelper::success("Login success", $result);
  }

  function register():never
  {
    RequestHelper::checkAllowedBody(['email', 'password', 'username']);
    $body = RequestHelper::getJsonBody();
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
      ResponseHelper::created("Create user successfully");

    }catch(Exception $e) {
      $mysqlErrorCode = $e->errorInfo[1] ?? null;
      $mysqlErrorMessage = $e->errorInfo[2] ?? '';

      if ($mysqlErrorCode === 1062) {
        if (str_contains($mysqlErrorMessage, 'email'))
          ResponseHelper::conflict("Email already exists");
        if (str_contains($mysqlErrorMessage, 'username'))
          ResponseHelper::conflict("Username already exists");
      }
      throw $e;
    }
  }

  function logout():never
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
    ResponseHelper::deleted();
  }
}
