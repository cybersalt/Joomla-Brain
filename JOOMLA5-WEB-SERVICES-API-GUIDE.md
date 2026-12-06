# Joomla 5 Web Services API — Building Extension Endpoints

Reference for shipping a JSON:API-compatible REST endpoint inside a Joomla 5+ component. Most lessons here came out of the cs-template-integrity build (April 2026); they apply to any component that wants its own `/v1/<component>/...` routes.

---

## Authentication: prefer `X-Joomla-Token` — `Authorization: Bearer` is host-dependent

This is the single most-broken-on-first-try part of Joomla's Web Services API. **Default to `X-Joomla-Token`. Bearer "works on my machine" but silently breaks on the most common Joomla hosting setup.**

```
✅ X-Joomla-Token: <token>            ← always works
   Accept: application/vnd.api+json

⚠️  Authorization: Bearer <token>     ← works on some hosts, 401 on others
```

### Why Bearer is unreliable

`plg_api-authentication_token` (`plugins/api-authentication/token/src/Extension/Token.php`) **does** read the `Authorization: Bearer` header — its source code checks it first. So why does Bearer often fail?

**Apache + PHP-FPM (the standard cPanel hosting stack) strips the `Authorization` header before PHP sees it.** Apache historically consumed `Authorization` for its own `mod_auth` flow and didn't pass it through unless you explicitly preserved it. The plugin's `$_SERVER['HTTP_AUTHORIZATION']` ends up empty → it falls through to `X-Joomla-Token` (which the client didn't send) → 401.

The plugin has two fallbacks that *try* to recover:

1. `REDIRECT_HTTP_AUTHORIZATION` — set by Apache when a rewrite happens. Only useful when the request goes through a RewriteRule.
2. `apache_request_headers()` — only available under `apache2handler` SAPI, not under PHP-FPM (the modern default).

So on PHP-FPM hosts: Apache strips Authorization, both fallbacks no-op, request 401s. Field-confirmed on `green.cybersalthosting.com` 2026-06-12 while bringing up `mcpfree.basicjoomla.com`.

### Fix #1 (host operator): preserve Authorization in .htaccess

Add to the `api/` directory's `.htaccess` (or the site root's, before the rewrite block that routes to `api/index.php`):

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
</IfModule>
```

This copies the inbound `Authorization` header into a request-scoped environment variable. Apache's CGI/FCGI handler then exposes it as `$_SERVER['REDIRECT_HTTP_AUTHORIZATION']` — which the plugin already checks as its second fallback. Bearer now works.

Idempotent — safe to apply on every install. cs-mcp-for-j's package postflight does exactly this (`Pkg_csmcpforjInstallerScript::ensureApiAuthorizationPreserved()`).

### Fix #2 (client author): just use X-Joomla-Token

Cheaper. The client always sets `X-Joomla-Token`; no host-side intervention needed. Joomla's plugin reads it directly via `$_SERVER['HTTP_X_JOOMLA_TOKEN']` which Apache + PHP-FPM never strip (custom `X-*` headers aren't special to anyone).

If you're writing an HTTP client (PHP, JS, curl, Postman collection) that calls a Joomla API, **default to `X-Joomla-Token`. Use `Authorization: Bearer` only if the spec you're implementing requires it (e.g. MCP clients that expect Bearer authentication on their HTTP transports).**

The token comes from **System → Users → My Profile → Joomla API Token** — click the eye icon to reveal it. Generated on first visit; can be regenerated.

---

## Routes don't exist until a `plg_webservices_*` plugin registers them

A component with `api/src/Controller/*Controller.php` + `api/src/View/*/JsonapiView.php` + `api/src/Model/*Model.php` is **not enough**. Hitting `/api/index.php/v1/<component>/<view>` returns `404 Resource not found` — silently. The component is loaded, the controller exists, and Joomla still can't reach it.

**You also need a Web Services plugin** whose only job is to subscribe to `onBeforeApiRoute` and call `$router->createCRUDRoutes()` for every URL the component handles.

```php
// plg_webservices_yourcomponent/src/Extension/Yourcomponent.php
<?php
declare(strict_types=1);

namespace YourVendor\Plugin\WebServices\Yourcomponent\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Event\Application\BeforeApiRouteEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;
use Joomla\Router\Route;

final class Yourcomponent extends CMSPlugin implements SubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return ['onBeforeApiRoute' => 'onBeforeApiRoute'];
    }

    public function onBeforeApiRoute(BeforeApiRouteEvent $event): void
    {
        $router   = $event->getRouter();
        $defaults = ['component' => 'com_yourcomponent'];

        // Standard CRUD routes: GET list, GET item, POST, PATCH, DELETE
        $router->createCRUDRoutes('v1/yourcomponent/things', 'things', $defaults);

        // Custom non-CRUD routes (action methods on the controller)
        $router->addRoutes([
            new Route(
                ['POST'],
                'v1/yourcomponent/things/:id/do-thing',
                'things.doThing',
                ['id' => '(\d+)'],
                $defaults
            ),
        ]);
    }
}
```

Every Joomla core component that has API routes (`com_content`, `com_banners`, `com_templates`, …) ships with a corresponding `plg_webservices_*`. Yours has to ship one too.

### Plugin must be enabled after install

**Joomla installs third-party plugins disabled by default.** Until an admin opens **System → Plugins** and toggles `Web Services - <yourcomponent>` to enabled, the routes 404 silently. The package script can auto-enable it:

```php
// pkg_yourcomponent/script.php
public function postflight(string $type, InstallerAdapter $adapter): bool
{
    if ($type === 'install' || $type === 'update') {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $db->setQuery(
            $db->getQuery(true)
                ->update('#__extensions')
                ->set('enabled = 1')
                ->where('type = ' . $db->quote('plugin'))
                ->where('folder = ' . $db->quote('webservices'))
                ->where('element = ' . $db->quote('yourcomponent'))
        )->execute();
    }
    return true;
}
```

---

## POST endpoints don't get `:id` from `$this->input`

Joomla's API dispatcher populates `$this->input` from URL captures **for GET routes**. For POST/PATCH/DELETE, the `:id` capture is passed as a method argument instead — and even that doesn't always work. In practice, accept `:id` from three sources and pick the first that's non-zero:

```php
public function doThing($id = null): void
{
    $id = $this->resolveIdFromRequest($id, '#/things/(\d+)/#');
    if ($id <= 0) {
        $this->sendJsonApiError(400, 'INVALID_ID', 'Numeric id required.');
        return;
    }
    // ...
}

private function resolveIdFromRequest($argId, string $regex): int
{
    if ($argId !== null && (int) $argId > 0) {
        return (int) $argId;
    }
    if (($fromInput = $this->input->getInt('id', 0)) > 0) {
        return $fromInput;
    }
    $path = (string) $this->input->server->get('REQUEST_URI', '', 'string');
    if ($path !== '' && preg_match($regex, $path, $m)) {
        return (int) $m[1];
    }
    return 0;
}
```

If you don't include the regex fallback, your POST endpoints will reject every request with a `:id` URL capture even when the id is clearly in the URL. Forget this and lose an afternoon.

---

## Permission gate: check at the top of every controller method

A valid Joomla API token authenticates the *user*; it does not authorise them for any specific component. Without an explicit ACL check, **any token that can hit Joomla's API can read/write your endpoints** — production sites typically have multiple staff API tokens floating around, plus any extension that ever asked the user to generate one. v0.8 of cs-template-integrity shipped with no permission gate; the v0.9 security review classified that as an authenticated arbitrary-write-under-webroot primitive.

**Ship `admin/access.xml` with your component**, declare two custom actions, and gate every endpoint:

```xml
<!-- admin/access.xml -->
<?xml version="1.0" encoding="utf-8"?>
<access component="com_yourcomponent">
    <section name="component">
        <action name="core.admin"   title="JACTION_ADMIN"   description="JACTION_ADMIN_COMPONENT_DESC" />
        <action name="core.manage"  title="JACTION_MANAGE"  description="JACTION_MANAGE_COMPONENT_DESC" />
        <action name="core.options" title="JACTION_OPTIONS" description="JACTION_OPTIONS_COMPONENT_DESC" />

        <action name="yourcomponent.view"
                title="COM_YOURCOMPONENT_ACTION_VIEW_TITLE"
                description="COM_YOURCOMPONENT_ACTION_VIEW_DESC" />
        <action name="yourcomponent.write"
                title="COM_YOURCOMPONENT_ACTION_WRITE_TITLE"
                description="COM_YOURCOMPONENT_ACTION_WRITE_DESC" />
    </section>
</access>
```

Reference it in the manifest:

```xml
<files folder="admin">
    <filename>access.xml</filename>   <!-- THIS LINE -->
    <folder>language</folder>
    <folder>services</folder>
    <folder>sql</folder>
    <folder>src</folder>
    <folder>tmpl</folder>
</files>
```

A reusable `PermissionHelper` keeps the check at one line per method:

```php
final class PermissionHelper
{
    public const COMPONENT    = 'com_yourcomponent';
    public const ACTION_VIEW  = 'yourcomponent.view';
    public const ACTION_WRITE = 'yourcomponent.write';

    public static function requireView(): User
    {
        return self::requireAny([self::ACTION_VIEW, 'core.manage', 'core.admin']);
    }

    public static function requireWrite(): User
    {
        return self::requireAny([self::ACTION_WRITE, 'core.manage', 'core.admin']);
    }

    private static function requireAny(array $actions): User
    {
        $user = Factory::getApplication()->getIdentity();
        if ($user === null || $user->guest) {
            throw new \RuntimeException('AUTH_REQUIRED', 401);
        }
        foreach ($actions as $action) {
            if ($user->authorise($action, self::COMPONENT)) {
                return $user;
            }
        }
        throw new \RuntimeException('FORBIDDEN', 403);
    }
}
```

Then in every API controller method:

```php
public function displayList()
{
    if (!$this->authoriseOrFail([PermissionHelper::class, 'requireView'])) {
        return null;
    }
    return parent::displayList();
}

public function add(): void
{
    if (!$this->authoriseOrFail([PermissionHelper::class, 'requireWrite'])) {
        return;
    }
    // ...
}
```

Override `displayList()`, `displayItem()`, `add()`, `edit()`, **and any custom action methods** — `parent::displayList()` from `ApiController` does NOT itself check anything beyond the user being authenticated.

Super Users always pass. Regular admins must have the action explicitly granted in **System → Permissions → <YourComponent>**.

---

## Joomla 5.4.11 / 6.2.1: "Access Web Services" (`core.api`) on every component

From Joomla **5.4.11** and **6.2.1**, `ApiDispatcher::checkAccess()` refuses every API request unless the user has `core.api` ("Access Web Services") on the component the route belongs to, or the route is marked public. Joomla's update granted it to existing admin-level groups. A group you had only allowed API Access (`core.login.api`) was not granted it, so its tokens started getting a bare `403`. Found in cs-mcp-for-j #63; Proclaim did the same in 10.7.9.

What to do in a component with API routes:

- **Declare it in `access.xml`**, with a title key of your own (older Joomla versions have no core language string for it):
  ```xml
  <action name="core.api" title="COM_YOURCOMPONENT_ACTION_API_TITLE" description="COM_YOURCOMPONENT_ACTION_API_DESC" />
  ```
  This puts it on your Options → Permissions, so a site can allow it for your component alone instead of in Global Configuration (which opens every component's API). It also matters for saving: Joomla's rules field saves only the actions `access.xml` declares, so without the line, one Options save drops the value Joomla's update set.
- **On install/update, grant it to the groups you already let in** (for example the groups allowed your own "use" action), and never change a value someone set by hand.
- **Explain the 403.** Joomla's answer names nothing. A system plugin's `onAfterInitialiseDocument` runs in the API app after the token sign-in (end of `ApiApplication::route()`) and before `ApiDispatcher::checkAccess()`, so it can answer with a message naming the permission and where to allow it. Version check: `>= 6.2.1`, or `5.4.11` up to 5.x.
  - **No system plugin? Use your webservices plugin.** `ApiApplication::route()` imports the `webservices` group before routing, and `dispatch()` fires `onAfterInitialiseDocument` afterwards, so a webservices plugin that also subscribes to that event gets it. Check `$app->getInput()->getCmd('option')` is your component, then answer a JSON:API error (`{"errors":[{"code":403,"title":"…"}]}`) and `$app->close()`. Done this way in cs-override-checker, cs-release-manager and cs-job-forms (2026-12-03), tested on Joomla 6.2.2.
- **Testing the API on `php -S`:** set `$live_site` in `configuration.php` (e.g. `http://127.0.0.1:8223`), or every API route, core ones too, answers `404 Resource not found`: the built-in server is "cli-server", so `Uri::base()` otherwise takes its path from the request. A Joomla API token is `base64("sha256:{userId}:" . hash_hmac('sha256', base64_decode(seed), $secret))`: the site secret is the HMAC **key**.
- **The token checklist, in the order that fails:** `401` = the user's group isn't in "User - Joomla API Token" plugin's allowed groups, or lacks API Access (`core.login.api`) in Global Configuration; `403` = no Access Web Services on the component.

⭐ **The check runs on the route's component only.** Code that serves its own API route and reads or writes another component in-process (an MCP server's tools, an integration plugin) passes Joomla's check for *its* component, not the other one. That other component's `core.api` and the rules in its API controllers (field lists, "published needs Edit State", action-log entries) don't run. Such code has to check the other component's ACL itself, and it should reuse that component's models and rules rather than call its REST API over HTTP (a second token, a loopback request hosts often block, twice the work).

---

## Filenames that match Joomla's expectations

| Thing | Where | Filename pattern |
|---|---|---|
| Component manifest | `packages/com_X/` | `X.xml` (component element) |
| Plugin manifest | `packages/plg_group_X/` | `X.xml` (plugin element, NOT `plg_group_X.xml`) |
| Plugin extension class | `packages/plg_group_X/src/Extension/` | `X.php` (Pascal-case-ish, e.g. `Yourcomponent.php`) |
| Component extension class | `packages/com_X/admin/src/Extension/` | `XComponent.php` |
| Web Services routes plugin | `plg_webservices_X` | name in `<folder plugin="X">services</folder>` matches plugin element |
| Service providers | `services/provider.php` | always `provider.php` |

The `<folder plugin="X">` attribute in a plugin manifest sets the plugin element used by Joomla to find the manifest, the language file, and the extension class. If it doesn't match the actual filenames you'll get `Class not found` errors at install or first request.

---

## JsonapiView + ApiController + Model wiring

The minimum viable component-side files for a single `things` resource:

```
api/
├── src/
│   ├── Controller/ThingsController.php   # extends ApiController
│   ├── Model/ThingsModel.php             # extends ListModel for list, ItemModel for item
│   └── View/Things/JsonapiView.php       # extends BaseApiView
└── language/en-GB/com_yourcomponent.ini
```

```php
// api/src/Controller/ThingsController.php
final class ThingsController extends ApiController
{
    protected $contentType  = 'things';     // used by JsonapiView for "type"
    protected $default_view = 'things';
}

// api/src/View/Things/JsonapiView.php
final class JsonapiView extends BaseApiView
{
    protected $fieldsToRenderList = ['id', 'name', /* ... */];
    protected $fieldsToRenderItem = ['id', 'name', /* ... */];
}

