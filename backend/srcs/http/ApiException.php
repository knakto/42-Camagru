<?php declare(strict_types=1); namespace http;

use RuntimeException;
use Throwable;

class ApiException extends RuntimeException
{
    public readonly int $errorCode;
    public readonly array|string $errorBody;

    public function __construct(
        int $errorCode,
        array|string $errorBody,
        string $message = '',
        ?Throwable $previous = null
    ) {
        $this->errorCode = $errorCode;
        $this->errorBody = $errorBody;

        $resolvedMessage = $message !== ''
            ? $message
            : "API error ({$errorCode})";

        parent::__construct($resolvedMessage, $errorCode, $previous);
    }
}
