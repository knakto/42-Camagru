<?php declare(strict_types=1); namespace http;

class Http{
  private $data;
  private $isSuccess;
  private $errorData;
  private $messageData;
  private $status;

  private function __construct(int $code)
  {
    $this->status = $code;
    $this->data = null;
    $this->isSuccess = false;
    $this->errorData = null;
    $this->messageData = "";
  }

  public static function res(int $code): Http
  {
    return new Http($code);
  }

  public function success(bool $status): Http
  {
    $this->isSuccess = $status;
    return $this;
  }

  //@param array $data
  public function data(array $data): Http
  {
    $this->data = $data;
    return $this;
  }

  //@param array $error
  public function error(array $error): Http
  {
    $this->errorData = $error;
    return $this;
  }

  //@param array $error
  public function message(string $message): Http
  {
    $this->messageData = $message;
    return $this;
  }

  public function send():void{
    http_response_code($this->status);
    header("Content-Type: application/json; charset=utf-8");

    $response = [
      "success" => $this->isSuccess,
      "message" => $this->messageData??"",
      "data"    => $this->data?:null,
    ];

    if ($this->errorData !== null)
      $response["error"] = $this->errorData;

    echo json_encode($response);

    session_write_close();
    exit;
  }
}
