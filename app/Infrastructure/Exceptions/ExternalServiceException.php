<?php

declare(strict_types=1);

namespace App\Infrastructure\Exceptions;

use Exception;
use Symfony\Component\HttpFoundation\Response;

final class ExternalServiceException extends Exception
{
    public function __construct(
        string $message,
        private readonly string $errorCode = 'EXTERNAL_SERVICE_ERROR',
        private readonly string $provider = 'unknown',
        private readonly int $statusCode = Response::HTTP_BAD_GATEWAY,
        ?Exception $previous = null
    ) {
        parent::__construct($message, $statusCode, $previous);
    }

    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    public function getProvider(): string
    {
        return $this->provider;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
}
