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
    const VERSION = '1.0.0';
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
            . ' style="border:0;width:100%;aspect-ratio:16/9"></iframe>';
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
