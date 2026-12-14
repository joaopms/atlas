<?php

namespace App\Domains\Expenses\Services\GoCardless\Dtos;

readonly class RefreshToken extends Token
{
    protected static function name(): string
    {
        return 'refresh';
    }
}
