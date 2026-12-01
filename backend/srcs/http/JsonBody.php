<?php declare(strict_types=1); namespace http;

class JsonBody
{
  public static function get():array
  {
    $input = json_decode(file_get_contents('php://input'), true, 512);

    if (json_last_error() !== JSON_ERROR_NONE) {
      $code = json_last_error();
      $msg  = json_last_error_msg();
      throw new ApiException(400, ['message' => "JSON decode failed [{$code}]: {$msg}"]);
    }
    return $input;
  }
}
