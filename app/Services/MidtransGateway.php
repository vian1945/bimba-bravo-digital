<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransGateway
{
    public function ready(): bool
    {
        return ! config('midtrans.is_production')
            && str_starts_with((string) config('midtrans.server_key'), 'SB-Mid-server-')
            && preg_match('/^(SB-)?Mid-client-[A-Za-z0-9_-]+$/', (string) config('midtrans.client_key'))
            && filled(config('midtrans.signature_key'))
            && ! preg_match('/DEMO|xxxx/i', config('midtrans.server_key').config('midtrans.client_key'));
    }

    private function configure(): void
    {
        abort_unless($this->ready(), 503, 'Isi key Midtrans Sandbox yang valid di .env lokal terlebih dahulu.');
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;
        Config::$curlOptions = [CURLOPT_CONNECTTIMEOUT => 5, CURLOPT_TIMEOUT => 15, CURLOPT_HTTPHEADER => []];
    }

    public function token(array $parameters): string
    {
        $this->configure();

        return Snap::getSnapToken($parameters);
    }

    public function status(string $orderId): array
    {
        $this->configure();

        return (array) Transaction::status($orderId);
    }
}
