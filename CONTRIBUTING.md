# Contributing

Bug reports, fixes, copy edits and artwork are welcome. Open an issue for
anything that needs discussing first, a pull request otherwise. For security
issues, see [SECURITY.md](SECURITY.md) — not a public issue.

## Licensing your contribution

We can only take what we can redistribute under the licenses already in use here,
and which one applies is decided by where the file lives:

- `assets/`, `content/` → [`LAL-1.3`](LICENSES/LAL-1.3.txt), the Free Art License
- everything else → [`AGPL-3.0-or-later`](LICENSES/AGPL-3.0-or-later.txt)

Put your file in the right directory and [`REUSE.toml`](REUSE.toml) does the
rest; no SPDX header needed. Then run `pipx run reuse lint`.

For anything you did not create yourself — a stock photo, a font, a third-party
library — say so in the pull request, add an entry in `REUSE.toml` and its license
text in `LICENSES/`. It has to be compatible with the two above; ask in an issue
first rather than doing the work twice.

Sign off your commits with `git commit -s`. That is the
[Developer Certificate of Origin](https://developercertificate.org/): you certify
you wrote the contribution, or have the right to submit it under those licenses.

## Submitting

Branch off `main` as `<type>/<short-description>`. One logical change per commit,
messages in the imperative mood following
[Conventional Commits](https://www.conventionalcommits.org/). Open the pull
request against `main`, saying what changes and why, with screenshots for
anything visual.

Everything in the repository is written in English. Text published *on* the site
is separate.

Working locally needs no install:

```sh
python3 -m http.server --directory nereus.games/htdocs 8000
```
