<?php declare(strict_types=1); namespace user;

use email\SendMail;
use http\Http;
require_once __DIR__ . "/UserService.php";
define("EXPIRE_TIME", "3");

class User {

  private function __construct()
  {
  }

  private static function badRequest():void
  {
    Http::res(400)
      ->success(false)
      ->message("Invalid paramiter")
      ->send();
  }

  private static function notFound():void
  {
    Http::res(404)
      ->success(false)
      ->message("Not found")
      ->send();
  }

  private static function tokenExpire():void
  {
    Http::res(401)
      ->success(false)
      ->message("Token expired")
      ->send();
  }

  //@param array $data
  private static function success(string $message, array|null $data = null):void
  {
    $response = Http::res(200)
      ->success(true)
      ->message($message);

    if ($data !== null)
      $response->data($data);

    $response->send();
  }

  //@param $data
  public static function register($data):void {
    if ($data === null || !isset($data['username']) || !isset($data['email']) || !isset($data['password']))
      self::badRequest();

    $username = $data['username'];
    $email = $data['email'];
    $password = $data['password'];

    $token = uuid();
    dbAddUser($username, $email, $password, $token, EXPIRE_TIME);
    $mail = new SendMail();
    $mail->sendingVerification($email, $token);
    Http::res(201)
      ->success(true)
      ->message("Create user success")
      ->send();
  }

  //@param $data
  public static function login($data):void {
    if ($data === null || !isset($data['email']) || !isset($data['password']))
      self::badRequest();

    $email = $data['email'];
    $password = $data['password'];

    $res = dbFindUserByEmail($email, ["password", "user_id", "status"]);
    if (!isset($res['password']))
      Http::res(401)
        ->success(true)
        ->message("Wrong email or password")
        ->send();
    if (!password_verify($password, $res['password']))
      Http::res(401)
        ->success(true)
        ->message("Wrong email or password")
        ->send();
    if ($res['status'] != 'active')
    {
      $_SESSION['email'] = $email;
      $_SESSION['password'] = $password;
      self::success("Accout status pending", ["status" => "pending"]);
    }

    $_SESSION['email'] = $email;
    $_SESSION['password'] = $password;
    $_SESSION['user_id'] = $res['user_id'];
    self::success("Login success", ["status" => "success", "session" => session_id()]);
  }

  /**
   * @param $_GET['verify_token']
   */
  public static function verify():void {
    $token = $_GET['verify_token'] ?? "";
    $current_time = date('Y-m-d H:i:s');

    $res = dbFindUserByToken($token, "verify", ["user_id", "status"],
      ["verify_expired_at > :datetime" => ["datetime" => $current_time]]);
    if (empty($res))
    {
      $res = dbFindUserByToken($token, "verify", ["user_id", "status"]);
      if (!empty($res))
      {
        if ($res['status'] == "active")
          self::success("Already verify", ["status" => "success"]);
      }
      self::tokenExpire();
    }
    dbUpdateUser($res['user_id'], ["status" => "active"]);
    self::success("Verify success");
  }

  public static function resetVerifyToken():void {
    $email = $_SESSION["email"];
    $password = $_SESSION["password"];

    if (!isset($email) || !isset($password))
      self::badRequest();

    $res = dbFindUserByEmail($email, ["password", "user_id"]);
    if (!isset($res['password']))
      Http::res(401)
        ->success(true)
        ->message("Authentication require")
        ->send();
    if (!password_verify($password, $res['password']))
      Http::res(401)
        ->success(true)
        ->message("Authentication require")
        ->send();

    $token = uuid();
    $expired_time = date('Y-m-d H:i:s', strtotime("+".EXPIRE_TIME." minutes"));
    dbUpdateUser($res['user_id'], ["verify_token" => $token, "verify_expired_at" => $expired_time]);
    $mail = new SendMail();
    $mail->sendingVerification($email, $token);
    self::success("Reset verification success");
  }

  /**
   * @param $_SESSION['user_id']
   */
  public static function logout(): void {
    session_destroy();
    self::success("Logout success");
  }

  public static function getSelf():void
  {
    $fields = ["users.username", "users.email", "settings.notification_email"];
    $where = ["users.user_id = settings.user_id and users.status = :status" => ["status" => "active"]];
    $join = ["settings" => "settings.user_id = users.user_id"];
    $user_id = $_SESSION['user_id'] ?? "";
    $res = dbFindUserById($user_id, $fields, $where, $join);
    if (empty($res))
      self::notFound();
    self::success("Get user data success", $res);
  }

  public static function getUser(string $username = ""):void
  {
    if (empty($username))
      self::badRequest();
    $fields = ["username"];
    $where = ["status = :status" => ["status" => 'active']];
    $res = dbFindUserByName($username, $fields, $where);
    if (empty($res))
      self::notFound();
    self::success("Get self data success", $res);
  }

  //@param $data
  public static function resetRequest($data):void
  {
    if (!isset($data['email']))
      self::badRequest();

    $email = $data["email"];
    $res = dbFindUserByEmail($email, ["user_id"]);
    if (empty($res))
      self::notFound();

    $token = uuid();
    $expired_time = date('Y-m-d H:i:s', strtotime("+".EXPIRE_TIME." minutes"));
    $res = dbUpdateUser($res['user_id'], ["reset_token" => $token, "reset_expired_at" => $expired_time]);
    $mail = new SendMail();
    $mail->sendingResetPassword($email, $token);
    self::success("Sending request password token");
  }

  //@param $data
  public static function resetPassword($data):void
  {
    if (!isset($data['reset_token']) || !isset($data['new_password']))
      self::badRequest();

    $token = $data['reset_token'];
    $password = $data['new_password'];
    $current_time = date('Y-m-d H:i:s');

    $res = dbFindUserByToken($token, "reset", ["user_id"],
      ["reset_expired_at > :datetime" => ["datetime" => $current_time]]);
    if (empty($res))
    {
      $check = dbFindUserByToken($token, "reset", ["user_id"]);
      if (empty($check))
        self::notFound();
      self::tokenExpire();
    }


    dbUpdateUser($res['user_id'], ["password" => password_hash($password, PASSWORD_DEFAULT), "reset_token" => uuid()]);
    self::success("Reset password success");
  }

  //@param $data
  public static function resetExpireCheck($data):void
  {
    if (!isset($data['reset_token']))
      self::badRequest();

    $token = $data['reset_token'];
    $current_time = date('Y-m-d H:i:s');

    $res = dbFindUserByToken($token, "reset", ["user_id"],
      ["reset_expired_at > :datetime" => ["datetime" => $current_time]]);
    if (empty($res))
    {
      $check = dbFindUserByToken($token, "reset", ["user_id"]);
      if (empty($check))
        self::notFound();
      self::tokenExpire();
    }
    self::success("Valid reset token");
  }
}
