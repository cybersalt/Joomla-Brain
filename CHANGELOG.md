# Joomla-Brain Changelog

A history of meaningful changes to the Joomla-Brain knowledge base — guides added, gotchas catalogued, build scripts updated, deprecations recorded.

This is the changelog for **the Brain itself**, not for any extension that consumes it as a submodule. Extensions maintain their own `CHANGELOG.md` per `VERSION-BUMP-CHECKLIST.md`.

Versioning follows [Semantic Versioning](https://semver.org/):

- **MAJOR** (`1.0.0` → `2.0.0`) — incompatible changes consumers must adapt to. Renaming or removing a guide, restructuring a directory in a way that breaks consumer references, or replacing a recommended pattern with a new one that requires extension code updates.
- **MINOR** (`1.0.0` → `1.1.0`) — new content (new guides, new sections, new checklist items, new gotchas, new build scripts) that's additive. Existing consumers don't have to change anything.
- **PATCH** (`1.1.0` → `1.1.1`) — clarifications, typo fixes, link repairs, formatting cleanups. No new guidance.

Section headers match Cybersalt's extension-changelog convention:

- 🚀 **New** — additions (guides, sections, scripts)
- 🔧 **Improvements** — changes to existing content (rewrites, clarifications, expanded coverage)
- 📦 **Build** — build scripts, packaging, repo tooling
- 🐛 **Fixes** — bugs in scripts, broken links, wrong code samples
- 🔍 **Security** — security-relevant updates to guidance
- 📝 **Docs** — meta-documentation (README, this changelog, CONTRIBUTORS, etc.)

Entries are dated YYYY-MM-DD and listed newest-first within each section.

---

## Unreleased

### 🐛 Fixes
- **2026-12-29** — Integrity check: the "Show files" link and the file list in the red and yellow alerts use the alert's own colours, so they can be read in Joomla's dark mode ([#21](https://github.com/cybersalt/Joomla-Brain/issues/21)). When only a file list is damaged, the alert now says the files could not be checked and to install the same version again, instead of "1 of 0 files are missing or damaged"; a damaged list is no longer counted as a file. Two new strings (`CS_INTEGRITY_NOTCHECKED_TITLE`, `CS_INTEGRITY_NOTCHECKED_BODY`): extensions re-run `Install-IntegrityCheck.ps1` and translate them. New test: `tools/integrity/tests/check-test.php`.

### 🚀 New
- **2026-12-30** — `JOOMLA-MULTILINGUAL-SITES-GUIDE.md`: making an existing site multilingual with core Joomla instead of Falang, and having an AI do the translating. Core model, order of work, gotchas and a checklist, from adding French and Spanish to cybersalt.org; core behaviour checked in Joomla 6.2.2 code. `JOOMLA-CORE-FEATURES-REFERENCE.md` links to it and warns about untranslated articles left on All. Its YOOtheme Pro section covers builder pages on a multilingual site: Falang is optional, where the layout is stored, and which YOOtheme parts can't be used.
- **2026-12-23** — `JOOMLA5-COMMON-GOTCHAS.md` 55 and 56, from CS Sealed Once: `no-transform` and an own `Expires` on pages with something secret, and why a wide admin table stretches the whole page in Atum.
- **2026-12-22** — `JOOMLA5-COMMON-GOTCHAS.md` 51 to 54, from CS Sealed Once: `Session::checkToken()` redirects on a new session, `MailTemplate::deleteTemplate()` needs rights on Joomla 6, Debug System logs whole emails sent over SMTP, and "only once" has to be checked in the same statement that writes it.
- **2026-12-11** — `JOOMLA5-MODULE-GUIDE.md` "Changing a core module's data from a plugin": swap a core module's helper factory on `onAfterExtensionBoot` to edit its items without rewriting HTML; the decorator must extend the concrete `HelperFactory` because `HelperFactoryAwareTrait::setHelperFactory()` type-hints the class (an interface-only decorator crashes the module dispatcher). From cs-articles-module-maxxed 1.5.0 (Image source order), tested on J6.1.4 + J5.4.10.
- **2026-12-07** — `JOOMLA-ACCESSIBILITY.md`: WCAG 2.2 AA guide for Cybersalt templates and extensions (standard set 2026-12-07: our products aim for 2.2 AA, fixes ride the next scheduled release). Template, extension, form, login and admin checks, plus the every-page testing routine, from the ET/VMT fleet accessibility pass and the spectrumsports.net / jamesnalbonemd.com jobs. Links to the WCAG 2.2 Map Explorer (chriskeene.me/wcag-map) for per-criterion manual checks.
- **2026-12-05** — `JOOMLA-CORE-FEATURES-REFERENCE.md`: what Joomla's standard fields really do, checked in core code, for docs and demo-video scripts. Meta keywords (Related Articles on article pages only, keyword-matched Banners on any page, ignored by Google), description, author, rights, robots, and how the Language field and Language Filter work on multilingual sites. Started from the CS Continuous Learning "create a topic" demo video.
- **2026-12-03** — `JOOMLA5-WEB-SERVICES-API-GUIDE.md` "Access Web Services": a component without a system plugin can explain the `core.api` 403 from its own webservices plugin (imported in `route()`, before `dispatch()` fires `onAfterInitialiseDocument`); API tests on `php -S` need `$live_site` or every route 404s; how a Joomla API token's HMAC is built. From cs-override-checker / cs-release-manager / cs-job-forms, tested on Joomla 6.2.2.
- **2026-11-28** — `JOOMLA5-WEB-SERVICES-API-GUIDE.md`: Joomla 5.4.11 / 6.2.1's "Access Web Services" (`core.api`): declare it in `access.xml` (Options saves drop undeclared actions), grant it on install, explain the 403 from `onAfterInitialiseDocument`, the 401/403 token checklist, and ⭐ the check runs on the route's component only, so code that reaches another component in-process must check that component's ACL itself. From cs-mcp-for-j #63 and Proclaim's REST API (Brent Cordis).
- **2026-11-28** — `JOOMLA5-PLUGIN-GUIDE.md` "Firing your own event for other plugins": `webservices` plugins load only in the API app; one throwing listener stops the rest under a plain `dispatch()` (per-listener loop); `class_exists()` guard; priorities; cheap listeners. `JOOMLA5-TESTING-GUIDE.md` "Live tests on a throwaway test site": before/after snapshots, throwaway plugins with priorities, headless admin login and uninstall, test-user and Cloudflare gotchas.
- **2026-11-25** — `JOOMLA-EXTENSION-WISHLIST.md`: "Eye-Toggle Reveal on Secret Fields", the rule the Timed Blur section already referred to. Typed secrets (API keys, tokens, passwords, Download IDs) use core's `type="password"` field, which draws the eye button itself; hand-built screens copy core's markup and load `field.passwordview`. Tracker #11.
- **2026-11-25** — CI template: `templates/.github/workflows/ci.yml` + `templates/tests/check.php`, and `add-ci.ps1` to copy them into an extension repo. `check.php` finds the manifests and language folders itself and checks XML/JSON, byte order marks, manifest-listed files in git in the exact case, that Joomla can read each language file, and translation keys and placeholders against English. Tested against 10 extension repos and a 16-case self-test. Tracker #18.
- **2026-11-20** — `JOOMLA5-COMMON-GOTCHAS.md` #50: JED Checker only accepts the plain `defined('_JEXEC') or die` guard; a compound guard such as `|| defined('MY_CLI')` is reported as an error. Let the CLI script define `_JEXEC` instead, and run JED Checker on every release zip (found in Release Manager 1.18.1).
- **2026-11-13** — `JOOMLA7-READINESS.md`: Joomla 7 work that can start on Joomla 6. Every release is scanned and tested with both Backward Compatibility plugins off; it lists the sandbox traps, the removals extension code hits with their replacements, and a status row per scanned extension (Release Manager, StageIt 6).
- **2026-11-13** — `tools/compat-scan.php`: finds classes an extension gets only from compat / compat6, classes no core file defines, compat-stub assets and the common Joomla 7 removals (comments ignored). Proven against Release Manager 1.18.0 on 5.4.10 and 6.2.0.
- **2026-11-13** — `tools/j7-removals.py` + `JOOMLA7-REMOVALS-6.2.md`: every declaration Joomla 6.2.0 marks "removed in 7.0" (468), with Joomla's own replacement text, plus what only compat6 still carries.

### 🐛 Fixes
- **2026-11-06** — `JOOMLA-EXTENSION-WISHLIST.md`: the Custom CSS escape also escaped `>`, which breaks child-combinator selectors. It now escapes `<` only. Shift-click section: says core's `multiselect` script does this, once a page loads it.
- **2026-11-06** — `PACKAGE-BUILD-NOTES.md` and `JOOMLA5-COMPONENT-GUIDE.md` told extensions to set `<changelogurl>` to `CHANGELOG.html`, which gives an empty Changelog modal. Both now use `changelog.xml`. `JOOMLA5-CHECKLIST.md` listed a `<maintenance>` group that Joomla doesn't have; removed. `REPOS-USING-BRAIN.md` said Release Manager had no changelog endpoint (it has since 1.12.6) and called StageIt an "environment banner system". Corrected.

### 🔧 Improvements
- **2026-11-28** — `JOOMLA-MCP-SERVER-GUIDE.md` §7: the example no longer shows the plain `dispatch()` that let one broken add-on stop the rest; adds the `class_exists()` guard and seven rules from cs-mcp-for-j 2.9.0 / 2.15.0 (per-listener loop everywhere the event fires, system plugins only, first name wins, read-only from the permission, unique categories, cheap constructors, a written add-on contract). Prompted by Brent Cordis's Proclaim add-on research (Proclaim #2420).
- **2026-11-26** — `VERSION-BUMP-CHECKLIST.md`: fix every security finding before a bump, LOW and the "below the bar" notes too, never defer them (Tim, 2026-11-08). `JED-SUBMISSION-CHECKLIST.md`: JED Checker's NM3 name check matches whole words only (plural "Extensions" passes), and the published rules name only module / plugin / template, so "Extension" is a conflict to raise with the developer rather than a flat ban.
- **2026-11-25** — `JOOMLA-CODING-STANDARDS.md`: phpcs 4 fails the run on warnings alone, so `phpcs.xml` must switch off the ones Joomla code has on purpose. `NEW-EXTENSION-CHECKLIST.md`: add CI with `add-ci.ps1`; secrets in password boxes. `README.md` lists `add-ci.ps1`.
- **2026-11-06** — `VERSION-BUMP-CHECKLIST.md`: changelogs are part of every release, for every extension, and a release isn't done until the exact version's entry can be seen (Tim's rule). `JOOMLA5-LIBRARY-GUIDE.md`: fixed a link to a guide that doesn't exist.

### 🚀 New
- **2026-11-06** — **Support screen and timed-blur rules** (`JOOMLA-EXTENSION-WISHLIST.md`) and gotcha #44, Atum's unprefixed CSS variables (`JOOMLA5-COMMON-GOTCHAS.md`). Written 2026-10-30, committed now.
- **2026-11-06** — **The Changelog Button** (`JOOMLA5-UPDATE-SERVER-GUIDE.md`): `changelog.xml` and `<changelogurl>` in the manifest and in each update entry, with the rules, which URL to use for Release Manager, public and private repos, and how to test it. Added to the new-extension and version-bump checklists, the wishlist and the README. From Phil Taylor's [article](https://mysites.guru/blog/add-changelog-to-joomla-extension/).
- **2026-10-28** — **Shipped-file integrity check, standard for every extension** (`INTEGRITY-CHECK.md`, `tools/integrity/`). `New-IntegrityList.ps1` writes `integrity.json` from the manifest at build time. `Install-IntegrityCheck.ps1` copies `IntegrityCheck` (plus an optional `Integrity` form field) into an extension under its own namespace and adds the `CS_INTEGRITY_*` strings. The dashboard shows a red alert for missing or 0-byte files and a yellow one for changed files. Added to `NEW-EXTENSION-CHECKLIST.md` and `VERSION-BUMP-CHECKLIST.md`. Prompted by Bjørn's report: Imunify360 Proactive Defense killed a copy during an MCP for J update and left a file at 0 bytes. First implemented in cs-mcp-for-j 2.10.0.
- **2026-10-20** — `JOOMLA5-COMMON-GOTCHAS.md` #35–#38, found building cs-extension-manager: #35 `BaseController` has no `getApplication()` on Joomla 6 (use `$this->app`); #36 Atum zeroes `.modal-body` padding; #37 Bootstrap drops `modal.hide()` while the modal is still fading in (fix with a wanted-state flag settled on `shown.bs.modal`); #38 quick icons with a live count via `ajaxurl` and the `{data: {amount, name, sronly}}` JSON mod_quickicon expects.

---

## v1.9.0 — 2026-10-08

### 🚀 New
- **2026-10-08** — `JOOMLA5-COMMON-GOTCHAS.md` #32: the post-install card repeats the description Joomla already shows in its own box. Fix: `$adapter->getParent()->message = '';` at the end of `postflight()`. Applies to every Cybersalt extension with a card. Found in cs-page-protector #2.

### 🔧 Improvements
- **2026-10-08** — `JOOMLA-EXTENSION-WISHLIST.md`: post-install card rule 6, clear Joomla's own description box.

---

## v1.8.0 — 2026-10-07

Widens the custom-CSS standard from "every module" to **every extension with front-end output**, and adds quick styling options alongside it. Requested by Tim while planning cs-page-protector. Also publishes release-process lessons from 2026-09-06 that were sitting uncommitted.

### 🚀 New
- **2026-09-06** — `VERSION-BUMP-CHECKLIST.md`: new **Release Manager upload** section. Upload the zip to `downloads/<element>/` *before* creating the version record, verify by downloading through the real update URL and comparing SHA256, and check which update server the manifest actually names. This step was missing, and following the checklist as written shipped a live broken update on 2026-08-31. Tooling gotchas: cPanel `Fileman/upload_files` returns 200 while uploading nothing from .NET multipart (use `curl.exe -F`); Git Bash mangles `/home/...` paths (`MSYS_NO_PATHCONV=1`).
- **2026-09-06** — `JED-SUBMISSION-CHECKLIST.md`: new **Naming: JED vs everywhere else** section (`CS ` short form on JED, full "Cybersalt" name everywhere else, deliberately).

### 🔧 Improvements
- **2026-09-06** — `JED-SUBMISSION-CHECKLIST.md`: the JED Download URL is pinned to the extension **element** name and survives a listing rename or Release Manager tidy-up (silent 404); a required listing field can be saved empty with no warning. Both added to the ongoing-maintenance list. WMW #343 submission version corrected from 2.4.2 to **2.4.3**.
- **2026-10-07** — `JOOMLA-EXTENSION-WISHLIST.md`: "Custom CSS Tab on Every Module" is now **"Styling Options + Custom CSS on Every Extension With Front-End Output"**. It covers modules, plugins and components; quick styling options (empty = inherit the template, built on CSS custom properties with fallbacks); Custom CSS loaded after the extension's stylesheet via WAM; scoping rules.
- **2026-10-07** — `README.md` and `.claude/skills/joomla-development.md` updated to match.

### 🔍 Security
- **2026-10-07** — `JOOMLA5-MODULE-GUIDE.md`: the Dispatcher's custom-CSS sample passed the field straight to `addInlineStyle()`, which writes verbatim. Any module copied from it had a stored-XSS sink (`</style><script>…`). The sample now neutralises `<` / `>` first, per the cs-smart-pagenav finding (2026-08-14). **Check existing modules built from the old sample.**

## v1.7.0 — 2026-08-03

Publishes the Regular Labs Sourcerer notes, written 2026-07-22 during a live J6 migration and left uncommitted until now. Every claim in it was reproduced on a real Joomla 6 site.

### 🚀 New

- **2026-08-03** — `REGULAR-LABS-SOURCERER-NOTES.md` (new top-level guide; authored 2026-07-22). Embedding PHP / JS / JSON-LD in Joomla content via Sourcerer `{source}` tags:
  - **The mental model** — Sourcerer embeds **executable code that echoes output**; it does *not* "protect" an existing HTML tag. `{source}<script>…</script>{/source}` renders as visible code text. If you want an inline script to survive the WYSIWYG editor, rewrite it as a PHP `echo` or don't use Sourcerer for it.
  - **The JSON-braces trap** — Sourcerer's tag characters *are* `{ }` (`tag_characters` = `{.}`), so a literal `{…}` JSON object inside `{source}` is silently **stripped**, at `prepare_content` 0 *and* 1. Build with `array()` + `json_encode()` instead; braces inside a string you *echo* are fine.
  - **Email Cloaking corrupts `{source}` payloads at `prepare_content = 1`** — the core plugin rewrites a literal `name@domain.tld` before Sourcerer sees the block, causing an uncatchable parse failure. Fix with `chr(64)` and/or Prepare Content = Off.
  - **`{source}` works with Prepare Content OFF** — and that is the better default for a code-carrying module, since per-item content plugins never touch the code.
  - **Keep pasted PHP on a single line** — editors and content plugins turn newlines into `<br>`/`<p>` and break the PHP.
  - **A WAF may 404 *scripted* POSTs containing `<?php`** while an identical browser save succeeds — so a Sourcerer code module can be fully automated *except* writing the `<?php` payload.
  - **Canonical environment-proof JSON-LD pattern** — `Uri::root()` for absolute URLs (no staging→production find/replace, and it fixes the relative `url` Joomla's core Schema.org plugin emits), `chr(64)` for the email, single line, Prepare Content off.
  - Plus a plugin-settings reference and a quick decision table (what you want to embed → what to do).

### 📝 Docs

- **2026-08-03** — `README.md` Guides section updated to list `REGULAR-LABS-SOURCERER-NOTES.md`.

---

## v1.6.0 — 2026-08-03

Adds the missing half of our Joomla 6 coverage — **migrating a live site to J6**, as opposed to building an extension for it — plus a colour-form-field reference and a language-file gotcha that can silently destroy an admin form. All of it measured on real 5.4.7 → 6.1.2 upgrades and a live J6 template, not read from release notes.

### 🚀 New

- **2026-08-03** — `JOOMLA6-UPGRADE-NOTES.md` (new top-level guide). The operational J5→J6 path:
  - **The compat plugin gates the upgrade.** J6 refuses to install while `plg_behaviour_compat` is enabled, and disabling it on un-swept code breaks the site **while still on Joomla 5** — so it presents as "disabling a plugin broke my site". Sweep legacy APIs *first*, prove the views render with the shim off, *then* upgrade. Includes the J5-vs-J6 `classes_aliases` default table (ON vs OFF) that makes a J3 call latent on J5 and fatal on J6.
  - **Deriving the alias map** from J5's own `plugins/behaviour/compat/.../classmap.php` (443 entries) — J5 ships `compat6` as a no-op placeholder with no classmap, so you cannot read it from the source side. Case-insensitive matching; the four genuinely-removed classes that need hand fixes.
  - **A class sweep is not a clean bill of health** — the method-level J3-isms it exposes (`->getValue()`, `$x =& Factory::…`) and why `error.php` must be fixed first.
  - **Orphan J3 components fatal every page** once the shim is off (a stray `com_search` router extending `JComponentRouterBase`). Repoint menu items rather than unpublishing them — and check `#__menu.component_id`, not just `link`.
  - **`core:update` crashes on finalize** (`Installer::setAdapter()` too few arguments) on every run we have done. Recoverable — do NOT roll back. `maintenance:database --fix` contradicts itself in its own output; verify by SQL instead.
  - **⚠️ `--fix` applies STRUCTURE ONLY.** 18 of 20 `6.*.sql` files carry data statements and none run, yet `#__schemas` is stamped current. Manual repair recipe in version order, `3 × ERROR 1060` as the expected signature, and the guided-tours gate.
  - **⭐ The half-registered new-in-J6 extensions.** After the manual SQL pass, article and category views 500 (`Class "Joomla\Plugin\Fields\Note\Extension\Note" not found`) **while the home page stays 200** — empty `manifest_cache` on the inserted rows *plus* a stale `administrator/cache/autoload_psr4.php`. Both fixes, the two CLI-bootstrap traps (`session.cli` alias, `Installer::setDatabase()`), and the gate: curl an **article** view, because a home-page smoke test reports a clean site.
  - Smaller traps: `cassiopeia_extended` as new core furniture that shifts template-count gates; **read `@deprecated` annotations from the target tree** (J5's `Factory.php` says "removed in 6.0", J6 says 7.0 — the methods survive); why "zero deprecations under maxdebug" is unachievable and the A/B delta that replaces it; the `updatesource` → `next` requirement.
  - Closes with the whole upgrade as a 9-step ordered runbook.

### 🔧 Improvements

- **2026-08-03** — `JOOMLA5-UI-PATTERNS.md` § 13: *Colour form fields (`type="color"`)*. `ColorField` has exactly **three** layouts and the attribute is **`control`, not `view`** (`view=` is silently ignored). `control="simple"` renders a **fixed 12-swatch palette with no free colour entry** — a trap for brand colours. Alpha via `format="rgba"` (verified opacity slider). Why minicolors renders as a full-width bar with a detached swatch under BS5 and the CSS that fixes it. **Removing your last colour field removes jQuery from the page** — jQuery is not in J5/J6 core and minicolors is often the only thing pulling it in, so unrelated code that was free-riding on it starts throwing. The custom-FormField + Coloris pattern with a static asset guard, and why alpha should be stored as **8-digit hex `#rrggbbaa`** rather than `rgba()` (existing values stay byte-identical and `hex2rgb()`-style helpers keep working). Ends with the check nobody runs: proving a colour param reaches the page at all.
- **2026-08-03** — `JOOMLA5-LANGUAGE-FILES-GOTCHAS.md` § 8: *One unbalanced HTML tag in a language string can destroy an entire admin form.* Field descriptions render as raw HTML with no sanitiser, so an entity-mangled `</code&gt;` leaves the element open and every following `<joomla-tab-element>` is parsed as its **descendant** — and `joomla-tab` only builds buttons from direct children. Three tabs vanished, including Joomla's own Menu Assignment, while the XML validated perfectly. Includes the DOM-vs-raw-HTML diagnosis and a one-grep release gate.

### 📝 Docs

- **2026-08-03** — `README.md` Guides/Checklists updated for `JOOMLA6-UPGRADE-NOTES.md` and the expanded UI-patterns / language-gotchas summaries.
- **2026-08-03** — `JOOMLA6-CHECKLIST.md` gains a scope note at the top distinguishing "building an extension **for** J6" from "migrating a site **to** J6", pointing at the new guide.

---

## v1.5.0 — 2026-06-24

Adds a new top-level checklist for listing Cybersalt extensions on the **Joomla Extensions Directory**. Distilled from the live JED submission of cs-template-integrity v2.4.2 on Watch Me Work episode #343 (2026-06-24), particularly @Bredc's (Bjørn Ove Bremnes) live catches of the three first-timer gotchas that bite every developer on their first JED submission.

### 🚀 New

- **2026-06-24** — `JED-SUBMISSION-CHECKLIST.md` (new top-level checklist). Covers:
  - **Pre-flight asset audit** — *"always do cleaning before inviting JED on a visit"* (@Bredc). Current screenshots only (no 2019-era assets), CHANGELOGs in sync, README refreshed, license file present.
  - **Gotcha #1: Download URL vs download page URL.** JED's "Download URL" field wants the file URL (`...api.userdownload&format=raw...` or GitHub release asset URL), not the human landing page. Verifiable via `curl -sIL` — expect `Content-Type: application/zip`, not `text/html`.
  - **Gotcha #2: Logo URL must be fully qualified.** `/images/logo.svg` resolves against `extensions.joomla.org`, not your site, and 404s. Always paste full `https://www.cybersalt.com/...` URLs for logo + screenshots.
  - **Gotcha #3: Support link + license page link are required fields.** Easy to miss until you've filled in the rest of the form. Support link → cybersalt.com/support or GitHub Issues. License link → gnu.org GPL-2.0 canonical or repo `LICENSE`.
  - **Description prep workflow** — HTML→markdown convert step. JED's long-description field accepts markdown; feed the cybersalt.com article HTML through any converter (or Claude with a structure-preserving prompt) before pasting.
  - **Screenshot tooling** — ShareX recommended (free, Windows, `Ctrl+PrintScreen` for active-window-only captures).
  - **Category selection** with concrete category-to-extension-type mapping (Security / Backup / Performance / Templates / Custom Code & Display / Tools / Plug-ins → System).
  - **Update server (`updates.xml`) verification** as a hard prerequisite (cross-references `JOOMLA5-UPDATE-SERVER-GUIDE.md`).
  - **Field-by-field walkthrough of the submission form** with what-to-enter + gotchas per field.
  - **Post-submission monitoring** — reviewer queue typical 1-4 weeks; what approval/revisions/rejection look like; ongoing listing-freshness obligations per release.

### 📝 Docs

- **2026-06-24** — `README.md` Checklists section updated to list `JED-SUBMISSION-CHECKLIST.md` with one-line summary.
- **2026-06-24** — `NEW-EXTENSION-CHECKLIST.md` — new "List on JED (when extension is stable + v1.0+)" section near the bottom directing readers to the new checklist + warning against day-one submissions.

---

## v1.4.0 — 2026-05-23

Adds a new gotcha section (#21) to `JOOMLA5-COMMON-GOTCHAS.md` documenting the four-layer corruption chain that bites anyone building a Joomla 5 quickstart `custom.sql` from a real donor `mysqldump`. Hard-won from the Avant J5.4.5 quickstart rebuild loop (v10 → v14) on 2026-05-22 / 2026-05-23 — each version surfaced one new layer before the chain finally collapsed and v13 installed cleanly.

### 🚀 New

- **2026-05-23** — `JOOMLA5-COMMON-GOTCHAS.md` § 21: *Joomla 5 quickstart installer (`custom.sql`) — the four-layer corruption chain.* Documents Layer 1 (base-install row collisions in structural tables: TRUNCATE before donor REPLACE INTO), Layer 2 (`_extensions` schema drift between J5 minor versions: use `--complete-insert` so MySQL maps by column name), Layer 3 (`--skip-add-locks` removes LOCK TABLES markers that strip-filters depend on: keep `--add-locks` default), and Layer 4 (`set -e` bash + `grep -c` returning 0 aborts scripts on success: append `|| true` to diagnostic grep -c). Includes the final correct `mysqldump` flag set and the canonical TRUNCATE block for the 10 structural tables.

---

## v1.3.0 — 2026-04-29

Adds a new cross-cutting "wishlist" guide for UX/operational expectations that apply to every Cybersalt Joomla extension regardless of type.

### 🚀 New

- **`JOOMLA-EXTENSION-WISHLIST.md`** — running list of "wish every extension had" patterns that aren't required by Joomla but make the difference between professional and hobby-grade. New entries from [Brent Cordis](https://github.com/bcordis)'s 2026-04-29 chat suggestions: (1) lock-out modal during long-running operations (Bootstrap 5 modal with `static` backdrop, names the operation, shows progress when divisible, prevents double-submits); (2) API-billing transparency (disclose subscription-vs-API billing, ballpark per-call cost, own-key vs. routed, where data goes); (3) automated lint+test on every push (PHP_CodeSniffer + ESLint + PHPUnit + Jest + package validation in GitHub Actions, modeled on Joomla Bible Study's CI). Plus consolidated cross-references to existing Brain guidance already covering: post-install card, 15-language coverage, security baseline, changelog format, custom CSS tab on modules, dark-mode testing.
- **`README.md`** — added wishlist guide to Contents.

### 📝 Docs

- The wishlist is intentionally a *checklist*, not a tutorial — implementation detail stays in the per-type guides; the wishlist just tells you what to verify before shipping.

---

## v1.2.1 — 2026-04-29

Small clarifying addition to `JOOMLA5-MODULE-GUIDE.md` after a second-pass diff against [Brent Cordis](https://github.com/bcordis)'s reference material. No new file, no breaking change.

### 🔧 Improvements

- **`JOOMLA5-MODULE-GUIDE.md`** — added a "Dispatcher-side Helper Injection (HelperFactoryAware)" subsection showing the `HelperFactoryAwareInterface` + `HelperFactoryAwareTrait` pattern on the Dispatcher class, with `$this->getHelperFactory()->getHelper(...)` from inside `getLayoutData()`. Existing guide already registered `HelperFactory` in `services/provider.php` and showed a standalone helper, but never explicitly wired the two together on the dispatcher side. Includes the same `DatabaseAwareInterface` (not just trait) gotcha the com_ajax section flags later. Contrib: Brent Cordis (source: Joomla-Bible-Study/claude-skill-joomla v0.1.0 references/module.md).

---

## v1.2.0 — 2026-04-29

Second contribution batch from [Brent Cordis](https://github.com/bcordis), again sourced from [Joomla-Bible-Study/claude-skill-joomla v0.1.0](https://github.com/Joomla-Bible-Study/claude-skill-joomla/releases/tag/v0.1.0). This pass folds in the remaining reference material (component scaffold, library extensions, additional plugin patterns) that the v1.1.0 batch didn't cover. License-compatible (GPL-2.0-or-later); folded into Cybersalt's voice and security-first framing.

### 🚀 New

- **`JOOMLA5-COMPONENT-GUIDE.md`** — comprehensive component scaffold reference (~1,450 lines). Covers admin/site/api split, manifest XML, service provider with MVCFactory/ComponentDispatcherFactory/RouterFactory/CategoryFactory wiring, Extension class trait/interface pairs, controller hierarchy (BaseController vs FormController vs AdminController with security framing), AdminModel + ListModel patterns with `getStoreId()` cache-key warning, Table::check() exception pattern, modern Toolbar API via `getDocument()->getToolbar()`, form XML with `addfieldprefix`/`showon`/subform/`JComponentHelper::filterText` security, dispatcher, install/update script with Cybersalt post-install card pattern, config.xml with rules fieldset, site views with `whereIn(getAuthorisedViewLevels())`, access.xml, 13-step "adding a new entity" workflow, 20-item pre-release checklist. Cross-references existing deep-dive guides (routing, custom fields, list filters, web services, web assets, editor API, testing, gotchas, coding standards, J6 checklist) instead of duplicating. Contrib: Brent Cordis.
- **`JOOMLA5-LIBRARY-GUIDE.md`** — installable Joomla library extensions. When to use vs. component helpers or component-bundled Composer packages, directory structure, manifest XML with `<libraryname>` + `<namespace path="src">`, PSR-4 mapping rules, library PHP class style (strict_types, _JEXEC guard, final), DatabaseInterface DI for DB access, consuming libraries from components/plugins/modules, custom form fields via `addfieldprefix` (no system plugin needed), language files (.sys.ini), packaging, package-extension ordering rule (library MUST be listed before its consumers), multiple-libraries vs. one-library-with-sub-namespaces decision, pre-release checklist. Includes the warning never to use `libraries/vendor/` as `<libraryname>` (collides with Joomla core's Composer autoloader). Contrib: Brent Cordis.

### 🔧 Improvements

- **`JOOMLA5-PLUGIN-GUIDE.md`** — added four sections before Example Repositories: (1) Common Plugin Groups reference table covering 14 groups (content, system, finder, task, webservices, schemaorg, user, authentication, installer, editors, editors-xtd, quickicon, fields, privacy) with the events that matter in each; (2) Task Plugin pattern with `TASKS_MAP`, `TaskPluginTrait`, `ExecuteTaskEvent`, `TaskStatus` return values, langConstPrefix-derived TITLE/DESC keys; (3) Webservices Plugin with `onBeforeApiRoute` + `ApiRouter::createCRUDRoutes`, cross-ref to web services guide; (4) Finder Plugin with `Adapter` base class for hooking custom component content into Smart Search. Contrib: Brent Cordis.
- **`README.md`** — added the two new guides to the Contents section.

### 📝 Docs

- **`CONTRIBUTORS.md`** — recorded the v1.2.0 intake date and confirmed the same upstream pin (`v0.1.0` of `Joomla-Bible-Study/claude-skill-joomla`).

---

## v1.1.0 — 2026-04-29

Significant expansion of Joomla 5/6 component architecture coverage, testing patterns, web asset management, and editor API. Most of this batch is contributed material from [Brent Cordis](https://github.com/bcordis), sourced from [Joomla-Bible-Study/claude-skill-joomla v0.1.0](https://github.com/Joomla-Bible-Study/claude-skill-joomla/releases/tag/v0.1.0) (GPL-2.0-or-later, license-compatible with the Brain). See `CONTRIBUTORS.md` for the full attribution. Folded into Cybersalt's voice and aligned with the existing security-first framing.

### 🚀 New

- **`CONTRIBUTORS.md`** — credit-and-attribution policy, contributor list. Tim Davis as maintainer, Brent Cordis credited for the v1.1.0 contributed material.
- **`CHANGELOG.md`** — this file. Establishes Brain-level versioning starting at v1.0.0 baseline (current state of the repo prior to this commit) and v1.1.0 for this contribution batch.
- **`JOOMLA-CODING-STANDARDS.md`** — PHPDoc/DocBlock formatting (whitespace alignment, tag ordering, single-line vs multi-line block rules), ESLint configuration for Joomla extension JavaScript, PHP_CodeSniffer setup, inline comment guidance. Contrib: Brent Cordis.
- **`JOOMLA5-TESTING-GUIDE.md`** — PHPUnit + real Joomla CMS classes (no stubs), `getQueryStub()` test helper, model/table/helper test patterns, JavaScript testing with Jest, common testing gotchas (constants in test bootstrap, `setExpectedException` deprecation, `Factory::getApplication()` mocking). Contrib: Brent Cordis.
- **`JOOMLA5-WEB-ASSETS-GUIDE.md`** — `joomla.asset.json` schema, Web Asset Manager URI auto-resolution rules, non-standard asset paths, inline asset registration, dependency declarations, version pinning. Contrib: Brent Cordis.
- **`JOOMLA5-EDITOR-API-GUIDE.md`** — `JoomlaEditor` JavaScript API for getting/setting editor content, editor decorator pattern (implementing a custom editor), XTD button plugins (extension buttons in the editor toolbar), modal-button content-selection pattern, custom editor form fields, editor plugin registration. Contrib: Brent Cordis.
- **`JOOMLA5-COMMON-GOTCHAS.md`** — catalog of Joomla 5/6 gotchas not already covered in `JOOMLA5-EDGE-CASE-SCENARIOS.md` or `JOOMLA5-UI-PATTERNS.md`: BaseController vs FormController, J5/6 controller API differences, plugin manifest `<files>` naming, plugin language `.sys.ini` requirements, AdminModel + Table CRUD pattern, `Route::_()` task= routing for list-to-edit links, `form.validate` web asset for form views, `HttpFactory` namespace, `Registry::get()` defaults, `Text::script()` registration timing, `Joomla.Text._()` returns raw key when unregistered, batch task routing, hidden menu items for SEF routing, Bootstrap 5 dynamic modal cleanup, dark mode (`bg-light` / `btn-outline-*` warnings), `getStoreId()` in `ListModel`. Contrib: Brent Cordis.

### 🔧 Improvements

- **`JOOMLA6-CHECKLIST.md`** — added Joomla 6 deprecation matrix: `$db->getQuery(true)` → `$db->createQuery()`; `Joomla\CMS\Input\Input` → `Joomla\Input\Input` (namespace move); `CMSObject` deprecated → use `stdClass` for plain data carriers; `Joomla\CMS\Filesystem\File`/`Folder` deprecated; `Factory::getDate()` and similar wrappers moved under `Factory::getApplication()->...`. Also added the modern Toolbar API pattern (using `Toolbar::getInstance()` with method-chained button factories instead of `ToolbarHelper::*` static calls). Contrib: Brent Cordis.
- **`JOOMLA5-COMPONENT-ROUTING.md`** — added the SEF router callback naming convention (`getCategoryRoute`, `getYourViewRoute` lookups in helper classes) and the hidden menu items pattern for SEF routing of views that don't have a user-visible menu item. Contrib: Brent Cordis.
- **`README.md`** — added new guides to the Contents section, added a Versioning + Changelog section pointing to this file.

### 📝 Docs

- The Joomla-Brain itself now has versioning and a changelog. Previously there was none — every contribution was just another commit on `main` with no semantic boundary.

---

## v1.0.0 — 2026-04-29 (baseline)

Pre-existing state of the repo prior to introducing Brain-level versioning. Cataloged here so v1.1.0 has a meaningful predecessor to compare against. No content changes were made for v1.0.0 itself — it represents the repo as of commit `23c8dd4` ("REPOS-USING-BRAIN: cs-template-integrity v2.0.0 status update").

Existing content at v1.0.0:

- `README.md`, `JOOMLA5-CHECKLIST.md`, `JOOMLA6-CHECKLIST.md`, `NEW-EXTENSION-CHECKLIST.md`, `VERSION-BUMP-CHECKLIST.md`
- `JOOMLA5-MODULE-GUIDE.md`, `JOOMLA5-PLUGIN-GUIDE.md`, `JOOMLA5-COMPONENT-ROUTING.md`, `JOOMLA5-CUSTOM-FIELDS-GUIDE.md`, `JOOMLA5-UPDATE-SERVER-GUIDE.md`, `JOOMLA5-LIST-FILTERS-GUIDE.md`, `JOOMLA5-LANGUAGE-FILES-GOTCHAS.md`, `JOOMLA5-UI-PATTERNS.md`, `JOOMLA5-WEB-SERVICES-API-GUIDE.md`, `JOOMLA5-TEMPLATE-OVERRIDES.md`, `JOOMLA5-EDGE-CASE-SCENARIOS.md`
- `COMPONENT-TROUBLESHOOTING.md`, `JOOMLA3-COMPONENT-GUIDE.md`, `JOOMLA3-PLUGIN-GUIDE.md`
- `PACKAGE-BUILD-NOTES.md`, build scripts (`build-package.bat`, `build-package.ps1`, `build-simple.ps1`, `build-and-validate.ps1`), encoding utilities (`check-encoding.ps1`, `convert-utf8.ps1`), `validate-package.ps1`, `create-template.ps1`
- `company-info.md`, `REPOS-USING-BRAIN.md`, `.claude/skills/joomla-development.md`

---

## Maintenance notes

- **When to bump**: Decide based on the consumer impact. New guide = MINOR. Renaming or removing a guide = MAJOR. Typo fix = PATCH.
- **Tag the release**: After bumping, `git tag v1.1.0 && git push --tags`. Submodule consumers can then pin to a specific tag instead of always tracking `main` if they want stability.
- **Keep entries terse but specific**: each bullet should name the file affected, what changed, and (for contributed material) who contributed.
