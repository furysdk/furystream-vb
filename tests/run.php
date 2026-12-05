<?php
require __DIR__ . '/../src/FuryStreamEmbed.php';
$fail = 0;
function check($name, $ok) { global $fail; echo ($ok ? 'PASS ' : 'FAIL ') . $name . "\n"; if (!$ok) { $fail++; } }

foreach (['AbC123xyz789', 'abcdefghijkl'] as $id) { check("valid $id", FuryStreamEmbed::isValidId($id)); }
foreach (['', 'abc12', str_repeat('a', 13), 'abcdef12345', 'ab cdef', "abcdef\n", 'a"b>cdef', 'abc-def', '../etc/x', null, 123456] as $id) {
    check('invalid ' . json_encode($id), !FuryStreamEmbed::isValidId($id));
}
check('iframe exact', FuryStreamEmbed::iframe('AbC123xyz789') === '<iframe src="https://furystream.com/embed/player?file=AbC123xyz789" allow="autoplay; fullscreen; picture-in-picture; encrypted-media" allowfullscreen loading="lazy" referrerpolicy="origin" style="border:0;width:100%;aspect-ratio:16/9;display:block;max-width:100%;background:#000 url(data:image/svg+xml,%3Csvg%20xmlns=%27http://www.w3.org/2000/svg%27%20viewBox=%270%200%2050%2050%27%3E%3Ccircle%20cx=%2725%27%20cy=%2725%27%20r=%2720%27%20fill=%27none%27%20stroke=%27%23fff%27%20stroke-opacity=%27.25%27%20stroke-width=%274%27/%3E%3Cpath%20d=%27M25%205a20%2020%200%200%201%2020%2020%27%20fill=%27none%27%20stroke=%27%23fff%27%20stroke-width=%274%27%20stroke-linecap=%27round%27%3E%3CanimateTransform%20attributeName=%27transform%27%20type=%27rotate%27%20from=%270%2025%2025%27%20to=%27360%2025%2025%27%20dur=%27.8s%27%20repeatCount=%27indefinite%27/%3E%3C/path%3E%3C/svg%3E) center/44px no-repeat"></iframe>');
check('iframe invalid empty', FuryStreamEmbed::iframe('x"><script>') === '');
check('player tag', FuryStreamEmbed::playerTag('AbC123xyz789') === '<script src="https://furystream.com/player/embed.js" async></script><fury-player file="AbC123xyz789"></fury-player>');
check('player tag invalid', FuryStreamEmbed::playerTag('bad id') === '');
check('bbcode ok', strpos(FuryStreamEmbed::renderBbcode(' AbC123xyz789 '), 'file=AbC123xyz789"') !== false);
check('bbcode escapes bad', FuryStreamEmbed::renderBbcode('"><script>') === '&quot;&gt;&lt;script&gt;');

// The product XML must match the reference builder.
$xml = simplexml_load_file(__DIR__ . '/../product-furystream.xml');
check('xml parses', $xml !== false);
check('productid', (string) $xml['productid'] === 'furystream' && (string) $xml['active'] === '1');
check('version', (string) $xml->version === '1.0.1' && FuryStreamEmbed::VERSION === '1.0.1');
foreach (['url', 'versioncheckurl', 'dependencies', 'codes', 'templates', 'phrases', 'options', 'plugins', 'bbcodes'] as $n) {
    check("section $n", isset($xml->$n));
}
$tags = [];
foreach ($xml->bbcodes->bbcode as $b) {
    $tags[] = (string) $b->bbcodetag;
    check('replacement matches builder for ' . $b->bbcodetag,
        str_replace('{param}', 'AbC123xyz789', (string) $b->bbcodereplacement) === FuryStreamEmbed::iframe('AbC123xyz789'));
    check('no {option} in ' . $b->bbcodetag, strpos((string) $b->bbcodereplacement, '{option}') === false);
}
sort($tags);
check('tags fs+fury', $tags === ['fs', 'fury']);
exit($fail ? 1 : 0);
