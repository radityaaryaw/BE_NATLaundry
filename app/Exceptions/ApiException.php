<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Error "yang memang diharapkan" (kredensial salah, akses ditolak, dll).
 * Dirender jadi JSON oleh bootstrap/app.php.
 */
class ApiException extends RuntimeException
{
    public function __construct(
        string $message,
        private int $status = 400,
        private array $errors = [],
    ) {
        parent::__construct($message);
    }

    public function status(): int
    {
        return $this->status;
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
