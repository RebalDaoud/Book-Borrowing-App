<?php

namespace App\Exceptions;

use RuntimeException;

class OrderServiceException extends RuntimeException
{
    public function __construct(string $message, private int $statusCode)
    {
        parent::__construct($message);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
}
