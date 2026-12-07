# Accessibility (WCAG) for Joomla Templates and Extensions

What a Cybersalt template or extension needs so its front end (and our admin screens) work for keyboard, screen reader, low-vision and touch users. Written from real fixes on our ET/VMT templates and client sites, not from the spec alone.

---

## The standard

- **Our own products (templates, extensions): WCAG 2.2 AA.** Decided 2026-12-07. Fixes ride the next scheduled release with a changelog entry; we don't cut a release just for accessibility.
- **Client sites: WCAG 2.1 AA** unless the client agrees otherwise. 2.2 is an add-on there.
- Never say something "is compliant" or "passes WCAG". Say what was checked, with which tools, on which pages. Automated tools find roughly 30–40% of issues.
- No overlay widgets. Fix the markup and CSS.

## References

- [W3C WCAG 2.2 Quick Reference](https://www.w3.org/WAI/WCAG22/quickref/) is the standard itself. Quote this one.
- [WCAG 2.2 Map Explorer](https://chriskeene.me/wcag-map) (Chris Keene, adapted from the Intopia WCAG 2.2 Map): plain-English summary, a short manual check, the common misreading, and design/dev/content ownership for every criterion, with live pass/fail examples. The best place to learn *how to check* a criterion by hand. It's CC BY-SA 4.0, so link to it; don't paste its text here.
- [WAVE](https://wave.webaim.org/) (WebAIM): the free checker we hand to clients. Target: 0 errors, 0 contrast errors.

---

## Templates (`index.php` and the template's CSS/JS)

### Document basics
- `lang` goes on `<html>` itself: `<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">`. On `<body>` or a wrapper it doesn't count (3.1.1).
- Viewport meta: `width=device-width, initial-scale=1`. Never `maximum-scale=1` or `user-scalable=no`; that blocks pinch zoom (1.4.4).
- Page titles come from Joomla (menu item → Page Display → Browser Page Title; Global Configuration → Site Name in Page Titles). Don't hard-code a `<title>` in the template (2.4.2).

### Landmarks and skip link
- One `<main id="main-content">` around the component output; `<header>`, `<nav>`, `<footer>` for the rest (1.3.1, 2.4.1).
- First focusable element after `<body>`: a skip link to `#main-content`. It must **move focus**, not just scroll. Give the target `tabindex="-1"` if it isn't focusable.

### Focus
- Never `outline: none` without a replacement. A global ring that works on light and dark sections:
  ```css
  :focus-visible { outline: 2px solid #fff; box-shadow: 0 0 0 4px #1a1a1a; }
  ```
- Sticky header: `html { scroll-padding-top: <header height>; }` so a focused item never scrolls underneath it (2.4.11, new in 2.2).
- No positive `tabindex` values (1, 2, 3…); they scramble the order (2.4.3).

### Menus and toggles
- The mobile-menu / off-canvas toggle is a real `<button>` with an accessible name, `aria-expanded` that updates, and `aria-controls` (4.1.2).
- Off-canvas and modals: focus moves in, Escape closes, focus returns to the button that opened it.
- Drop-downs that open on hover or focus: Escape closes them without moving the pointer, the pointer can move onto the panel without it vanishing, and they stay open until dismissed (1.4.13).
- A visible label and its accessible name must match: `aria-label` *replaces* the visible text, so start it with the visible words (2.5.3).

### Slideshows and anything that moves
- Moves for more than 5 seconds → a visible, keyboard-reachable Pause button (2.2.2). Honour `prefers-reduced-motion`.
- Dots and arrows are real `<button>`s named "Show slide 2" etc. `role="button"` on an `<li>` fails axe's `list` rule; put the button inside the `<li>`.
- Dots at least 24×24 px clickable area, or spaced so a 24 px circle on each doesn't touch the next (2.5.8, new in 2.2). Swipe-only or drag-only controls need a tap/click alternative (2.5.1, 2.5.7).
- Autoplaying sound over 3 seconds needs an on-page pause or mute (1.4.2).

### Colour and contrast
- Text 4.5:1; large text (24 px, or 18.66 px bold) 3:1 (1.4.3). Borders, icons, dots, focus rings and field outlines 3:1 against what's next to them (1.4.11). Check every state: can you tell which dot is active?
- Links inside text need an underline (or another non-colour cue), not colour alone (1.4.1).
- Text over photos or video: put a real dark `background-color` on the section as well. Visitors see it if the image fails, and checkers like WAVE measure against it. Never hide text from a checker to make it pass.
- `text-shadow` counts towards the background in axe; a glow can drop a button below 4.5:1.

### Layout
- Reflows to one column at 320 px with no sideways scrolling (1.4.10).
- No fixed heights plus `overflow: hidden` on text boxes; they clip at 200% zoom (1.4.4) and with increased text spacing (1.4.12).
- Don't lock orientation (1.3.4).

### Template overrides of core layouts
- Heading levels: module chrome, category lists and blog layouts must not skip levels. If the look must stay, `aria-level` on the heading fixes the outline without restyling.
- Images: meaningful pictures get real alt text; decorative ones `alt=""`. Logo alt = site name.
- A `<select>` that submits or navigates as soon as it changes (list limits, filters, language switchers) fails 3.2.2 unless the page says so first. Add a Go button or a visible note.

---

## Extensions (modules, plugins, components)

### Front-end output
- Use real elements: `<button>` for actions, `<a href>` for navigation. A `div` with a click handler needs a role, `tabindex="0"`, and Enter/Space handling; just use a button (2.1.1, 4.1.2).
- Icon-only controls get a name (`aria-label` or visually hidden text); the `<svg>` itself gets `aria-hidden="true"`.
- AJAX results ("Added to cart", "3 results", "Saved") go in a live region (`role="status"` or `aria-live="polite"`) that exists in the page before the message is written. Don't move focus for small updates (4.1.3).
- The Styling tab's **default** colours must pass contrast. A customer's own choice is theirs, but the defaults are ours.

### Forms
- Every field has a visible `<label>`; placeholder text is not a label (3.3.2). Format hints are linked with `aria-describedby` and shown *before* the visitor types.
- Radio and checkbox groups: `<fieldset>` + `<legend>` (1.3.1).
- Fields about the visitor get the right `autocomplete` token: `name`, `given-name`, `family-name`, `email`, `tel`, `street-address`, `postal-code`, `organization`… (1.3.5). Honeypot fields get none.
- Errors in text, naming the field and the fix, linked to the field, with focus moved to the first error (3.3.1, 3.3.3).
- Payment, legal or data-changing submissions: a review step, a confirm, or an undo (3.3.4).
- Long forms: a Joomla session that expires mid-form throws away the visitor's typing with an "invalid token" error (2.2.1). Use `HTMLHelper::_('behavior.keepalive')` on long forms, or warn and allow extending.
- Don't ask for the same information twice in one process; prefill or offer "same as above" (3.3.7, new in 2.2).

### Login and CAPTCHA
- Password fields allow paste and carry `autocomplete="current-password"` / `"new-password"` so password managers work (3.3.8, new in 2.2).
- No typed-text CAPTCHA without another option. Proof-of-work (Altcha) asks the visitor to solve nothing.

### Admin screens
- Prefer core form fields and layouts; Atum already handles most of this.
- Custom modals and lock-out overlays: focus in, Escape (when safe), focus back. See `JOOMLA5-UI-PATTERNS.md`.
- Status badges need text or an icon as well as colour (1.4.1).
- Drag-to-reorder needs a non-drag way too, such as the ordering field in the edit form or up/down buttons (2.5.7).

---

## Testing

Run on **every page** of the demo, at phone (~412 px) and desktop width, logged out:

1. **axe-core** with tags `wcag2a, wcag2aa, wcag21a, wcag21aa, wcag22aa` (or Lighthouse's rule set, which includes `target-size`). Target 0 violations.
2. **Lighthouse** Accessibility 100 on home + contact, phone and desktop.
3. **WAVE** 0 errors / 0 contrast errors. WAVE can't see photos or video behind text (see the dark background rule above).
4. **Keyboard pass**: Tab through the whole page. Everything reachable, visible focus, sensible order, no traps, menus and modals close with Escape.
5. **The 2.2 hand checks** no scanner does well: focus hidden by the sticky header (2.4.11), drag-only controls (2.5.7), help links in the same place on every page (3.2.6), repeated entry (3.3.7), login paste/password manager (3.3.8).
6. Zoom 200%, width 320 px, and a text-spacing bookmarklet: nothing clipped or overlapping.

Every change can create a new flag (a dark hero background exposed hidden player text on one job), so re-run the whole set after each fix pass.

## Release handling

Accessibility fixes go in the extension's `CHANGELOG.md` under 🔧 Improvements (or 🐛 Fixes) in the next-version section and ship with the next scheduled release. Only a barrier that stops someone using the product (a keyboard trap, a form that can't be submitted) justifies its own release.
