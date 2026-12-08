<?php

namespace App\Services;

use RuntimeException;

class InstagramException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $httpStatus,  // 0 = no reply at all (timeout, DNS)
        public readonly int $metaCode,    // Meta's error.code, e.g. 4 = rate limit, 190 = bad token
        public readonly bool $transient,  // Meta's own error.is_transient flag
    ) {
        parent::__construct($message);
    }
}
