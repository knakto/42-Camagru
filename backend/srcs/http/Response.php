<?php declare(strict_types=1); namespace http;

class Response
{
    public readonly int $code;
    public readonly string $message;
    public readonly array|null $data;

    public function __construct(
        int $code,
        string $message = '',
        ?array $data = null,
    ) {
        $this->code = $code;
        $this->data = $data;
        $this->message = $message;
    }
}
