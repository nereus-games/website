# CLAUDE.md

Instructions for [Claude Code](https://claude.com/claude-code) in this
repository. See [README.md](README.md) for the layout and
[CONTRIBUTING.md](CONTRIBUTING.md) for the rules that apply to everyone.

## Licensing — read before adding a file

Licensing follows the directory layout, declared per path in
[`REUSE.toml`](REUSE.toml):

- `assets/`, `content/` → `LAL-1.3`
- everything else → `AGPL-3.0-or-later`

**Put each new file in the directory that matches its license.** No SPDX headers
needed. Add an `[[annotations]]` entry only for something outside the scheme, such
as a vendored third-party file — its license text then also goes in `LICENSES/`,
it has to be compatible with the two above, and it is a decision to raise, not an
implementation detail. `pipx run reuse lint` must pass.

## Git workflow

Take the initiative rather than asking each time: branch off `main` as
`<type>/<short-description>`, commit one logical change at a time in
[Conventional Commits](https://www.conventionalcommits.org/) form
(`feat:`, `fix:`, `docs:`, `style:`, `refactor:`, `chore:`) signed off with
`git commit -s`, push, and open the pull request with `gh pr create`.

Never push to `main` directly, never merge your own pull request unasked, never
force-push a branch someone else may have pulled.

## Everything else

- Plain static files, no build step. Do not introduce a bundler, a static site
  generator or a dependency manager on your own initiative — propose it first.
- Semantic HTML first, CSS second, JavaScript only where it earns its place. The
  site stays usable without JavaScript.
- No third-party trackers, analytics, fonts or scripts served from someone else's
  domain.
- English for code, comments, commit messages and documentation. Text published
  *on* the site is separate.
- Two spaces, LF, UTF-8, final newline — see [`.editorconfig`](.editorconfig).
- Scope is what was asked. When an instruction leaves room ("and so on"), ask
  what it covers instead of filling it in.
