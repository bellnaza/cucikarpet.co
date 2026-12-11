<?php

namespace App\Services;

use RuntimeException;

class WhatsAppHubException extends RuntimeException
{
    public function __construct(string $message, public readonly bool $retryable = false)
    {
        parent::__construct($message);
    }
}
