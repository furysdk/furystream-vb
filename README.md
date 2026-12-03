# FuryStream for vBulletin 5

Lets your members drop FuryStream videos into posts with a short BB code.

For admins of vBulletin 5.x forums.

## Install
1. Download `product-furystream.xml` from the latest GitHub Release.
2. In the AdminCP go to **Products & Plugins > Manage Products > Add/Import Product**.
3. Upload the file and import it.

To remove it, delete the product `FuryStream` on the same page.

## Use it (3 minutes)
Copy the file id of your video from the FuryStream website (letters and digits, like `AbC123xyz789`) and type this in a post:

```
[fs]AbC123xyz789[/fs]
[fury]AbC123xyz789[/fury]
```

Both do the same thing and show the official FuryStream player. A real file id is letters and digits only. Anything else gives a player that does not load.
See `examples/post.txt`.

## FAQ
**Do I need an API key?** No. Embedding only needs the file id.

**Can I turn it off?** Yes. Disable the `fs` and `fury` codes in **Settings > Manage BB Codes** or deactivate the product.

**Is there a settings page or a "my videos" list in the AdminCP?**
No. This version has no settings and no video list inside vBulletin. Copy the embed code or file id from the FuryStream website.

**Is the id checked?** Not by this product. vBulletin 5 BB codes are plain templates: the text between the tags is put into the player address as it is, and a product XML cannot add a rule that rejects odd characters. vBulletin normally HTML-escapes tag text before it fills a template, which stops quotes and angle brackets from breaking out of the address, but that is vBulletin's behaviour and this product cannot enforce or test it. A bad id only gives a player that does not load. If you want the guarantee, add a vBulletin plugin that checks the id against `^[A-Za-z0-9]{12}$` before saving a post.

## Limitations
- vBulletin could not be run here. The XML was checked for well-formedness and against the reference builder in `src/FuryStreamEmbed.php`, not imported into a live forum.
- `src/FuryStreamEmbed.php` is a reference helper used by the tests. It is not installed into your forum.

## Development
`php tests/run.php`

MIT license. By Anežka Křenková <support@furystream.com>.
