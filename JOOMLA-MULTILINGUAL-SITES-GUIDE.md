# Multilingual Joomla Sites with Core Joomla (No Falang Needed)

How to turn an existing one-language Joomla site into a multilingual one with what Joomla ships, and how to have an AI do the translating. From adding French and Spanish to [cybersalt.org](https://www.cybersalt.org/fr/) in December 2026 (about 14,900 articles per language, live since 28 December) and from translating a second site into 16 languages.

Core behaviour was read in Joomla 6.2.2 code (2026-12-30). Points marked **(site)** were seen on a live site and may depend on its extensions. Official documentation: [Multilingual, Joomla Manual](https://manual.joomla.org/docs/general-concepts/multilingual).

For translating an *extension's* interface (`.ini` files), see `JOOMLA5-LANGUAGE-FILES-GOTCHAS.md` instead.

---

## Do I need Falang?

**No, not to have a multilingual site.** Core Joomla does it, and an AI that can write to Joomla removes the main reason people avoided the core way: the work of creating every item again in each language.

| | Core Joomla | Falang |
|---|---|---|
| A translated article is | a real article with its own id, address, state and language | a translation stored in Falang's own table (`#__falang_content`), attached to the one original |
| Linked by | Associations | the original's id |
| Extra extension needed | no | yes, for as long as you want the translations |
| Amount of items | one per language | one |

Falang's selling point, in [its own words](https://extensions.joomla.org/extension/falang/), is a multilingual site "without copying every single item and re-creating them in the new language". It is a reasonable choice when:

- the text lives in an extension that has no language field and no translations of its own (HikaShop, for one, can use Falang for its products),
- the site is built in a page builder that keeps text and layout together, and the design changes often (see [YOOtheme Pro](#page-builders-yootheme-pro)), or
- the site already runs on it.

An AI doesn't need Falang in order to translate, and Falang isn't something you add on top of the core setup. **Pick one of the two before you create anything.** For each extension with its own content, check for a Language field first; that answers the Falang question for that extension.

---

## The core model

- Every item (article, category, menu item, module, contact) has a language: a tag such as `fr-FR`, or `*` for All.
- With **System - Language Filter** on, the site shows a visitor items in the current language plus All. An article in another language gives a 404 under this language's address.
- **Associations** link the versions of one item. The language switcher and the hreflang links both come from them. An item set to All can't be associated (`COM_CONTENT_ERROR_ALL_LANGUAGE_ASSOCIATED`).

What a site needs, per language:

1. the **language pack** (System → Install → Languages)
2. a **content language**, published, with its URL code (`fr`)
3. its own **category tree** in that language
4. the **articles**, in those categories, associated with the originals
5. its own **menu**, with a **home item set to that language**. Without one, Joomla leaves the language out of the switcher and out of hreflang.
6. copies of the **modules that contain words**: menu, footer, sign-up box, custom HTML

And once per site:

- the Language Filter plugin, with Item Associations and Alternate Meta Tags on (both are on by default)
- one **home item set to All**, in a menu no module shows, as the fallback
- a Language Switcher module
- the original content changed from All to its real language (see below)

**Keep the existing addresses.** Set *Remove URL Language Code* to Yes in the Language Filter, so the default language stays at `/page` and only the new ones get `/fr/…`. It is off by default.

---

## Order of work

The order matters, because half-finished steps are visible to visitors.

1. **Back up**, and save a copy of a few dozen existing pages (address, title, canonical, links) to compare with later.
2. **Take stock.** Count words per section and decide what is worth translating. List each extension with its own text and check whether it has a language field.
3. **Load everything unpublished**: categories, articles, menus, modules. While the Language Filter is off, Joomla doesn't filter by language, so a published French article shows up in the English lists.
4. **Install the language packs.** Check that each one exists for your Joomla version. As of 30 December 2026 the Joomla 6 list has no `nn-NO`, and some packs trail the current release.
5. **Turn on the Language Filter** with only the original language published. Compare the saved pages: nothing should have changed.
6. **Publish the translated articles and categories.** Nobody can reach them yet.
7. **Set the original menu, footer and text modules to the original language.** Leave them on All and they show on every language's pages.
8. **Publish the new content languages first, then the menus and modules** in those languages. **(site)** The other way round, the new menus showed on the English home page for a minute and a half.
9. **Associate** home items, menu items, categories and articles.
10. **Publish the language switcher last.**
11. **Check again**: the saved original pages, every menu page in each language, the switcher from a few deep pages, forms, newsletters, sitemaps, and a phone width.

---

## Gotchas

### All (`*`) is for things with no words

- **An untranslated article left on All opens under every language prefix.** `/fr/some-english-article` then answers 200 with English text, with its own canonical, and goes into the French sitemap: duplicate content. **(site)** Two sitemaps held about 10,000 such links each until the untranslated content was marked `en-GB`.
- Do this for articles, categories, menu items **and tags**. Also make sure new content is saved in the original language: an extension that writes articles may still save them as All.

### Changing thousands of items: dates and versions

- Saving an existing article through Joomla (admin, API or an MCP tool) sets Modified to now (`libraries/src/Table/Content.php`, `store()`) and can add a version. For a handful of items that's fine. For thousands of old articles, every one looks edited today.
- For a bulk change, a database update of `language` and `#__associations` keeps the dates. Dump both tables first, check the expected row counts in the script, and have an undo ready. In `#__associations`, every row of one group has the same `key` and the item type's own `context` (articles: `com_content.item`). Make one association in the admin and copy its pattern.

### Extensions that don't follow Joomla's language field

- **Module managers.** **(site)** With Advanced Module Manager, a module's own Language field and Joomla's menu assignment had no effect; only its Conditions counted. Make one condition per language (Visitor → Language) and attach it to each language's modules. Existing conditions that list menu items need the new menus added, or a logo or header disappears on the new pages.
- **Custom queries.** A template override or module that runs its own query without a language condition lists every language at once. Search overrides for `getQuery` / `->select(`.
- **Forms, membership plans, newsletters.** Check each: some have a language column, some need one form or plan per language, some can't be translated without code.
- **A module saved through the admin with an editor on** can lose `<style>` blocks. Compare before and after.

### Page builders: YOOtheme Pro

From YOOtheme's documentation ([Multilingual Sites](https://yootheme.com/docs/joomla/multilingual-sites), [Templates](https://yootheme.com/docs/joomla/templates)) and the code of YOOtheme Pro 5.0.60, read 2026-12-30. Not tested on a multilingual YOOtheme site, so try one page first.

- **Falang isn't required.** YOOtheme documents the core way (duplicate articles, menu items and modules, assign each to a language, translate) and names Falang as an alternative.
- **What Falang does better here:** text and layout are stored together, so with core Joomla each language has its own copy of the design and a design change is repeated in every copy. YOOtheme says Falang is the only exception, where the text is translated on the same page. For pages that change often, or many languages, that can decide it.
- **A builder page is an ordinary article.** The layout is JSON inside an HTML comment in `fulltext`: `<!-- {...} -->`. Keep it on **one line and at the very start**; YOOtheme finds it with `/^<!--\s?({.*})\s?-->/`, which doesn't match JSON spread over several lines. Translate only the text values, never keys, ids, classes or links to files.
- **`introtext` holds a plain HTML copy** of the same page. Translate it as well, or open the copy in the builder and save it, which writes both.
- **Builder modules**: one copy per language. **Builder templates**: limit each one to a language in its page assignment.
- **Not usable on a multilingual site**, says YOOtheme: the footer builder (use Builder Modules in the `bottom` position) and YOOtheme's own menu positions (use Menu modules in `navbar`, `dialog`, `navbar-mobile`, `dialog-mobile`).
- **Language switcher**: a menu item of type URL with the link `#language-switcher`, or Joomla's own module.

### Links and addresses

- Link to translated content by id and language (`index.php?option=com_content&view=article&id=…&catid=…&lang=fr-FR`, the form core's own route helper builds), never by typed address. See `JOOMLA-INTERNAL-LINKING-GUIDE.md`.
- Translated aliases are good for readers. Japanese, Chinese and other scripts need Global Configuration → *Unicode Aliases*, which applies to the whole site; keeping the original alias for those languages avoids that.
- An SEF extension with stored addresses should be tested right after step 5.

### Sitemaps and hreflang

- hreflang comes from the Language Filter, once the items are associated. Don't add it by hand.
- Check that the sitemap extension makes one sitemap per language, and list them all in `robots.txt`.

### Newsletters and automated picks

Anything that picks articles by category, date or custom field can pick up the translated copies. Give translations their own categories, and leave out the field the newsletter looks for.

### Fonts and templates

- A Latin-only web font falls back or breaks on Russian and Greek, and often on Czech, Polish and Turkish letters. Check the font's subsets.
- Search the template for hard-coded words (`placeholder`, `aria-label`, `title`, button text) and move them to language strings.

---

## Having an AI do the translating

**The page's structure never goes to the translator.** Split each article into numbered lines of plain text, with the tags replaced by markers:

```
1234.t	Page title
1234.d	Meta description
1234.0	Read the [1]full story[2] here.
```

The translator returns the same keys with the same markers, and a script puts the HTML back. Links, shortcodes and code can't get damaged. Test the splitter first: splitting and rebuilding the untranslated page must give the identical page. Do pages that don't rebuild by hand.

Then:

1. **Write a brief**: who the readers are, tone, form of address per language (tu/vous, du/Sie), quotation marks, what never gets translated (product names, code, prices). Keep a glossary per language.
2. **Use Joomla's own words.** Take menu, button and setting names from the language packs, so the text matches what the reader sees on screen.
3. **Pilot** a few pages in every language and read them before starting the rest.
4. **Check by script** after each batch: all keys there, every marker exactly once, no text left in the original language, no suspicious lengths, no text in the wrong language.
5. **Have a second reader compare a random sample** with the original. When it proposes corrections, let a third one compare old and new without knowing which is which. In one round, two thirds of the "corrections" in one language had made the text worse.
6. **Never write from memory.** If the AI's context was compacted, it must read the source text again. One of ours lost the source and invented part of a page.
7. **Quotations need a published text**, not a new translation. Bible verses come from a real translation in that language that you may use, and verse numbers differ between languages (German and Czech psalms count the heading).
8. **Rebuild jokes and wordplay**, or leave the item out.
9. **Keep a ledger**: original id → id per language, written after every save. It makes the load restartable, prevents duplicates and is the input for the associations.
10. **Ask a native speaker** to look at the pages that matter most. Get permission before translating other people's writing.

**Search engines.** Google's [spam policy](https://developers.google.com/search/docs/essentials/spam-policies) names translating among the ways to mass-produce pages "where little value is provided to users". Translation itself isn't banned. Translate pages people use, check them, and don't publish a language where only the menus are translated.

### Writing it to the site

Joomla's Web Services API works, and so does an MCP server. With MCP4J (MCP for J): `list_language_packs` / `install_language_pack`, `save_content_language`, then `create_category`, `create_article`, `create_menu_item` and `create_module`, which all take `language` and `associations`. `set_associations` links existing items: `{"type": "article", "items": {"en-GB": 4, "fr-FR": 9}}`. Read a few items back after the first batch, dates included, before loading the rest.

---

## Checklist

- [ ] Core or Falang decided, one of the two
- [ ] Every extension with its own text checked for language support, the page builder included
- [ ] Backup, and saved copies of existing pages
- [ ] Translations loaded unpublished; ledger complete
- [ ] Language pack and published content language per language
- [ ] One home item per language, plus one hidden home item set to All
- [ ] *Remove URL Language Code* set the way you want it
- [ ] Original content, menus, text modules and tags changed from All to the original language
- [ ] Home items, menu items, categories and articles associated
- [ ] Original pages unchanged except for hreflang and the switcher
- [ ] An untranslated article gives 404 under the other prefixes
- [ ] One sitemap per language, all in `robots.txt`
- [ ] Forms, newsletters and search tested in each language
