<?php
/**
 * FuryStream embed helper (pure PHP, no vBulletin dependency).
 *
 * The product XML renders [fs]ID[/fs] and [fury]ID[/fury] with a static
 * bbcodereplacement. This class holds the same contract so the tests can
 * check that the XML template and the reference builder never drift apart.
 */
final class FuryStreamEmbed
{
    const VERSION = '1.0.1';
    const API_BASE = 'https://api.furystream.com/api/v1';
    const EMBED_BASE = 'https://furystream.com';
    const ID_PATTERN = '/^[A-Za-z0-9]{12}$/D';

    public static function isValidId($id)
    {
        return is_string($id) && preg_match(self::ID_PATTERN, $id) === 1;
    }

    /** Official iframe, or '' when the id is invalid. */
    public static function iframe($id)
    {
        if (!self::isValidId($id)) {
            return '';
        }
        return '<iframe src="' . self::EMBED_BASE . '/embed/player?file=' . rawurlencode($id)
            . '" allow="autoplay; fullscreen; picture-in-picture; encrypted-media" allowfullscreen'
            . ' loading="lazy" referrerpolicy="origin"'
            . ' style="border:0;width:100%;aspect-ratio:16/9;display:block;max-width:100%;background:#000 url(data:image/svg+xml,%3Csvg%20xmlns=%27http://www.w3.org/2000/svg%27%20viewBox=%270%200%2050%2050%27%3E%3Ccircle%20cx=%2725%27%20cy=%2725%27%20r=%2720%27%20fill=%27none%27%20stroke=%27%23fff%27%20stroke-opacity=%27.25%27%20stroke-width=%274%27/%3E%3Cpath%20d=%27M25%205a20%2020%200%200%201%2020%2020%27%20fill=%27none%27%20stroke=%27%23fff%27%20stroke-width=%274%27%20stroke-linecap=%27round%27%3E%3CanimateTransform%20attributeName=%27transform%27%20type=%27rotate%27%20from=%270%2025%2025%27%20to=%27360%2025%2025%27%20dur=%27.8s%27%20repeatCount=%27indefinite%27/%3E%3C/path%3E%3C/svg%3E) center/44px no-repeat"></iframe>';
    }

    /** Official player tag, or '' when the id is invalid. */
    public static function playerTag($id)
    {
        if (!self::isValidId($id)) {
            return '';
        }
        return '<script src="' . self::EMBED_BASE . '/player/embed.js" async></script>'
            . '<fury-player file="' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '"></fury-player>';
    }

    /** Render a BBCode body the way a validated parser would: invalid ids become escaped text. */
    public static function renderBbcode($body)
    {
        $id = trim((string) $body);
        $html = self::iframe($id);
        return $html !== '' ? $html : htmlspecialchars((string) $body, ENT_QUOTES, 'UTF-8');
    }
}
