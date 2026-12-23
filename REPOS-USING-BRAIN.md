# Repositories Using Joomla Brain

This file tracks repositories that use the Joomla Brain as a submodule. Use these as references for working implementations.

## Active Repositories

### Plugins
| Repo | Type | Description | Status |
|------|------|-------------|--------|
| [cs-autogallery](https://github.com/cybersalt/cs-autogallery) | Content Plugin | Bootstrap 5 gallery with GLightbox | Joomla 5 native (services/provider) |
| [cs-smart-pagenav](https://github.com/cybersalt/cs-smart-pagenav) | Content Plugin | Natural-sort article Previous/Next for numbered series — puts Psalm 2 before Psalm 10, where Joomla's only alphabetical option is a lexical sort that breaks at ten. Runs *after* core `plg_content_pagenavigation` on the same `onContentBeforeDisplay` event and overwrites `$row->pagination` for opted-in categories only; install script pins the plugin ordering so the "last writer wins" race is deterministic. Adds subcategory-spanning sequences and optional wrap-around, neither of which core can do. Repo carries a full annotated analysis of core's prev/next read from the Joomla 6.0.3 source — **including why a template override can never change the ordering** (core resolves `$row->prev`/`$row->next` to finished URL strings before including its layout). v0.1.0 scaffold 2026-08-13, not yet field-tested. | Joomla 5/6 native (SubscriberInterface, `EventInterface`-tolerant handler for pre-5.3 dispatch, custom `FormField` classes, category picker, GitHub Actions CI, update server wired) |
| [cs-joomla-router-tracer](https://github.com/cybersalt/cs-joomla-router-tracer) | System Plugin | Router/URL logging for debugging redirect loops | Joomla 5 native (SubscriberInterface, com_ajax) |
| [cs-browser-page-title](https://github.com/cybersalt/cs-browser-page-title) | System Plugin | Sets browser title from custom field | Joomla 5 native (services/provider) |
| [cs-userback-admin](https://github.com/cybersalt/cs-userback-admin) | System Plugin | Userback integration with frontend/backend detection | Joomla 5 native |
| [cs-siteground-cache-for-joomla](https://github.com/cybersalt/cs-siteground-cache-for-joomla) | System Plugin | SiteGround cache integration, auto-purge, admin toolbar button, log viewer | Joomla 5 native (SubscriberInterface, com_ajax, custom fields, header injection) |
| [cs-registration-redirect](https://github.com/cybersalt/cs-registration-redirect) (private) | System Plugin | Redirects users to a configurable URL after com_users registration completes — closes the gap that the per-menu-item-only stock redirect leaves | Joomla 4/5/6 native (SubscriberInterface, onAfterRoute, full update server) |
| [cs-hikashop-login-redirect](https://github.com/cybersalt/cs-hikashop-login-redirect) (private) | System Plugin | Catches HikaShop's "404-instead-of-access-denied" response and redirects Guests to login with a `return=` parameter so they bounce back to the product after authenticating | Joomla 4/5/6 native (SubscriberInterface, **onError** hook, full update server) |
| [cs-menu-item-conditions](https://github.com/cybersalt/cs-menu-item-conditions) (private) | System Plugin | Per-menu-item, per-page visibility — adds a Conditions tab to the menu item edit form with **picker dropdowns** for menu items / components / views (no manual ID entry) and a **URL match builder** with operator selector (Contains/Equals/Begins/Ends/Regex). Strips matching `<li>` blocks in `onAfterRender` so hover handlers and embedded scripts (Turnstile, reCAPTCHA, etc.) never initialize on hidden items. v1.0.0 first stable release 2026-05-06. | Joomla 5/6 native (SubscriberInterface, `onContentPrepareForm` for `com_menus.item`, custom `ListField` for views, subform with operators for URL rules, balanced-tag walker for nested submenus) |
| [cs-edge-cache-marker](https://github.com/cybersalt/cs-edge-cache-marker) | System Plugin | Sets `cs_edit_session=1` cookie on `onUserAfterLogin` for editor-group users so upstream edge caches (Cloudflare, SiteGround NGINX, Fastly, Varnish, Bunny, NGINX proxy_cache) can bypass cached HTML for authenticated editor sessions while still serving cached HTML at edge speed to everyone else. Complement to per-cache purge plugins like cs-siteground-cache-for-joomla. v1.0.1 first stable release 2026-07-02. | Joomla 5/6 native (SubscriberInterface, `onUserAfterLogin`/`onUserAfterLogout`, group-scoped filter, session-cookie default, GPL-2 — public, update server live) |
| [cs-template-cache-clear](https://github.com/cybersalt/cs-template-cache-clear) | System Plugin | Empties Joomla's page cache when a site template style is saved (Save, Save & Close, API, front-end Template Settings) or made the default, so visitors see template changes straight away. Adds a "Clear cache on save" switch to every site template style via `onContentPrepareForm`; a template can declare its own `clearcacheonsave` field instead. Will ship with the VMT/ET templates. Free; released via cs-Release-Manager (package 83). v1.0.0 released 2026-12-03. | Joomla 5/6 native (SubscriberInterface, typed `AfterSaveEvent`/`PrepareFormEvent`/`AfterCleanCacheEvent`, `onContentCleanCache` to catch the Default star, integrity check, 17 languages) |
| [cs-articles-module-maxxed](https://github.com/cybersalt/cs-articles-module-maxxed) | System Plugin | Adds a "Skip first N articles" setting to Joomla's core articles modules (`mod_articles`, `mod_articles_category`, `mod_articles_latest`): bumps the count in `onAfterModuleList`, strips the first N items (grouped output too) in `onAfterRenderModule`, places the field right after the module's own count. Works under Regular Labs Advanced Module Manager. Free; released via cs-Release-Manager (package 11). v1.4.0 released 2026-10-20; Brain submodule + standards pass 2026-12-01 (unreleased). | Joomla 5/6 native (SubscriberInterface, typed events, fancy-select `ListField` subclass, Support-tab message form via com_ajax, integrity check, 17 languages) |

### Packages
| Repo | Type | Description | Status |
|------|------|-------------|--------|
| [cs-sealed-once](https://github.com/cybersalt/cs-sealed-once) (private) | Free and Pro package (com + plg_task; Pro: com + plg_system + SMS plugin group) | Sends passwords, private messages and files as a link that opens once. Encryption in the browser, a feature-per-folder build where one word in `split.json` moves a feature between Free and Pro, own pages without the site's template, page tests in Playwright | Joomla 5/6 native, 1.0.0 in development |
| [cs-shippo-for-virtuemart](https://github.com/cybersalt/cs-shippo-for-virtuemart) (private) | Package (VirtueMart shipment plugin) | Live Shippo shipping rates at the VirtueMart 4 checkout, service drop-down under one method, encrypted tokens | Legacy `vmPSPlugin` class (VirtueMart needs it) + namespaced `src/` helpers, shipped-file integrity field |
| [cs-continuous-learning](https://github.com/cybersalt/cs-continuous-learning) | Package | Continuous learning system — topics, article tagging, custom fields | Joomla 5 native (component + 2 plugins) |
| [cs-cron-master](https://github.com/cybersalt/cs-cron-master) (private) | Package (com + plg_system) | Generic cron-job manager with pluggable handlers. Drop a `HandlerInterface` class in `admin/src/Handler/` and the registry auto-discovers it. Three trigger modes per job (manual / front-dispatch / system-cron). First handler bundled: RSTickets! Pro IMAP/POP3 polling — clean-room replacement for RSJoomla's `plg_system_rsticketsprocron`. v1.0.0 released 2026-05-23. | Joomla 5/6 native (admin component, system plugin, J5/6 CLI app, BootableExtensionInterface, SubscriberInterface, custom HandlerListField + JobListField pickers, Diagnostics view for handler deps, every-column filter coverage, dark-mode safe) |
| [cs-0-9-and-a-z-menu](https://github.com/cybersalt/cs-0-9-and-a-z-menu) (private) | Package (mod + plg_system) | Cybersalt 0-9 and A-Z Menu: an A-Z / 0-9 browse bar that filters `com_content` category listings by the first character of the article title. The filter is one index-friendly `WHERE` on a thin `ArticlesModel` subclass, armed for a single model build per request so other article modules on the page are never filtered; pagination, counts, fields and ordering stay core. Brain submodule + standards pass 2026-09-30 (CHANGELOG.html, changelog.xml, post-install card, plugin auto-enable, Cybersalt branding). | Joomla 5/6 native (Dispatcher-free legacy module entry + namespaced helper/fields, SubscriberInterface system plugin decorating com_content's MVC factory, Release Manager update server) |
| [cs-extension-manager](https://github.com/cybersalt/cs-extension-manager) | Package (com + plg_installer + plg_quickicon + plg_task) | Cybersalt Extension Manager: installs, updates, rolls back and health-checks every Cybersalt extension and MCP for Joomla add-on from one screen. Catalog from cs-Release-Manager (`api.packages`, else a bundled seed list + `api.updatexml` per product fetched with curl_multi, + `api.catalog` for add-ons). Store-only downloads with manual redirect handling, SHA-256 + manifest identity checks, dependency install, health check with one-click fixes, opt-in release emails via a Scheduler task, quick icon with an `ajaxurl` count, standard log viewer. Free. v0.1.0 unreleased 2026-10-20. | Joomla 5/6 native (JSON controller tasks + lock-out queue modal, `onInstallerBeforePackageDownload`/`BeforeUpdateSiteDownload`, TaskPluginTrait, `HttpFactory` with `follow_location=false`) |
| [cs-job-forms](https://github.com/cybersalt/cs-job-forms) (private) | Package (com + plg_fields) | Cybersalt Job Forms: phone-friendly fill-in job forms for site crews. Each form is a **category**, its fields are **core custom fields** (context `com_csjobforms.submission`, registered via `FieldsServiceInterface`), field groups are the sections, repeatable readings use the core Subform field. Submissions saved through `AdminModel` (so the core Fields plugin stores values), rendered to PDF with bundled dompdf, stored outside web access, emailed to whitelisted Send To choices. Ships `plg_fields_cssignature` (finger-signature custom field type). First client: West Coast Waterproofing (QC Spray Report). v0.1.2 prototype 2026-10-16. | Joomla 5/6 native (CategoryServiceInterface + FieldsServiceInterface, custom FieldsPlugin with `addfieldprefix` field class, admin model reused from the site side) |
| [cs-page-protector](https://github.com/cybersalt/cs-page-protector) | Package (com + plg_system) | Cybersalt Page Protector: puts a proof-of-work check (Joomla 6.1 core `powcaptcha` via the captcha framework) in front of chosen menu items **and** modules/positions to slow scrapers. Signed site-wide pass cookie, DNS-verified search-engine exemptions, IP shortening on by default, dashboard + event log, inline "Show content" check for modules (one captcha per page), page-cache exclusion. Free; released via cs-Release-Manager (package 31). v0.1.0 released 2026-10-07. | Joomla 5/6 native (SubscriberInterface, `onAfterRoute` in-place challenge, `onAfterModuleList`/`onRenderModule`, `onPageCacheSetCaching`/`IsExcluded`, 17 languages, update server via Release Manager) |
| [cs-newsletter-jackknife](https://github.com/cybersalt/cs-newsletter-jackknife) (private) | Package (com + plg_system) | Newsletter Jackknife for AcyMailing: archive-on-send (every campaign sent to a mapped list becomes a clean Joomla article, built from AcyMailing's as-sent copy, saved through com_content's ArticleModel; per-mapping title/alias/date templates and plain-text cleanup rules) plus a "Planned article" AcyMailing block that picks articles by a send-date custom field. Merged and replaced Newsletter Vault. Paid ($9.95/yr) via cs-Release-Manager package 63 with the RM client kit's Link your account screen. v1.0.0 released 2026-11-19. | Joomla 6 native (SubscriberInterface, `onAcymSendMail` + shutdown function, `onAfterRespond` fallback, Web Asset Manager, Release Manager update server) |
| [StageIt-5](https://github.com/cybersalt/StageIt-5) (private) | Package | Staging-site manager: clones a live site into a subfolder and pushes changes back | Joomla 5, security updates only, served by Release Manager on php-web-design.com |
| [StageIt-6](https://github.com/cybersalt/StageIt-6) (private) | Package | Staging-site manager: clones a live site into a subfolder and pushes changes back | Joomla 6, served by Release Manager on php-web-design.com |

### Components
| Repo | Type | Description | Status |
|------|------|-------------|--------|
| [cs-download-id-manager](https://github.com/cybersalt/cs-download-id-manager) | Package (com + plg_content) | Cybersalt Release Manager — membership-gated update access + authenticated downloads for pro extensions. Replaces traditional download IDs with installation-id + email-hash two-factor auth; ships as bundled package (component + content plugin); content plugin renders `{cs-download element="..."}` shortcodes as authenticated download buttons. Rebranded from "CS Update Access Manager" 2026-05-04. | Joomla 5/6 native (admin+site+API, custom fields, update server, content plugin, email notifications, domain blocking, end-to-end update flow proven in production) |
| [cs-filter-by-meta](https://github.com/cybersalt/cs-filter-by-meta) | Component | Content meta audit tool | Joomla 5 |
| [cs-talkback-to-joomla](https://github.com/cybersalt/cs-talkback-to-joomla) | Component | TalkBack to JComments migration tool | Joomla 5 native |
| [cs-template-integrity](https://github.com/cybersalt/cs-template-integrity) | Package (com + plg_webservices) | Template-override integrity monitor ��� pairs your site with Claude to review every flagged override and apply patches you confirm. **v2.0 (2026-04-29)** added server-side scan automation (extension calls Anthropic directly with a saved API key) and chat-with-Claude on the session detail view (tool-use loop runs apply_fix / dismiss_override / dismiss_all server-side). Both manual (paste-prompt) and automated workflows ship together. | Joomla 5/6 native (Web Services API, ApiController, JsonapiView, access.xml + ACL gate, Anthropic Messages API + tool use, GPL-2 — public, update server live) |
| [CS-Chronoforms-Convert-to-Convert-Forms](https://github.com/cybersalt/CS-Chronoforms-Convert-to-Convert-Forms) | Component | CF6 to Convert Forms migration tool | Joomla 3 (legacy MVC) |
| [migrateme4](https://github.com/cybersalt/migrateme4) (private) | Component | **PHP Web Design product, not Cybersalt-branded** — installs into a Joomla 3 site and builds a working Joomla 4 copy in `/mm4/`, then swaps it in on one click. Brain audit and security hardening, 2026-08 (v4.4.14.1–4.4.14.2), plus post-migration DB repairs ported from cs-quirky-db-fixes, `prefers-color-scheme` dark mode, post-install card, log + support screens, and full string extraction to language files. **Version scheme is unusual:** first three digits are the *destination Joomla version* (fixed at 4.4.14, the last Joomla 4 release), fourth digit is MM4's own release. | **Joomla 3 legacy MVC — and must stay that way.** It installs into J3 and also runs inside the migrated J4 site, so namespacing / PSR-4 / `services/provider.php` / `SubscriberInterface` are genuinely N/A rather than technical debt. |
| [cs-remove-sample-data](https://github.com/cybersalt/cs-remove-sample-data) | Component | Detects and removes items installed by Joomla's Blog and Multilingual sample-data plugins, including the `-{lang}`-suffixed variants the blog plugin creates on multilingual sites. Preview + per-item opt-out + per-column filters + activity log. **v1.0.0 (2026-05-28)** public release. Locale-aware alias reconstruction via `ApplicationHelper::stringURLSafe()` + same `.ini` file as the sample-data plugin; two-tier CSRF check (Joomla token + same-origin Referer/Origin fallback) for session-rotation resilience; inline JS/CSS in scan view to sidestep CDN caching of `/media/` assets. Passes security review with zero HIGH / zero MEDIUM. | Joomla 5/6 native (component, custom token endpoint, update server live) |
| [Grounded-Inventory](https://github.com/GroundedIrrigation/Grounded-Inventory) | Package (com_groundedinventory) | Inventory management for Grounded Irrigation — items, stock, locations, suppliers, movements, jobs, receiving, CSV import, activity logs, dashboard. Built against the Brain with an exhaustive Joomla-Brain audit pass (gotchas #27/#28 originated here). Client repo (GroundedIrrigation org). | Joomla 6 native (admin component, custom fields, list filters, SQL install/update schema) |

### Modules
| Repo | Type | Description | Status |
|------|------|-------------|--------|
| [cybersalt-related-articles](https://github.com/cybersalt/cybersalt-related-articles) | Module | Related articles display | Joomla 5 |
| [cs-world-clocks](https://github.com/cybersalt/cs-world-clocks) | Module | World clocks display | Joomla 5 native (Dispatcher pattern) |
| [cs-image-map-hotlinking](https://github.com/cybersalt/cs-image-map-hotlinking) | Module | Interactive image maps with visual hotspot editor | Joomla 5/6 native (Dispatcher, custom fields, inline data) |

## Update Server Compliance

When next working on any of these extensions, add full Joomla update server support (see `PACKAGE-BUILD-NOTES.md` and `JOOMLA5-CHECKLIST.md`):

| Repo | updates.xml | sha256 | updateservers | changelogurl | CHANGELOG.html |
|------|-------------|--------|---------------|--------------|----------------|
| cs-userback-admin | ✅ | ✅ | ✅ | ✅ | ✅ |
| cs-autogallery | ❌ | ❌ | ❌ | ❌ | ✅ |
| cs-joomla-router-tracer | ❌ | ❌ | �� | ✅ | ✅ |
| cs-browser-page-title | ❌ | ❌ | ❌ | ❌ | ✅ |
| StageIt-5 | N/A (Release Manager) | ✅ (Release Manager) | ✅ | ❌ | ✅ |
| StageIt-6 | N/A (Release Manager) | ✅ (Release Manager) | ✅ | ❌ | ✅ |
| cs-filter-by-meta | ❌ | ❌ | ❌ | ❌ | ✅ |
| cs-talkback-to-joomla | ❌ | ❌ | ❌ | ✅ | ✅ |
| cybersalt-related-articles | ❌ | ❌ | ❌ | ❌ | ❌ |
| cs-world-clocks | ❌ | ❌ | ❌ | ❌ | ✅ |
| cs-image-map-hotlinking | ❌ | ❌ | ❌ | ❌ | ✅ |
| cs-siteground-cache-for-joomla | ✅ | ✅ | ✅ | ✅ | ✅ |
| cs-registration-redirect | ✅ | ✅ | ✅ | ✅ | ✅ |
| cs-hikashop-login-redirect | ✅ | ✅ | ✅ | ✅ | ✅ |
| cs-menu-item-conditions | ❌ | ❌ | ❌ | ❌ | ��� |
| cs-edge-cache-marker | ✅ | ✅ | ✅ | ✅ | ✅ |
| cs-template-cache-clear | N/A (Release Manager) | ✅ (Release Manager) | ✅ | ✅ (RM `api.changelogxml`) | ✅ |
| cs-0-9-and-a-z-menu | N/A (Release Manager) | ✅ (Release Manager) | ✅ | ❌ (see note) | ✅ |

**Release Manager-served repos** (`<updateservers>` points at `com_csreleasemanager&task=api.updatexml` on cybersalt.com): there is no `updates.xml` to maintain, and the sha256 comes from the Release Manager version record. Release Manager has served `api.changelogxml` since 1.12.6 (2026-10-10), so manifests can point at it, including private repos, whose raw.githubusercontent URLs 404 for customer sites. **Known gap (2026-11-06):** its `api.updatexml` feed still emits no `<changelogurl>`, so the Update screen shows N/A. See `JOOMLA5-UPDATE-SERVER-GUIDE.md` → "The Changelog Button".

**A ✅ under `changelogurl` means the tag exists, not that it works.** Several still point at `CHANGELOG.html`, which gives an empty modal, or at a private repo's raw URL, which 404s.

---

## Adding This Submodule

```bash
git submodule add https://github.com/cybersalt/Joomla-Brain.git .joomla-brain
```

## Updating the Submodule

```bash
cd .joomla-brain
git pull origin main
cd ..
git add .joomla-brain
git commit -m "Update Joomla Brain submodule"
```

## Notes

- **Legacy plugin format** = single PHP file with `<filename plugin="name">name.php</filename>`
- **Joomla 5 native** = services/provider.php with DI container and SubscriberInterface
- Both formats work in Joomla 5 due to backward compatibility
- Joomla 6 will require the native format (legacy deprecated)

## External Resources

### MCP4Joomla
[nikosdion/joomla-mcp-php](https://github.com/nikosdion/joomla-mcp-php/) — MCP server (PHP) that lets AI tools manage Joomla sites via the Web Services API. 212 tools covering content, users, menus, extensions, custom fields, config, and more. Useful for AI-assisted site management, content creation, and testing. Requires Joomla 5.2+ with Web Services API enabled + Super User API token.

## Standards

### Log Viewer UI
All CyberSalt extensions with logging MUST use the standard log viewer implementation for consistent user experience. Reference implementation: [cs-joomla-router-tracer](https://github.com/cybersalt/cs-joomla-router-tracer)

Required features:
- Dark theme with CSS variables
- Button bar: Refresh, Dump Log (clipboard), Download, Clear
- Stats bar with entry counts, file size, warnings/errors
- Filterable log entries with expandable details
- JSON syntax highlighting
- Stack trace display
