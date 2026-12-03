<?php
require __DIR__ . '/../src/FuryStreamEmbed.php';
$fail = 0;
function check($name, $ok) { global $fail; echo ($ok ? 'PASS ' : 'FAIL ') . $name . "\n"; if (!$ok) { $fail++; } }

foreach (['AbC123xyz789', 'abcdefghijkl'] as $id) { check("valid $id", FuryStreamEmbed::isValidId($id)); }
foreach (['', 'abc12', str_repeat('a', 13), 'abcdef12345', 'ab cdef', "abcdef\n", 'a"b>cdef', 'abc-def', '../etc/x', null, 123456] as $id) {
    check('invalid ' . json_encode($id), !FuryStreamEmbed::isValidId($id));
}
check('iframe exact', FuryStreamEmbed::iframe('AbC123xyz789') === '<iframe src="https://furystream.com/embed/player?file=AbC123xyz789" allow="autoplay; fullscreen; picture-in-picture; encrypted-media" allowfullscreen loading="lazy" referrerpolicy="origin" style="border:0;width:100%;aspect-ratio:16/9"></iframe>');
check('iframe invalid empty', FuryStreamEmbed::iframe('x"><script>') === '');
check('player tag', FuryStreamEmbed::playerTag('AbC123xyz789') === '<script src="https://furystream.com/player/embed.js" async></script><fury-player file="AbC123xyz789"></fury-player>');
check('player tag invalid', FuryStreamEmbed::playerTag('bad id') === '');
check('bbcode ok', strpos(FuryStreamEmbed::renderBbcode(' AbC123xyz789 '), 'file=AbC123xyz789"') !== false);
check('bbcode escapes bad', FuryStreamEmbed::renderBbcode('"><script>') === '&quot;&gt;&lt;script&gt;');

// The product XML must match the reference builder.
$xml = simplexml_load_file(__DIR__ . '/../product-furystream.xml');
check('xml parses', $xml !== false);
check('productid', (string) $xml['productid'] === 'furystream' && (string) $xml['active'] === '1');
check('version', (string) $xml->version === '1.0.0' && FuryStreamEmbed::VERSION === '1.0.0');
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