// api/src/Model/ThingsModel.php  (list)
final class ThingsModel extends ListModel
{
    public function __construct($config = [])
    {
        $config['filter_fields'] ??= ['id', 'name'];
        parent::__construct($config);
    }
    protected function getListQuery() { /* ... */ }
}
```

For custom non-CRUD action methods on the controller (e.g. `applyFix($id)`), you don't need a corresponding view — just send your own JSON:API response from the controller:

```php
private function sendJsonApi(array $payload, int $status = 200): void
{
    $app = Factory::getApplication();
    $app->setHeader('status', (string) $status, true);
    $app->setHeader('Content-Type', 'application/vnd.api+json; charset=utf-8', true);
    $app->sendHeaders();
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    $app->close();
}
```

---

## Joomla API token mint format (don't hand-roll, but if you must)

If you need to mint a Joomla API token programmatically — for an installer postflight, a CLI test harness, a one-shot PHP script to bring up a brand-new site — copy this format EXACTLY. Burned ~15 minutes on a sloppy version 2026-06-12 because I trusted my memory instead of reading `plugins/api-authentication/token/src/Extension/Token.php`.

The token system has two pieces: what's **stored on the user**, and what's **shown to the user** to paste into their client.

### Stored: 3 rows in `#__user_profiles`

| profile_key            | profile_value                       | notes                                |
|------------------------|-------------------------------------|--------------------------------------|
| `joomlatoken.token`    | `base64_encode(random_bytes(32))`   | RAW string. **No JSON wrapping.**    |
| `joomlatoken.enabled`  | `1`                                 | string `'1'`, the plugin's `== 1` accepts this. |
| `joomlatoken.algorithm`| `sha256`                            | `sha256` or `sha512`. Default `sha256`. |

