<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class PaymentGatewayException extends RuntimeException
{
    public static function notConfigured(string $gateway): self
    {
        return new self(
            'Gateway pembayaran "'.$gateway.'" belum dikonfigurasi. '
            .'Lengkapi kredensial pada berkas .env terlebih dahulu.'
        );
    }

    public static function requestFailed(string $gateway, string $reason): self
    {
        return new self('Permintaan ke gateway "'.$gateway.'" gagal: '.$reason);
    }
}
