<?php

namespace App\DTOs\Auth;

class SocialLoginResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $message,
        public readonly ?string $redirect = null,
        public readonly bool $requireTwoFactor = false,
    ) {}

    public static function success(string $message, string $redirect, bool $requireTwoFactor = false): self
    {
        return new self(true, $message, $redirect, $requireTwoFactor);
    }

    public static function failure(string $message): self
    {
        return new self(false, $message);
    }
}
