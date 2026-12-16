# Contributing to Voyager Open Blocks

Thanks for helping. This file covers who runs the project, what it will and won't take, how fast you can expect a reply, and how to set up, test and send a change.

Where to start:

- [docs/good-first-issues.md](docs/good-first-issues.md): five starter tasks, each with the files to open first.
- [docs/development.md](docs/development.md): how the pack is built, what every check does, the local site and releases.
- [docs/use-in-your-theme.md](docs/use-in-your-theme.md): the public API. A change to anything listed there needs that page updated in the same pull request.

## Who maintains it

Voyager Marketing maintains the pack. Ben Whitlock ([@benwhit](https://github.com/benwhit)) is the lead maintainer and makes the calls on scope, design and releases. Decisions are made in public GitHub issues, so the reasoning stays where anyone can read it.

"Voyager" and "Voyager Open Blocks" are Voyager Marketing's names. The GPL covers the code, not the names, so a fork needs a name of its own.

## Scope: a small pack an agent can use

The pack is deliberately small: blocks, patterns and binding sources that an AI agent can place, configure and bind without hand-writing markup. A change has to keep that true. Read [AGENTS.md](AGENTS.md) first; the rules every change keeps are there. The short version:

- **Core blocks and theme presets first.** Patterns use core blocks and the active theme's presets, so the theme decides how they look. A new custom block needs a reason a pattern of core blocks can't meet.
- **Every item is checked.** Patterns start as intent trees in `patterns/intents/` and are assembled by `npm run patterns:build`. Never edit `patterns/*.html` by hand. Block Runner validates everything at `--strict` with 0 warnings.
- **Agents never guess binding args.** `get-catalog` lists the exact args, and `bind` accepts nothing else.
- **No client names, client content or client-specific bindings**, anywhere in the repo or its history.

If you're unsure whether something fits, open a discussion before you write code.

## Support window and releases

Issues are answered within two business days. Support hours are in the [README](README.md#support). "Answered" means a maintainer replies; a fix may take longer. Merged changes ship in the next two-weekly release. Security fixes follow [SECURITY.md](SECURITY.md) and don't wait for the batch.

## Set up

You need Node `^22.23.4 || ^24.22.1 || >=26.12.1` (`.nvmrc` pins 24.22.1), and for the local site, PHP 8.1+ and WP-CLI on `PATH`. To see the pack running, `npm run dev` boots WordPress Playground with your checkout mounted, the plugin active and demo content.

```
npm install
npm run build              blocks
npm run patterns:build     intents -> patterns/*.html
```

The local site is a throwaway WordPress on SQLite that WP-CLI, Playground and Wesper all read. It lives outside the checkout, because the checkout is linked into it.

```
npm run playground -- setup --site ../voyager-open-blocks-site
npm run playground -- serve --site ../voyager-open-blocks-site
```

## Test

```
npm run check              every offline gate: build drift, patterns, Block Runner, plugin inspect, change notes, DESIGN.md
npm run lint:js
npm run lint:css
composer install           once, for the two PHP checks below
composer phpstan           PHPStan at level max over the plugin file, inc/ and src/, no baseline
composer test              PHPUnit unit suite, no WordPress needed
npm run e2e -- --context site.context.json     the abilities over REST, against a served local site
npm run e2e:editor         the notice, the editor hints and pasting, in a real block editor (needs Chrome)
npm run plugin-check       Plugin Check, activation and uninstall on the zip in a fresh WordPress (needs wordpress.org)
```

CI runs the build-drift check, `npm run check`, both linters, PHP lint, `composer phpstan`, `composer test`, Block Check, both end-to-end suites against a real WordPress, Plugin Check on the zip, the dev-boot check and the screenshots on every pull request, and a pull request needs them green to merge.

`composer phpstan` takes PHP 8.1 or later. Fix what it reports; don't add a baseline. The unit tests stub the few core functions the modules call in `tests/wp-stubs.php`, so a test that needs a real WordPress belongs in the e2e script.

## Send a change

1. Fork, branch from `main`, and keep the change to one thing.
2. Run the gates above. Add or update the pattern intent, skill or e2e step your change touches, and the docs page that describes it: [README.md](README.md), [readme.txt](readme.txt) or [docs/use-in-your-theme.md](docs/use-in-your-theme.md).
3. If a site owner would notice the change, add a change note, `unreleased/<branch-slug>.md`, in the format in [unreleased/README.md](unreleased/README.md). Don't edit the `== Changelog ==` section of `readme.txt`: only the release pull request edits it, by folding the notes in. If you change the counts in `README.md` or `files` in `package.json`, say so in the pull request body. Those spots are shared, so such pull requests merge one at a time.
4. Open a pull request that says what changed and why, and how you checked it. Give it a conventional commit title (`feat: add the icon block`). Merges are squashes, so the title becomes the commit that release-please reads, and CI fails a title that is not one. Types: feat, fix, docs, style, refactor, perf, test, chore, revert. Keep the header to 72 characters.
5. A maintainer merges it through the merge queue. Your branch does not have to be up to date with `main`: the queue puts your change on top of `main`, runs the required checks on that commit and merges it if they pass. Update from `main` only to fix a conflict.

## Promoting a block from voyager-blocks

The voyager-blocks plugin is where new blocks are tried first. A block moves from there into this pack only when it meets all ten conditions below. Each one names the command that checks it, and says what no command checks yet.

1. **No Orbit.** The block needs nothing from the plugin behind the `voyager-orbit/*` abilities: no such ability, and no class, option or hook from that plugin. `composer phpstan` runs where Orbit is not installed, so it reports a call to an Orbit class or function that no `class_exists()` or `function_exists()` guards. `composer test` fails when the pack registers an ability under `voyager-orbit/` or another internal Voyager prefix, but only for abilities registered from a file in `inc/abilities/`: its ability check reads no other file. A person checks that every ability is registered from a file in `inc/abilities/`. No command checks registrations outside that folder yet. No command catches an Orbit option or hook, an Orbit ability called by name, or a guarded call: the reviewer searches the block's code for "orbit".
2. **No Voyager endpoint.** The block sends no request to a Voyager service, such as the Voyager MCP server, the Portal or voyagermark.com. `npm run check` fails when a PHP, JavaScript, JSON or CSS file under `src/`, `inc/` or `build/`, the plugin's main file below its header, or `uninstall.php` names a Voyager host (`scripts/check-promotion-endpoint.mjs` does it). It cannot see a URL put together at run time, so the reviewer reads the block's PHP and JavaScript for outbound requests (`wp_remote_get()` and the rest of the HTTP API, `fetch()`) and for URLs built from parts.
3. **Abilities through core only.** Every ability the block adds is registered with core's Abilities API (`wp_register_ability()`), in a file in `inc/abilities/`, under the pack's own prefix, `voyager-open-blocks/`. `composer test` fails on any other prefix, on a prefix WordPress or Voyager's own plugins keep, on a name WordPress registers itself, and when `composer.json` bundles the MCP Adapter or the abilities package. Add each new name to `ABILITIES` in `tests/Unit/AbilityAllowlistTest.php` and raise the count there, or that test fails. `npm run e2e` runs the pack's abilities over REST in a real WordPress: add steps for the block's own. It lists only abilities in the pack's own category, and the ability check in `composer test` reads only `inc/abilities/*.php`. A person checks that every ability the block adds is registered from a file in `inc/abilities/`. No command checks registrations made anywhere else yet.
4. **Accessible.** The block's patterns pass the pack's rendered checks. `npm run design-check` renders every pattern in every section style and fails on an axe-core violation (WCAG 2.0 and 2.1, A and AA), on low contrast, on content wider than the screen and on motion when reduced motion is on. It renders only `patterns/`, which is why condition 5 asks for a pattern.
5. **Valid blocks.** At least one pattern uses the block. Its patterns are built from intents in `patterns/intents/` and pass Block Runner at `--strict` with no warnings. `npm run patterns:validate` runs Block Runner on them, and `npm run check` runs it with the other offline gates. Neither command checks that a pattern uses the block: a person checks that at least one pattern in `patterns/` does, and conditions 4 and 5 depend on it.
6. **A Playground blueprint.** The block has `blueprints/<name>.json`, which installs the pack and opens a page that shows the block, and an entry in `playground/seed.php` that builds that page. `npm run playground -- blueprint <name>` boots a fresh Playground from it, so you can see that it works. It fails only when `blueprints/<name>.json` is missing, is not valid JSON, or has no `steps` array. A person checks that the seed entry exists and that the page it builds shows the block.
7. **Docs.** A row in the README's "Give it to your agent" table, one in "What is in the pack" with its skill and a Playground link, and `skills/voyager-open-<name>/SKILL.md` with a "Tell your agent" prompt. `composer test` fails when a SKILL.md has no "Tell your agent" heading with one blockquote under it, and `npm run e2e` checks that the prompt ability lists every skill that has one. No command checks that the rows and the skill exist: the reviewer does.
8. **Licences.** Every dependency the block bundles is GPL-compatible. Nothing is under the Commons Clause, and nothing comes from the private design-system package. GSAP is not allowed until wordpress.org confirms its licence, so animation goes through CSS or the Web Animations API. `npm run plugin-check` runs Plugin Check on the zip, which reads the plugin's own licence header and the readme's licence line. No command reads the licence of a package in `package.json` or in `build/`, and none looks for GSAP or the design-system package: the reviewer reads the block's dependencies and its built files.
9. **No outbound request without opt-in.** The block sends no request until a person has chosen it, such as pressing play. Every endpoint it can reach is named in `readme.txt`, under "External services". `npm run check` fails on a Voyager host in the plugin's code, which is only the narrow case in condition 2. No command catches any other host, a request built at run time or a missing "External services" entry: the reviewer reads the block's PHP and JavaScript for requests and compares each host with `readme.txt`.
10. **No licence field, licence call or locked code.** The block has no licence key field, makes no call to check a licence and holds no code that stays locked until one is entered. Its text domain equals the plugin's slug, `voyager-open-blocks`. Any upgrade prompt appears only on the pack's own screens, never in the editor sidebar, on a block or in a notice on another screen. `npm run plugin-check` fails on a text domain that does not match the slug. No command checks the rest: the reviewer searches the block for "licen", "premium" and "upgrade" and reads each prompt.

A promoted block is rewritten for this pack, not copied. Build it from these conditions and leave out anything that ties it to Voyager. Once it ships here, the copy in voyager-blocks is deprecated, so a site never runs two copies of one block.

Conditions 8 to 10 come from the plugin directory's guidelines, because the pack is meant to be listed on wordpress.org.

## How a release happens

You don't tag by hand. release-please keeps one open release PR on `main` that bumps the version in `voyager-open-blocks.php` (the header and `VOYAGER_OPEN_BLOCKS_VERSION`), the `readme.txt` Stable tag, the entry skill's `pack-version` and `package.json`, and writes `CHANGELOG.md` from the commit titles. Feat bumps the minor version and fix the patch. A breaking change (`feat!:` or a `BREAKING CHANGE:` footer) bumps the major.

To release, run `npm run changelog:fold` on the release PR's branch and commit the result: it writes every note in `unreleased/` under the new version in `readme.txt`'s `== Changelog ==` and deletes the notes. Then merge the PR. Fold last: release-please rebuilds the release PR from `main` whenever something merges, which drops the fold commit, so fold again if the PR changed after you folded. Only the release PR edits the changelog. Merging creates the tag and the GitHub Release, and the same run builds `voyager-open-blocks.zip` and attaches it. Nothing else to do.

If the zip fails to attach, run the Release workflow by hand from the Actions tab with the tag (for example `v0.4.0`). It rebuilds the zip and uploads it.

When release-please opens or updates the release PR with the built-in token, GitHub holds that PR's CI and Block Check runs until someone approves them. The Release Please workflow approves them itself, so the required checks run with nobody closing, reopening or approving anything. If the checks are still missing, look at the "Approve the release PR's held checks" step in the Release Please run.
