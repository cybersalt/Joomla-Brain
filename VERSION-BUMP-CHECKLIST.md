# Version Bump Checklist

Follow this checklist every time you bump the version of a Cybersalt extension.

> [!TIP]
> **For MINOR or MAJOR bumps, also run through `JOOMLA-EXTENSION-WISHLIST.md`** to confirm the cross-cutting expectations (lock-out modals, API-billing transparency, dark-mode testing, CI, etc.) are still in place. PATCH releases can usually skip the wishlist pass unless they touched UI or third-party API integration.

> [!IMPORTANT]
> **Changelogs are part of every release, for every extension.** Tim, 2026-11-06: *"this should not have happened. Change logs, always, everything needed for change logs needs to be in each release, for all extensions."* That followed StageIt's November security releases going out with no entry behind Joomla's Changelog button. A release isn't done until all of these are true: `CHANGELOG.md` and `CHANGELOG.html` have it, Joomla's changelog XML has an entry for the exact version (`curl` it), `<changelogurl>` is in the manifest and the update entry, and any changelog article on the selling site has it. Fix anything missing as part of the release; don't report it as open.

## Steps (in order)

- [ ] **Run a security review of every file changed since the previous tagged version.** Use the `/security-review` workflow against the diff (or against the working tree if changes haven't been committed yet). This is a hard prerequisite — never bump the version on code that hasn't been security-reviewed since the last bump. The review depth scales with bump size — see "Review depth by bump type" below.
- [ ] **Fix every finding before proceeding: HIGH, MEDIUM, LOW, and the "below the bar" notes too.** Don't defer them and don't ask whether to leave them. Tim, 2026-11-08: *"we should always fix low severity notes. We should fix all notes of security. We shouldn't just come back and ask me if I want to leave those."*
- [ ] **Bump version number** in every manifest XML (component, plugin, module, package — whatever the extension ships)
- [ ] **Update CHANGELOG.md** — add new version section at top with emoji headers (🚀 🔧 📦 🐛 🔒 📝 etc.)
- [ ] **Update CHANGELOG.html** — matching article-ready HTML (no `<html>`, `<head>`, `<body>`, or `<style>` tags)
- [ ] **Add this version to Joomla's changelog.** Add it to `changelog.xml`, or fill in the version's release notes if Release Manager serves the extension (empty notes = no entry = an empty Changelog modal). The version string must match the manifest exactly. After publishing, click Changelog on System → Update → Extensions. Security releases too. See `JOOMLA5-UPDATE-SERVER-GUIDE.md` → "The Changelog Button".
- [ ] **Refresh README.md.** Don't just ask "did features change" — also look for *drift*. Two specific failure modes that have bitten Cybersalt extensions:
    - **Stale version numbers in section headings.** A heading like `## What ships in v2.0` written when 2.0 was current never auto-updates. Run `grep -nE '\bv?[0-9]+\.[0-9]+(\.[0-9]+)?\b' README.md` to enumerate every version mention; check each line is either still correct or genuinely historical (e.g. *"v0.9.0 closed the live RCE primitive"* is fine forever, but *"What ships in v2.0"* goes stale the moment 2.1 ships). Prefer version-agnostic wording (*"What's in the box"*, *"Components"*) so the doc doesn't decay every release.
    - **Brand names that drifted.** If the user-facing brand changed in any prior release (e.g. `CS Template Integrity` → `Cybersalt Template Integrity` in cs-template-integrity v2.2), install instructions and screenshot captions in the README often still reference the old name. `grep -n '<old-brand>' README.md` to catch them.
    Also: if features changed, refresh the feature list. If install flow changed, refresh the install steps. If a major release reorganized the dashboard, refresh any UI walkthrough.
- [ ] **Ship the changelog inside the package.** Every release zip carries **both** `CHANGELOG.md` and `CHANGELOG.html` at its root, complete and in sync. Make the build script copy them in and **throw if either is missing**, so nothing can ship without one. (Tim, 2026-10-10: *"There has to be change logs in the packages."* Found missing from every MCP for Joomla package, release manager and add-on that night.)
- [ ] **Ship the integrity list.** Every extension zip in the package carries a fresh `integrity.json` from `New-IntegrityList.ps1` (see `INTEGRITY-CHECK.md`). If the extension doesn't have the check yet, add it in this release: it's the standard for every extension since 2026-10-28.
- [ ] **Rebuild zip** with 7-Zip. The build script produces a timestamped working filename (`{ext_name}_v{version}_{YYYYMMDD}_{HHMM}.zip`) — that's the iteration artifact.
- [ ] **Copy the timestamped zip to a clean version-only name** (`{ext_name}_v{version}.zip`) before uploading. The clean name is what goes on the GitHub release; the timestamped name stays local. Compute the SHA256 of the clean-named copy for `updates.xml`.
- [ ] **Commit and push** to GitHub (manifests + CHANGELOGs + any code changes from the security review). If the repo has CI, run `php tests/check.php` and the repo tests locally first.
- [ ] **Wait for green CI on the release commit before the store upload.** `gh run list --limit 3` until every run on that commit says success. Red = stop: fix it before the GitHub release, the Release Manager upload and JED. (Tim, 2026-12-16: yes to "wait for green GitHub checks before uploading a release to the store". MCP for J 2.17.1 went to the store a minute before its CI went red on a language-check false positive. The language step runs before the repo tests, so a red language check also hides whether the real tests pass.)
- [ ] **Create GitHub release** with ONLY the clean-named zip attached (`{ext_name}_v{version}.zip`), tag `v{version}`. Do NOT upload the timestamped working copy — users should see one canonical zip per release, not two near-identical ones.
- [ ] **Upload the zip to Cybersalt Release Manager — BEFORE creating the version record.** This is the step that actually ships the update to existing installs, and it is a manual one. Details in "Release Manager upload" below.
- [ ] **Update updates.xml** with the new version, the new SHA256 of the released zip, and the GitHub release asset URL — only after the release exists, so the URL resolves
- [ ] **Commit and push updates.xml** as a separate commit
- [ ] **Test install/upgrade** on a live site
- [ ] **Update the JED listing, every release** (Tim, 2026-10-20: *"whenever we release a new version, we should update the JED listing. Not only the version, but if we do new features or different things we should also consider editing the listing"*). If the extension is listed on the JED (live **or pending**):
  - set **Version** to the new release, and replace the **Extension file** with the released zip (Edit form: Delete the old file, add the new one, then Save; the logo and images stay as they are);
  - update the description's `Current release:` line;
  - **review the whole description** against the changelog. New features, renamed screens, changed requirements or a changed add-on count mean the text should change. If it does, rewrite those parts (a description rewrite goes to Tim as a draft first, but version, zip and current-release changes don't need one). If the UI changed, rebuild the feature slides (`JED-SUBMISSION-CHECKLIST.md` step 4c);
  - **check the listing's Video** (the slide right after the Logo). If there's no video, or the video shows an old UI, add it to the extension's open items as "needs a new video". Tim wants crisp, clean videos there (2026-10-28), so don't fill the slot with an outdated one;
  - re-test the listing's Download URL (`curl -sIL`).

  Listings and edit URLs: vault `09.accounts/joomla-extensions-directory.md`. The edit-form script is `jed-packages/` in the vault (the `edit17890.py` pattern). The scripts for the Logo, Images and Video are `tools/jed-swap-logo.py`, `jed-swap-images.py` and `jed-set-video.py`.

## Release Manager upload

> [!WARNING]
> This step was **missing from this checklist until 2026-09-06**. Following the checklist exactly as written still shipped a **live broken update** on 2026-08-31. Don't skip it because GitHub already has the zip — GitHub is not what the sites are polling.

### Check which update server the manifest actually names

The manifest's `<updateservers>` block for these extensions points at **cs-release-manager on cybersalt.com**, *not* GitHub. An `updates.xml` sitting in the repo may be **vestigial — nothing polls it**.

- [ ] **Read the manifest's `<updateservers>` URL before editing either file.** Whichever server it names is the one that matters; updating the other one is busywork that looks like progress.

### Upload the zip BEFORE creating the version record

- [ ] **Upload the clean-named zip** (`{ext_name}_v{version}.zip`) to `/home/csaltcom/public_html/media/com_csreleasemanager/downloads/<element>/`
- [ ] **Only then** create or publish the Release Manager version record

Order matters and the failure mode is invisible. Creating the version record first makes Release Manager **advertise a version whose download 404s** — a live broken update for every site polling for it. The record looks perfectly healthy in the Release Manager UI the whole time, so there is no symptom on our side at all.

### Verify by actually downloading through the real update URL

- [ ] **Download the file through the public update/download URL** and **compare its SHA256 against the built zip**

**Do not trust that an upload returned HTTP 200.** That is not evidence the bytes landed (see the tooling gotchas below). Fetching the file back through the same URL a customer's site will use is the only confirmation that works.

### Tooling gotchas

- ⛔ **cPanel's `Fileman/upload_files` returns HTTP 200 while uploading nothing** when driven from .NET's `MultipartFormDataContent`. No error, no partial file — just a success response and an empty destination. **Use `curl.exe -F` instead**, which works first try.
- **Git Bash mangles Unix paths in cPanel API calls.** MSYS path conversion turns `/home/...` into `C:/Program Files/Git/home/...`. Use **PowerShell**, or set **`MSYS_NO_PATHCONV=1`**.

## Review depth by bump type

The `/security-review` skill defaults to a 0.7 confidence threshold — actionable findings only. That's the right setting for routine bumps. For major releases the threshold drops because the cost of missing something on a public-facing X.0 release exceeds the cost of looking at theoretical/defense-in-depth findings.

| Bump | Threshold | Static analysis | Scope |
|---|---|---|---|
| **Patch** (X.Y.Z → X.Y.Z+1) | 0.7 (default) | Optional | Files changed since previous tag |
| **Minor** (X.Y → X.Y+1) | 0.7 (default) | Optional | Files changed since previous tag |
| **Major** (X → X+1) | **0.5** | **Required: PHPStan with `phpstan/phpstan-strict-rules` + a security-focused ruleset** | **Whole component** (don't trust prior reviews — codebase has accumulated change since previous major) |

A 0.5 threshold surfaces "could in theory be exploited if A and B and C all line up" findings that the 0.7 threshold filters out. Most will be defense-in-depth recommendations; some will be real attack surfaces you didn't notice. Either way you want to see them at a major release.

PHPStan catches a class of issue the AI review can miss: taint tracking, missing parameter types, incomplete return-type contracts, missed null checks at security-critical boundaries. For Joomla 5/6 components, run with `level: 6` minimum and add `--memory-limit 512M`. Look at *every* error before tagging — many will be benign type hints, but the ones that aren't tend to be the ones a reviewer's eyes glaze past.

## Security review scope

A version-bump security review must cover **every file changed since the previous tagged version** (or, for major bumps, the whole component). Run `git diff v{previous}..HEAD --stat` to enumerate the change set, then audit each file against the standard categories:

- **Input validation** — SQL injection, command injection, path traversal, template injection, XSS in admin views
- **Auth & ACL** — every controller method has a permission check; views call `requireView()` or equivalent at the top of `display()`; CSRF tokens on every state-changing form
- **Crypto & secrets** — no hardcoded keys; key fingerprints don't leak the key; secrets aren't logged
- **Injection & code execution** — no unsanitized eval, no unserialize on untrusted data, no shell exec with user-controllable args
- **Data exposure** — no PII in logs; sensitive admin actions audit-logged; backups don't expose unintended files

If the extension has Web Services API endpoints, also re-walk the API controllers — every route that writes to disk or the DB must check both the Joomla API token AND the component's own granular ACL action (e.g. `cstemplateintegrity.editapply`).

If the extension calls any external HTTP API (Anthropic, OpenAI, etc.), verify timeouts, retry-with-backoff behavior, and that error messages from the upstream don't leak the API key back to the user-facing log.

## Notes

- Always rebuild the zip after ANY code change — the zip IS the deployment mechanism
- Never use PowerShell's `Compress-Archive` — always use 7-Zip
- CHANGELOG.html must contain the COMPLETE changelog, not just the latest version
- Keep both CHANGELOG.md and CHANGELOG.html in sync
- Use semantic versioning (MAJOR.MINOR.PATCH)
- Don't commit the updated `updates.xml` until the GitHub release exists — pointing the update server at a 404 URL will break in-place upgrades for everyone running the previous version.
- Same principle on the release server: the zip goes to Release Manager's `downloads/<element>/` folder **before** the version record is created or published. A version record without its file is a live broken update, and nothing in the UI shows it.
- A successful-looking upload is not a successful upload. Verify by downloading through the real update URL and comparing SHA256.
