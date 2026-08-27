<?php

declare(strict_types=1);

namespace App\Domain\Auth\Services;

final class TotpService
{
    private const ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    public function generateSecret(): string
    {
        $bytes = random_bytes(20);
        $secret = $this->base32Encode($bytes);

        return rtrim($secret, '=');
    }

    public function otpauthUri(string $secret, string $email): string
    {
        return sprintf(
            'otpauth://totp/%s:%s?secret=%s&issuer=%s&period=30&digits=6',
            rawurlencode('PayParcel'),
            rawurlencode($email),
            $secret,
            rawurlencode('PayParcel'),
        );
    }

    public function verify(string $secret, string $code): bool
    {
        $normalized = preg_replace('/\s+/', '', $code) ?? '';

        if (! preg_match('/^\d{6}$/', $normalized)) {
            return false;
        }

        $timeSlice = intdiv(time(), 30);

        for ($offset = -1; $offset <= 1; $offset++) {
            if (hash_equals($this->at($secret, $timeSlice + $offset), $normalized)) {
                return true;
            }
        }

        return false;
    }

    public function at(string $secret, int $counter): string
    {
        $key = $this->base32Decode($secret);
        $binaryCounter = pack('N*', 0).pack('N*', $counter);
        $hash = hash_hmac('sha1', $binaryCounter, $key, true);
        $offset = ord($hash[19]) & 0x0F;
        $truncated = unpack('N', substr($hash, $offset, 4));
        if (! is_array($truncated) || ! isset($truncated[1]) || ! is_int($truncated[1])) {
            throw new \RuntimeException('Não foi possível calcular o código TOTP.');
        }

        $value = ($truncated[1] & 0x7FFFFFFF) % 1_000_000;

        return str_pad((string) $value, 6, '0', STR_PAD_LEFT);
    }

    private function base32Encode(string $data): string
    {
        $binary = '';
        foreach (str_split($data) as $char) {
            $binary .= str_pad(decbin(ord($char)), 8, '0', STR_PAD_LEFT);
        }

        $binary = str_pad($binary, (int) (ceil(strlen($binary) / 5) * 5), '0');
        $encoded = '';

        foreach (str_split($binary, 5) as $chunk) {
            $bits = bindec($chunk);
            if (! is_int($bits) || $bits < 0 || $bits > 31) {
                continue;
            }
            $encoded .= self::ALPHABET[$bits];
        }

        return $encoded;
    }

    private function base32Decode(string $secret): string
    {
        $secret = strtoupper(str_replace('=', '', $secret));
        $binary = '';

        foreach (str_split($secret) as $char) {
            $index = strpos(self::ALPHABET, $char);
            if ($index === false) {
                continue;
            }
            $binary .= str_pad(decbin($index), 5, '0', STR_PAD_LEFT);
        }

        $bytes = '';
        foreach (str_split($binary, 8) as $chunk) {
            if (strlen($chunk) === 8) {
                $bytes .= chr((int) bindec($chunk));
            }
        }

        return $bytes;
    }
}