```sql
DELETE FROM jos_user_profiles WHERE user_id=42 AND profile_key LIKE 'joomlatoken.%';
INSERT INTO jos_user_profiles (user_id, profile_key, profile_value, ordering) VALUES
  (42, 'joomlatoken.token',     'base64-of-32-random-bytes-here', 1),
  (42, 'joomlatoken.enabled',   '1',                              2),
  (42, 'joomlatoken.algorithm', 'sha256',                         3);
```

**Common mistake:** JSON-encoding the seed before INSERT. If you write `"yVHK..."` (with quotes) into `profile_value`, the plugin reads it back literally, base64-decodes the string-WITH-quotes, gets garbage bytes, and the HMAC compare fails. The stored value must be the raw base64 string, no quotes.

### Shown: the display token

```
display_token = base64("$algorithm:$user_id:$hmac_hex")
hmac_hex      = hash_hmac($algorithm, base64_decode($stored_seed), $site_secret)
```

Two non-obvious bits:

1. **HMAC over the raw bytes, not the base64 string.** `base64_decode($stored_seed)` first, then HMAC. The plugin does exactly this on the verify side (`Token.php` line ~190: `$referenceTokenData = base64_decode($referenceTokenData);`).
2. **`$site_secret` is `Factory::getApplication()->get('secret')` at runtime**, which Joomla loads from `configuration.php`'s `$secret`. If you're computing the display token outside the Joomla bootstrap, read `$cfg->secret` directly from `configuration.php`.

