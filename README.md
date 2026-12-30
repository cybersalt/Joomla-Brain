# Joomla Brain

This repository contains best practices, scripts, and documentation for Joomla component and package development. It is designed to be included as a submodule in other Joomla projects.

> **Disclaimer**: This is a living document that evolves as we learn, build, and correct mistakes. Content may change at any time — patterns may be revised, guidance may be updated, and errors may be fixed as our understanding of Joomla development deepens. Always check for updates.

## ⚠️ SECURITY IS THE #1 PRIORITY

**Every piece of code we write must be developed with security as the primary focus.** This is non-negotiable for all Cybersalt extensions, whether internal or public. **The bar is "passes a security review with zero HIGH or MEDIUM findings"** — run the `security-review` skill before tagging any release.

Before writing any code, consider:
- **SQL Injection**: Always use `$db->quote()`, `$db->quoteName()`, prepared statements. Never concatenate user input into queries.
- **XSS**: Always escape output — `htmlspecialchars()` for HTML, `esc()` helper for JavaScript `innerHTML`, DOM APIs over string concatenation. Includes `Text::_()` output in installer scripts (`script.php`'s `postflight()` echoes into Joomla's installer frame).
- **CSRF**: Always check `Session::checkToken()` on form submissions and AJAX handlers — including GET-form download/restore links via `$this->checkToken('get')` plus `Session::getFormToken()` appended to the URL.
- **Access Control**: Always verify user permissions (`$user->authorise()`) before data modifications. Components MUST ship `admin/access.xml` with custom `<name>.view` and `<name>.write` actions, and gate **every** controller method (admin AND API) with the matching check. **A valid Joomla API token does NOT authorise any specific component on its own.**
- **Information Disclosure**: Never expose raw exception messages, SQL errors, or file paths to users. Log them and show generic messages.
- **Input Validation**: Always validate ORDER BY columns against an explicit allowlist. Always validate and sanitize user input.
- **File-write safety** (only relevant if your extension writes files under `JPATH_ROOT`): separator-anchored `str_starts_with` for containment (NOT `strpos`), PHP-extension whitelist for the specific subtree your extension owns, `opcache_invalidate()` after every write, never accept free-form `file_path` from request bodies — look the path up server-side from a database row instead.
- **Response headers**: sanitize any user-derived value reflected into `Content-Disposition`/`Content-Type` via `preg_replace('/[^A-Za-z0-9._-]/', '-', …)`. `str_replace('"', '', …)` is not enough.

See `NEW-EXTENSION-CHECKLIST.md` → "Security Baseline" for the full checklist, and `COMPONENT-TROUBLESHOOTING.md` → "Security Checklist for Public Extensions".

## Contents

