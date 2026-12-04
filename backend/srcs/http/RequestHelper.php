<?php declare(strict_types=1); namespace http;

class RequestHelper
{

  /**
   * @param string $type 'json' | 'query' | 'form' | 'session'
   * @param array $allowed Allowed keys
   */
  static function checkAllowedBody(
    array $allowed,
    string $type = 'json'
  ): bool
  {
    if (empty($allowed))
      ResponseHelper::invalidRequest("Missing fields");

    $body = [];
    if ($type === 'json')
      $body = self::getJsonBody();
    else if ($type === 'query')
      $body = $_GET;
    else if ($type === 'form')
      $body = $_POST;
    else if ($type === 'session')
      $body = $_SESSION;

    $unknown = array_diff(array_keys($body), $allowed);
    $missing = array_diff($allowed, array_keys($body));
    if ($unknown !== [])
      ResponseHelper::invalidRequest("Unknow fields");
    if ($missing !== [])
      ResponseHelper::invalidRequest("Missing required fields");
    return true;
  }

  static function getJsonBody(): array
  {
    $input = json_decode(file_get_contents('php://input'), true, 512);

    if (json_last_error() !== JSON_ERROR_NONE) 
      ResponseHelper::invalidRequest("Json parser failed");
    return $input;
  }
}