Reference implementation: `cs-mcp-for-j/packages/plg_system_csmcpforj/src/Helper/JoomlatokenHelper.php`. Mirrors the plugin's format exactly. Use it instead of hand-rolling whenever Joomla is bootstrapped:

```php
use Cybersalt\Plugin\System\Csmcpforj\Helper\JoomlatokenHelper;

$helper = new JoomlatokenHelper($db);
$result = $helper->reset($userId);
echo $result['display_token'];  // paste this into the client
```

### Quick verify

After you mint, check `joomlatoken.token` looks like a 44-char base64 string with no leading/trailing quotes, hit a stock Joomla API endpoint (`GET /api/index.php/v1/users/me`) with both `X-Joomla-Token` and `Authorization: Bearer` to see whether the token is wrong vs. whether the host strips Authorization. If X-Joomla-Token 200s and Bearer 401s, the host is stripping Authorization (see preceding section).

---

## Reference: cs-template-integrity

Working implementation of all the patterns above:
- Component: [cs-template-integrity/packages/com_cstemplateintegrity/api/](https://github.com/cybersalt/cs-template-integrity)
- Web Services plugin: [cs-template-integrity/packages/plg_webservices_cstemplateintegrity/](https://github.com/cybersalt/cs-template-integrity)
- access.xml + PermissionHelper: same repo's `admin/access.xml` and `admin/src/Helper/PermissionHelper.php`

Akeeba's [joomla-mcp-php](https://github.com/nikosdion/joomla-mcp-php) ships HTTP-client collections (`http/*.http` files) for every core API route — the cleanest route-listing reference outside the Joomla source tree.