### Guides (Detailed References)
- `JOOMLA5-COMPONENT-GUIDE.md`: Comprehensive component scaffold reference — admin/site/api split, MVC factories, controller hierarchy with security framing (BaseController vs FormController vs AdminController), AdminModel + ListModel patterns with `getStoreId()` cache key, Table::check() exception pattern, modern Toolbar API, form XML with `addfieldprefix`/`showon`/subform/`filterText` security, dispatcher, install/update script, access.xml, 13-step new-entity workflow, 20-item pre-release checklist
- `JOOMLA5-MODULE-GUIDE.md`: Full module development guide (Dispatcher + Legacy patterns)
- `JOOMLA5-PLUGIN-GUIDE.md`: Full plugin development guide — Content/System plugins, 14-group reference table, Task plugin pattern (TASKS_MAP + TaskPluginTrait + ExecuteTaskEvent), Webservices plugin (`onBeforeApiRoute` + `createCRUDRoutes`), Finder plugin (Adapter base class for Smart Search)
- `JOOMLA5-LIBRARY-GUIDE.md`: Installable Joomla library extensions — when to use, manifest XML with `<libraryname>` + `<namespace>`, PSR-4 mapping rules, library class style, DatabaseInterface DI, custom form fields via `addfieldprefix`, packaging, package-extension ordering, multiple-libraries vs. one-with-sub-namespaces
- `JOOMLA5-COMPONENT-ROUTING.md`: Component SEF routing with RouterBase
- `JOOMLA-INTERNAL-LINKING-GUIDE.md`: **⭐ Always author internal links as non-SEF `index.php?option=…` URLs, never hard-coded SEF paths.** Links written inside Joomla content (articles, `mod_custom` modules, footers, category descriptions) must encode *identity* (`id=`/`Itemid=`), not a *path* — `plg_system_sef` rewrites them to the current SEF URL at render time, so they survive alias edits, category moves, menu restructures, SEF-setting changes and multilingual prefixes. Covers the exact format per destination type (article, article-with-menu-item, category list vs `layout=blog`, bare `Itemid`, non-`com_content` components, home page), where to read the values (a menu item's `link` column *is* the canonical non-SEF URL), a verification sweep that fails loudly if `plg_system_sef` is off, and the anti-patterns (hard-coded SEF, absolute self-links, `href="/"`, menu-item type *URL* never being rewritten)
- `JOOMLA-CORE-FEATURES-REFERENCE.md`: **What Joomla's standard fields actually do**, checked in core code, for help text, docs and demo-video scripts. Covers the Metadata tab (keywords feed Related Articles on article pages and keyword-matched Banners on any page, and are ignored by Google; description, author, rights, robots) and the Language field on multilingual sites (Language Filter, All, associations, and extensions whose Language field does nothing on the site)
- `JOOMLA-MULTILINGUAL-SITES-GUIDE.md`: **Making a Joomla site multilingual with core Joomla, no Falang needed.** When Falang does make sense, what each language needs (pack, content language, categories, articles, menu with its own home item, text modules), the order of work that keeps half-finished languages away from visitors, gotchas (content left on All becomes duplicate pages, bulk saves reset Modified dates, module managers that ignore the Language field), and how to have an AI translate safely
- `JOOMLA-ACCESSIBILITY.md`: **WCAG 2.2 AA for our templates and extensions.** Template basics (`lang` on `<html>`, viewport without zoom lock, landmarks, a skip link that moves focus, `:focus-visible` ring, `scroll-padding-top` under sticky headers), menus and toggles (`aria-expanded`, Escape, hover panels), slideshows (Pause, real button dots, 24 px targets), contrast including text over photos, extension output (live regions for AJAX messages, form labels, `autocomplete` tokens, session keepalive, login paste), admin screens, the every-page testing routine, and how fixes ride the next release
- `JOOMLA5-CUSTOM-FIELDS-GUIDE.md`: Creating custom fields programmatically
- `JOOMLA5-UPDATE-SERVER-GUIDE.md`: Update server setup, authenticated downloads, `/extension.xml` behavior
- `JOOMLA5-LIST-FILTERS-GUIDE.md`: Admin list views — js-stools filter bar, Choices.js on every select, sortable column headers, pagination, clickable count cards (match native Article Manager / User Manager)
- `JOOMLA5-LANGUAGE-FILES-GOTCHAS.md`: Where Joomla actually loads language files from, INI encoding traps (em-dashes, smart quotes), plugin `.sys.ini` requirements, why translations silently break, and how one entity-mangled closing tag in a field description swallows every remaining tab in an admin form
- `JOOMLA5-UI-PATTERNS.md`: Cache-busting with filemtime, self-contained modal dialogs, dark mode CSS overrides, config page fieldset layouts, pre-flight dialog pattern for destructive operations, Joomlatools Files gotchas, Joomla API PATCH quirks, `HTMLHelper::script` silently dropping `defer` from `$options`, colour form fields (the three `control` layouts, why `control="simple"` is a 12-swatch trap, alpha via `format="rgba"`, bundling a modern picker, and the jQuery that vanishes when minicolors does)
- `JOOMLA6-UPGRADE-NOTES.md`: Taking a real site from Joomla 5 to 6 — the compat-plugin precondition that blocks the upgrade (and breaks the site *before* it runs), deriving the alias map from J5's own classmap, orphan J3 components fatalling every page, the `core:update` finalize crash and its recovery, why `maintenance:database --fix` silently skips **every data migration**, and the half-registered new-in-J6 extensions that 500 article views while the home page stays 200
- `JOOMLA5-WEB-SERVICES-API-GUIDE.md`: Building component endpoints — `X-Joomla-Token` (NOT `Authorization: Bearer`), the mandatory `plg_webservices_*` route registration, `:id` capture quirks on POST routes, ACL gate at every controller method, JsonapiView/ApiController wiring
- `JOOMLA-MCP-SERVER-GUIDE.md`: Building an MCP server inside a Joomla extension — three-package architecture, JSON-RPC over a single endpoint, `Authorization: Bearer` → `X-Joomla-Token` translation, the `ob_start` guard against PHP-warnings-corrupting-JSON-RPC, `Joomla\Event\Event` (NOT `AbstractEvent` — reflection OOM), tool registration via custom event, ACL per-MCP-method, the introspection trio for wrapping third-party extensions with no API (4SEO style), bulk write tools, pre-flight validators, the locked-plugin trap, add-ons-as-separate-plugins for paid SKU separation. Source: `cs-mcp-for-j` v1.0–v1.6.
- `JOOMLA5-TEMPLATE-OVERRIDES.md`: `#__template_overrides` schema (`hash_id` is base64 of the relative path, NOT a hash), path resolution from `hash_id` first segment, write-side safety guards (separator-anchored containment check, PHP-extension whitelist, `opcache_invalidate`)
- `JOOMLA5-EDGE-CASE-SCENARIOS.md`: Catalog of environmental / third-party conditions that break extensions and the patterns for detecting and handling them. Covers Akeeba Admin Tools `.htaccess` blocks, RewriteBase in subdirectory staging, Joomlatools Fileman container paths, Composer autoloader hash mismatches, non-standard log directories, CDN caching. Living reference — add new scenarios here as they're encountered.
- `REGULAR-LABS-SOURCERER-NOTES.md`: Embedding code (PHP / JS / JSON-LD) in Joomla content via Regular Labs Sourcerer `{source}` tags. The mental model (Sourcerer echoes executable PHP; it does NOT protect a raw `<script>` tag — that renders as literal text), the JSON-`{ }`-braces-collide-with-Sourcerer's-tag-chars trap (build with `array()` + `json_encode`, never paste raw JSON), Email-Cloaking mangling literal emails at `prepare_content=1` (`chr(64)` / turn Prepare Content off), single-line-PHP requirement, and the WAF-404s-scripted-`<?php`-POSTs-but-not-browser-saves gotcha. Includes the canonical environment-proof JSON-LD pattern (`Uri::root()` + `chr(64)`).
- `JOOMLA5-WEB-ASSETS-GUIDE.md`: Web Asset Manager (`joomla.asset.json`) — URI auto-resolution rules (never include `css/` or `js/` in `uri`), vendor-asset paths via `registerAndUseScript`, inline asset XSS-safe interpolation (`json_encode` for strings), dependency declarations including `core` and the jQuery-not-in-core gotcha for J5/6, Bootstrap 5.3 dark-mode class warnings
- `JOOMLA5-EDITOR-API-GUIDE.md`: Modern `JoomlaEditor` JavaScript API vs deprecated `Joomla.editors.instances`, XTD button plugin pattern (`SubscriberInterface` + `onEditorButtonsSetup` + `JoomlaEditorButton.registerAction`), three button action types (insert / modal / custom), modal-iframe `postMessage` content selection, editor form-field XML `filter="JComponentHelper::filterText"` as the #1 XSS preventer
- `JOOMLA5-TESTING-GUIDE.md`: PHPUnit + Jest patterns. Real-CMS bootstrap loading both `libraries/loader.php` and `libraries/vendor/autoload.php`, `getQueryStub()` helper anonymous-class pattern for `DatabaseQuery`, five testing gotchas (DatabaseInterface vs DatabaseDriver for `createQuery()`, CMSApplicationInterface vs CMSApplication for `getSession()`, vendor-autoloader requirement, `createStub()` vs `createMock()`, `Factory::getApplication()` setup/teardown)
- `JOOMLA5-COMMON-GOTCHAS.md`: 17 traps from real builds — BaseController vs FormController vs AdminController security implications, J5 controller API differences (no `getInput()`/`getApplication()`), J5/J6 typed-event compatibility, plugin manifest naming (`{element}.xml` only), `$autoloadLanguage = true` and locale prefix for plugin language files, `HttpFactory` namespace (`Joomla\CMS\Http`, not `Joomla\Http`), `Text::script()` registration timing, BS5 dynamic-modal cleanup, `getStoreId()` cache invalidation in ListModel, more
- `JOOMLA-CODING-STANDARDS.md`: PHPDoc/DocBlock conventions (alignment with two+ spaces, `@since` required, no `@author`), JavaScript ESLint flat-config (`eslint.config.mjs`), PHP_CodeSniffer setup with `joomla/coding-standards`, inline comment rules (`//` only, never `#`)
- `COMPONENT-TROUBLESHOOTING.md`: Component installation/loading diagnostics
- `JOOMLA3-COMPONENT-GUIDE.md`: Legacy Joomla 3 component reference
- `JOOMLA3-PLUGIN-GUIDE.md`: Legacy Joomla 3 plugin reference

### Checklists
- `JOOMLA5-CHECKLIST.md`: Pre-release checklist for Joomla 5
- `JOOMLA7-READINESS.md` + `tools/compat-scan.php` + `JOOMLA7-REMOVALS-6.2.md` (`tools/j7-removals.py`): Getting ready for Joomla 7 while Joomla 6 is current. The per-release rule (static scan + a real test with both Backward Compatibility plugins off), the sandbox traps, the 468 things Joomla 6.2 marks "removed in 7.0" with their replacements, and the status of each scanned Cybersalt extension
- `JOOMLA6-CHECKLIST.md`: Pre-release checklist for Joomla 6 (building extensions **for** J6 — see `JOOMLA6-UPGRADE-NOTES.md` for migrating a site **to** J6)
- `NEW-EXTENSION-CHECKLIST.md`: Creating a new Cybersalt extension
- `VERSION-BUMP-CHECKLIST.md`: Version bump steps
- `JED-SUBMISSION-CHECKLIST.md`: Listing an extension on the Joomla Extensions Directory — pre-flight asset audit (current screenshots, full-URL logos, fresh CHANGELOGs), the three first-timer gotchas (download URL vs page URL, full-URL logo, support + license links required), field-by-field walkthrough of the JED submission form, category selection, post-submission monitoring. Distilled from the live cs-template-integrity v2.4.2 JED submission on WMW #343 (2026-06-24).
- `JOOMLA-EXTENSION-WISHLIST.md`: Cross-cutting UX/operational expectations every Cybersalt extension should ship with — lock-out modals during long-running operations, API-billing transparency, automated lint+test on every push, plus consolidated reminders for post-install card, 17-language coverage, security baseline, dark-mode testing

### Build & Packaging
- `PACKAGE-BUILD-NOTES.md`: Package naming, 7-Zip requirement, common errors
- `INTEGRITY-CHECK.md` + `tools/integrity/`: **standard for every extension.** The build writes `integrity.json` (size + SHA-256 of every shipped file), and the extension's dashboard or settings page shows a red alert when an update left files missing, empty or changed. Joomla doesn't roll back failed updates; Imunify360 Proactive Defense is one real cause.
- `CPANEL-API-NOTES.md`: Pushing in-development extension files directly to a cPanel-hosted staging Joomla via UAPI — when to use vs ZIP install, `Fileman::upload_files` (multipart) vs `Fileman::save_file_content` (AdminBin buffer trap), the relative-path-only gotcha (absolute `/home/<user>/...` is silently sandboxed), OPcache invalidation
- `build-package.bat` / `build-package.ps1` / `build-simple.ps1`: Build scripts
- `check-encoding.ps1` / `convert-utf8.ps1`: File encoding utilities
- `validate-package.ps1`: Package validation
- `create-template.ps1`: Extension template generator
- `add-ci.ps1`: Copies the CI template (`templates/.github/workflows/ci.yml` + `templates/tests/check.php`) into an extension repo

### Other
- `company-info.md`: Cybersalt author/copyright details
- `REPOS-USING-BRAIN.md`: Repositories using this submodule
- `.claude/skills/joomla-development.md`: Claude Code quick-reference skill

## Best Practices Overview

### Joomla 5 & Joomla 6
- Use only Joomla native libraries (no third-party dependencies)
- Minimum PHP version: 8.3.0 for Joomla 6, 8.1.0 for Joomla 5
- Modern namespace usage: `use Joomla\CMS\Factory` instead of `JFactory`
- Modern event system: Use `SubscriberInterface` for plugins
- Asset management: Use Joomla's Web Asset Manager for CSS/JS
- File operations: Use `Joomla\CMS\Filesystem\File` and `Joomla\CMS\Filesystem\Folder`
- Database: Use `Joomla\Database\DatabaseInterface` and `Joomla\CMS\Factory::getDbo()`
- Input handling: Use `Factory::getApplication()->getInput()`
- Manifest version: Use `version="6.0"` for Joomla 6, `version="5.0"` for Joomla 5
- Only the package manifest should declare `<updateservers>`
- Structured exception handling and logging: Use `Joomla\CMS\Log\Log`
- AJAX error display: Show full stack traces in Joomla's message container, formatted in monospace
- No alert() popups: Use Bootstrap alerts in the system message container
- Build scripts: Use 7-Zip only (see `PACKAGE-BUILD-NOTES.md`)
- Versioning: Use semantic versioning (MAJOR.MINOR.PATCH)
- **Language files are MANDATORY**: All extensions MUST use Joomla's core language system — see Language System below
- **Styling tab + Custom CSS**: Every extension with front-end output (modules, plugins, components) MUST include a Styling tab with quick styling options (empty = inherit the template) and a Custom CSS box, escaped at output. See `JOOMLA-EXTENSION-WISHLIST.md` and `JOOMLA5-MODULE-GUIDE.md`
- **Enhanced multi-select fields**: Use `layout="joomla.form.field.list-fancy-select"` — see `JOOMLA5-MODULE-GUIDE.md`

## Language System Requirements

**CRITICAL**: All Joomla extensions MUST use the core Joomla language system. Never hardcode user-facing text.

### Key Rules

1. **XML manifests** must use language constants: `<name>MOD_MYMODULE</name>` (not `<name>My Module</name>`)
2. **All field labels and descriptions** must use language constants
3. **Language files** must be UTF-8 without BOM
4. **Language file naming**: `mod_modulename.ini`, `plg_type_element.ini` + `.sys.ini`, `com_componentname.ini` + `.sys.ini`
5. **Use existing Joomla constants** where appropriate: `JYES`, `JNO`, `JFIELD_BASIC_LABEL`, etc.

### Language File Format

```ini
; Extension Name - Language File
; Copyright (C) 2025 Your Name. All rights reserved.
; License GNU General Public License version 2 or later

MOD_MYMODULE="My Module"
MOD_MYMODULE_XML_DESCRIPTION="Description of the module."
MOD_MYMODULE_FIELD_SETTING_LABEL="Setting"
MOD_MYMODULE_FIELD_SETTING_DESC="Description of the setting."
```

### PHP Usage

```php
use Joomla\CMS\Language\Text;

echo Text::_('MOD_EXAMPLE_TITLE');           // Simple string
echo Text::sprintf('MOD_EXAMPLE_COUNT', $n); // With placeholder
echo Text::plural('MOD_EXAMPLE_N_ITEMS', $n); // Plural forms
```

### Core Languages (MANDATORY for all PHP Web Design extensions)

All extensions MUST include translations for these 17 core languages:
en-GB, nl-NL, de-DE, es-ES, fr-FR, it-IT, pt-BR, ru-RU, pl-PL, ja-JP, zh-CN, tr-TR, el-GR, cs-CZ, sv-SE, nb-NO, nn-NO

(Norwegian Bokmål `nb-NO` and Nynorsk `nn-NO` were added 2026-05-06. The 16 non-en-GB files go in at the first published release, not during test builds; see `JOOMLA-EXTENSION-WISHLIST.md`.)

## Changelog Format

**MANDATORY**: All extensions MUST maintain both `CHANGELOG.md` and `CHANGELOG.html` files, kept in sync.

- **CHANGELOG.md**: Markdown with emoji section headers (🚀 New | 🔧 Improvements | 📦 Build | 🐛 Fixes | 🔍 Security | 📝 Docs)
- **CHANGELOG.html**: Article-ready HTML — NO `<html>`, `<head>`, `<body>`, or `<style>` tags. Use semantic HTML with class names (`changelog-container`, `version-badge`, `date`, `section-icon`). Use direct emojis (🚀), not HTML entities.
- **Joomla's Changelog button** reads neither of those. It needs `<changelogurl>` in the manifest and in each update entry, pointing at Joomla-format XML. See `JOOMLA5-UPDATE-SERVER-GUIDE.md` → "The Changelog Button".

### CHANGELOG.html Structure

```html
<div class="changelog-container">
    <h1>📋 Extension - Changelog</h1>
    <h2>
        <span class="version-badge">v1.2.0</span>
        <span class="date">2025-11-20</span>
    </h2>
    <h3><span class="section-icon">🚀</span>New Features</h3>
    <ul>
        <li><strong>Feature</strong>: Description</li>
    </ul>
</div>
```

## Usage Guide

### Adding Joomla-Brain to Your Project

```bash
git submodule add https://github.com/cybersalt/Joomla-Brain.git .joomla-brain
git commit -m "Add Joomla-Brain submodule"
```

### Updating Joomla-Brain

```bash
git submodule update --remote .joomla-brain
git add .joomla-brain
git commit -m "Update Joomla Brain submodule"
```

### Cloning a Project with Joomla-Brain

```bash
git clone --recurse-submodules <your-repo-url>
```

Or after cloning:

```bash
git submodule init && git submodule update
```

### Example Integration

See [cs-category-grid-display](https://github.com/cybersalt/cs-category-grid-display) for a complete example.

## Versioning & Changelog

Joomla Brain uses semantic versioning at the repository level so consumers (the projects that include this as a submodule) can pin to a known-good revision and audit what changed when they bump.

- **`CHANGELOG.md`** — section-by-section record of what landed in each Brain release. Same emoji conventions as our extension changelogs (🚀 New | 🔧 Improvements | 📦 Build | 🐛 Fixes | 🔍 Security | 📝 Docs).
- **`CONTRIBUTORS.md`** — credit and attribution policy. Guides stay in Cybersalt's voice; named contributions are acknowledged here and in the matching `CHANGELOG.md` entry + commit message.
- **Tags** — releases are tagged `v1.0.0`, `v1.1.0`, etc. on `main`. Bump `MINOR` when a guide is added or substantially expanded; bump `PATCH` for fixes and small clarifications.

When contributing, update `CHANGELOG.md` in the same commit (or PR) as the change, and reference any external contributors in `CONTRIBUTORS.md`.

## Contributing
Feel free to add more best practices and scripts to help Joomla developers!
