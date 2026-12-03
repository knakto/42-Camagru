<?php declare(strict_types=1); namespace http;

class ResponseHelper
{
  static function error(
    int $error_code, 
    string $message, 
    string $error
  ): never
  {
    http_response_code($error_code);
    header("Content-Type: application/json; charset=utf-8");

    $response = [
      'success' => false,
      'message' => $message,
      'error' => $error,
      'data' => null
    ];

    echo json_encode($response);
    exit();
  }

  //@* @param array $body
  static function normal(
    int $code, 
    string $message = "", 
    array | null $body = null
  ): never
  {
    http_response_code($code);
    header("Content-Type: application/json; charset=utf-8");

    if ($code !== 204)
    {
      $response = [
        'success' => true,
        'message' => $message,
        'data' => $body
      ];

      echo json_encode($response);
    }
    exit();
  }

  static function invalidRequest(string $message, string $error = "Bad Request"): never
  {
    self::error(400, $message, $error);
  }

  static function notAuthentication(string $message, string $error = "Unauthorized"): never
  {
    self::error(401, $message, $error);
  }

  static function gone(string $message, string $error = "Gone"): never
  {
    self::error(410, $message, $error);
  }

  static function forbidden(string $message, string $error = "Forbidden"): never
  {
    self::error(403, $message, $error);
  }

  static function notfound(string $message, string $error = "Not Found"): never
  {
    self::error(404, $message, $error);
  }

  static function conflict(string $message, string $error = "Conflict"): never
  {
    self::error(409, $message, $error);
  }

  static function tooLarge(string $message, string $error = "Content Too Large"): never
  {
    self::error(413, $message, $error);
  }

  static function unprocess(string $message, string $error = "Unprocessable Content"): never
  {
    self::error(422, $message, $error);
  }

  static function success(string $message, array | null $data = null ): never
  {
    self::normal(200, $message, $data);
  }

  static function created(string $message, array | null $data = null ): never
  {
    self::normal(201, $message, $data);
  }

  static function deleted(): never
  {
    self::normal(204);
  }

  static function serverError(string $message, string $error = "Server Error"): never
  {
    self::error(500, $message, $error);
  }
}
