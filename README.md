# Nereus Games — Website

Source, content and assets for the websites operated by
[Nereus Games](https://github.com/nereus-games).

## Layout

One top-level directory per domain, named after the domain. Inside it, `htdocs/`
is the document root that gets served, so its contents map directly to URLs.

```
nereus.games/htdocs/     document root for https://nereus.games
  assets/                images, audio, video, fonts, design sources
  content/               editorial text: page copy, posts
LICENSES/                full text of every license used here
REUSE.toml               copyright and licensing, declared per path
CLAUDE.md                working instructions for Claude Code
```

For now `nereus.games/` only serves a work-in-progress page, in `fr/` and `en/`,
while the new site is being built.

## Running it

Static files, nothing to build or install. The one exception is `index.php` at
the root, which sends visitors to `/fr/` or `/en/` according to their browser
language, so serve the site with PHP to try that redirect:

```sh
php -S localhost:8000 -t nereus.games/htdocs
```

Without PHP, `python3 -m http.server --directory nereus.games/htdocs 8000` serves
everything else; open `/fr/` or `/en/` directly.

## Licensing

Free as in freedom, and decided by directory:

| Path                    | License               |
| ----------------------- | --------------------- |
| `assets/`, `content/`   | `LAL-1.3`             |
| everything else         | `AGPL-3.0-or-later`   |

The AGPL covers use over a network: anyone running a modified version of this
site owes its users the corresponding source. `LAL-1.3` is the Licence Art Libre;
the reference text is the French original, with an official English translation
at <https://artlibre.org/licence/lal/en/>.

Declarations live in [`REUSE.toml`](REUSE.toml) rather than in per-file headers,
following the [REUSE](https://reuse.software) specification. Check them with
`pipx run reuse lint`.

Contributions are welcome — see [CONTRIBUTING.md](CONTRIBUTING.md).
