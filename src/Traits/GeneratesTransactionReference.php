<?php

declare(strict_types=1);

namespace App\Traits;

trait GeneratesTransactionReference
{
    protected function generateTransactionReference(): string
    {
        return 'TXN-' . strtoupper(bin2hex(random_bytes(4)));
    }
}
