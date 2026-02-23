<?php

namespace App\Helpers;

use App\Models\User;
use Carbon\Carbon;

class JwtToken
{
    /**
     * Crée un token JWT pour un utilisateur donné.
     */
    public static function createForUser(User $user): string
    {
        $now = Carbon::now();
        $ttl = (int) config('jwt.ttl', 60);

        $payload = [
            'sub' => $user->id,
            'uuid' => $user->uuid ?? null,
            'iat' => $now->timestamp,
            'exp' => $now->copy()->addMinutes($ttl)->timestamp,
        ];

        return static::encode($payload);
    }

    /**
     * Encode un payload en JWT (HS256).
     *
     * @param  array<string, mixed>  $payload
     */
    public static function encode(array $payload): string
    {
        $header = [
            'alg' => 'HS256',
            'typ' => 'JWT',
        ];

        $headerEncoded = static::base64UrlEncode(json_encode($header, JSON_UNESCAPED_SLASHES));
        $payloadEncoded = static::base64UrlEncode(json_encode($payload, JSON_UNESCAPED_SLASHES));

        $signingInput = $headerEncoded.'.'.$payloadEncoded;
        $signature = static::sign($signingInput);

        return $signingInput.'.'.$signature;
    }

    /**
     * Décode et vérifie un token JWT.
     *
     * @return array<string, mixed>|null
     */
    public static function decode(string $token): ?array
    {
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            return null;
        }

        [$headerEncoded, $payloadEncoded, $signatureEncoded] = $parts;

        $signingInput = $headerEncoded.'.'.$payloadEncoded;
        $expectedSignature = static::sign($signingInput);

        if (! hash_equals($expectedSignature, $signatureEncoded)) {
            return null;
        }

        $payloadJson = static::base64UrlDecode($payloadEncoded);
        $payload = json_decode($payloadJson, true);

        if (! is_array($payload)) {
            return null;
        }

        if (isset($payload['exp']) && is_numeric($payload['exp']) && (int) $payload['exp'] < time()) {
            return null;
        }

        return $payload;
    }

    /**
     * Signe une chaîne avec la clé JWT (HS256).
     */
    protected static function sign(string $value): string
    {
        $secret = config('jwt.secret') ?: config('app.key');

        if (is_string($secret) && str_starts_with($secret, 'base64:')) {
            $decoded = base64_decode(substr($secret, 7), true);

            if ($decoded !== false) {
                $secret = $decoded;
            }
        }

        $signature = hash_hmac('sha256', $value, (string) $secret, true);

        return static::base64UrlEncode($signature);
    }

    protected static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    protected static function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;

        if ($remainder !== 0) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        return base64_decode(strtr($data, '-_', '+/')) ?: '';
    }
}

