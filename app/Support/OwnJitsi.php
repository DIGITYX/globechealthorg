<?php

namespace App\Support;

/**
 * Our own Jitsi Meet server (free, self-hosted, no time limit). Rooms only open with a
 * signed pass (JWT) made here: teachers get moderator, students join as members.
 * Secret and domain are saved on the server (AppSecrets jitsi_secret / jitsi_domain), never in code.
 */
class OwnJitsi
{
    public const APP_ID = 'gahsc';

    public static function domain(): ?string
    {
        $d = AppSecrets::get('jitsi_domain');

        return $d && AppSecrets::has('jitsi_secret') ? strtolower(trim($d)) : null;
    }

    public static function enabled(): bool
    {
        return self::domain() !== null;
    }

    public static function isOwn(?string $url): bool
    {
        $d = self::domain();

        return $d && $url && strtolower((string) parse_url($url, PHP_URL_HOST)) === $d;
    }

    public static function newRoomUrl(): string
    {
        return 'https://' . self::domain() . '/' . org_short('GAHSC') . '-' . \Illuminate\Support\Str::random(24);
    }

    /** Link that opens the room with a pass for this person. $until = when the pass stops working (UTC). */
    public static function joinUrl(string $roomUrl, string $name, bool $moderator, \DateTimeInterface $until, ?string $id = null): string
    {
        $room = trim((string) parse_url($roomUrl, PHP_URL_PATH), '/');
        $jwt = self::token(strtolower($room), $name, $moderator, $until, $id);

        return 'https://' . self::domain() . '/' . rawurlencode($room) . '?jwt=' . $jwt
            . '#userInfo.displayName=' . rawurlencode('"' . $name . '"') . '&config.prejoinConfig.enabled=false';
    }

    public static function token(string $room, string $name, bool $moderator, \DateTimeInterface $until, ?string $id = null): string
    {
        $now = time();
        $payload = [
            'aud' => 'jitsi', 'iss' => self::APP_ID, 'sub' => self::domain(), 'room' => $room,
            'nbf' => $now - 60, 'iat' => $now, 'exp' => max($now + 600, $until->getTimestamp()),
            'context' => ['user' => array_filter(['id' => $id, 'name' => $name, 'moderator' => $moderator, 'affiliation' => $moderator ? 'owner' : 'member'], fn ($v) => $v !== null)],
            'moderator' => $moderator,
        ];
        $b64 = fn ($s) => rtrim(strtr(base64_encode($s), '+/', '-_'), '=');
        $head = $b64(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
        $body = $b64(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        return $head . '.' . $body . '.' . $b64(hash_hmac('sha256', $head . '.' . $body, (string) AppSecrets::get('jitsi_secret'), true));
    }
}
