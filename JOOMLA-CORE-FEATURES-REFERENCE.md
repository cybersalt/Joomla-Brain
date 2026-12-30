# Joomla Core Features: What the Standard Fields Actually Do

What Joomla's standard fields really do on a site, checked in core code. Use it when writing help text, documentation, support replies or **demo video scripts** for an extension that reuses these fields. Each entry names the core file it was checked in, so it can be checked again on a newer Joomla.

**Rule for demo videos and docs:** never say "this works the same as for an article". Give each field its own short sentence saying what it does (Tim, 2026-12-05). This file is where those sentences come from. Add to it whenever a script or doc teaches us something new.

Checked on Joomla 5.4 / 6.x sources (2026-12-05).

---

## Metadata tab (articles, categories, and extension items that copy it)

### Meta Keywords (`metakey`)

- A comma-separated list. The item's page puts it in `<meta name="keywords" content="…">`.
- **Google ignores the keywords tag** (since 2009), so it is **not an SEO setting**. Don't sell it as one.
- **What it does inside Joomla:**
  - **Articles - Related module** (`mod_related_items`): on an article page, lists other published articles that share at least one keyword with the current article (`RelatedItemsHelper.php`: reads the current article's `metakey`, then matches `a.metakey LIKE` each keyword).
    - It **only runs on an article page** (`option=com_content&view=article`, same helper, line ~67). Keywords on a category or a third-party item page don't feed it.
  - **Banners module** (`mod_banners`) with *Search by Keyword* on: shows banners whose own keywords match **the current page's keywords meta** (`BannersHelper.php` ~line 45: `explode(',', $app->getDocument()->getMetaData('keywords'))`).
    - This works on **any page that sets the keywords meta**, including extension pages (e.g. a CS Learning topic page).
- Joomla 4 removed the site-wide *Site Meta Keywords* from Global Configuration. Only per-item keywords remain.

### Meta Description (`metadesc`)

- Goes into `<meta name="description">`. Search engines may show it under the page title in results. They don't have to, and often rewrite it.

### Author (`metadata.author`)

- Goes into `<meta name="author">`. It names who wrote the page. It doesn't change the visible byline.

### Content Rights (`metadata.rights`)

- Goes into `<meta name="rights">`, for a copyright or licence statement.

### Robots (`metadata.robots`)

- Goes into `<meta name="robots">`. It tells search engines whether to index the page (`index`/`noindex`) and follow its links (`follow`/`nofollow`).
- *Use Global* keeps the site's setting from Global Configuration, which is usually what you want.

---

## Language field and multilingual sites

- Every content item has a `language` column: a language tag (e.g. `fr-FR`) or `*` for **All**.
- With the **System - Language Filter** plugin on, core shows a visitor only items in **their language or All**. Core queries add `a.language IN (<current tag>, '*')` when `$app->getLanguageFilter()` is true.
- A multilingual site has **one item per language** (e.g. an English and a French article), linked with **Associations** so the language switcher jumps between them. An item set to All appears in every language.
  - Falang isn't needed for this. Building a multilingual site this way, step by step: `JOOMLA-MULTILINGUAL-SITES-GUIDE.md`.
  - **All is for items without words.** Once a second language is live, an untranslated article left on All also opens under `/fr/…` as a duplicate page. Set it to its real language.
- **For extensions:** an item with a Language field should filter on it on the front end the way core does. If it doesn't, the field is cosmetic and users will be misled.
  - Known case: CS Continuous Learning topics (2026-12-05). The topic's Language is stored, but the site side doesn't filter topics by it; only the articles inside a topic are filtered.
  - So one All topic covers every language, but its title and description show in one language to everyone.
