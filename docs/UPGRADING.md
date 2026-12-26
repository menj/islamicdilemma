# Upgrading the Islamic Dilemma theme

How to bring a live site up to a new version, what each version asks of you, and where the theme is going next.

## Updating an existing site

1. Turn on hidden files in the FTP program (in FileZilla: Server, Force showing hidden files). The theme carries `.htaccess` files in its own folder and in `tests/`, `tools/` and `docs/`.
2. Upload the new `islamicdilemma` folder into `wp-content/themes/` as `islamicdilemma-new`. Send its `.htaccess` files first (the root one, then `docs/`, `tests/` and `tools/`), so on Apache their rules apply to each file as it arrives. Public assets stay readable, as on the live site, and Nginx relies on its server block rules instead.
3. Rename the live folder to `islamicdilemma-old` and at once `islamicdilemma-new` to `islamicdilemma`, with Appearance, Themes closed, at a quiet hour. A page asked for between the two renames finds no theme, and that screen switches the site to another theme if it finds the folder missing. If WordPress did switch to another theme, activate the theme again under Appearance, Themes. Delete the old one once the site looks right.
4. Open any admin page as an administrator. That writes the error pages and the `.htaccess` sections the new version wants.
5. Read the note below for every version you are passing.

You can skip versions. When the shipped content has changed, WordPress schedules a background check on the next visit. The sync keeps items edited by hand. A release whose content did not change, such as 1.4.6, 1.4.7, 1.4.8 or 1.4.9, syncs nothing.

An upload straight into the live folder is riskier. While one of the PHP files `functions.php` loads is missing, visitors see a 503 "Back shortly" page, and the login screen keeps working. Nothing checks `functions.php` itself, the templates, the styles, the images or `content/`, so the temporary folder and the rename stay the safe way.

Never upload WordPress core to a live folder without `wp-config.php` in place. The installer answers anyone in that state.

## Before the first activation

Version 1.6.2 keeps your posts, pages and tags by default. If your site already has saved cleanup settings, check them before activating. Set both options to zero to keep your content.

```bash
wp option update islamicdilemma_remove_other_content 0
wp option update islamicdilemma_remove_other_tags 0
```

## Notes by version

### To 1.13.0

Upload the whole folder and open any admin page. The new article is added and the earlier one on Jesus updates, unless you have edited it. Clear any page cache.

### To 1.12.0

Upload the whole folder, including `inc/presentation/finish.php`, `assets/css/finish.css`, `assets/js/running-head.js` and `parts/footer.html`. If the PHP file is missing, visitors see the "Back shortly" page. If you have edited the footer in the Site Editor, your version stays and the new typeface line does not appear. No content or settings change. Clear any page cache.

### To 1.11.0

Upload the whole folder, including `inc/presentation/journal.php` and `assets/css/journal.css`. If the PHP file is missing, visitors see the "Back shortly" page. No content or settings change. Clear any page cache.

### To 1.10.0

Upload the whole folder, including `inc/content/reading.php`, `assets/css/reading.css` and `assets/js/reading.js`. If the PHP file is missing, visitors see the "Back shortly" page. No content or settings change. Clear any page cache.

### To 1.9.0

Upload the whole folder, including `inc/content/apparatus.php`, `assets/css/apparatus.css` and `assets/js/apparatus.js`. If the PHP file is missing, visitors see the "Back shortly" page. No content or settings change. Clear any page cache.

### To 1.8.0

Upload the whole theme, open any admin page, then clear any page or CDN cache. All 37 articles update on the next visit, each with one pullquote added; no other text changes and no address changes. An article edited in WordPress keeps its own text; compare it with the theme's copy under Appearance, Theme content, and add a pullquote block in the editor if you want one.

### To 1.7.7

Upload the whole theme, then clear any page or CDN cache. No page or article changes. The homepage loses the "Perspectives from other writers" section, which stays on the first Enrichment page.

### To 1.7.6

Upload the whole theme, open any admin page, then clear any page or CDN cache. Three pages (What is the Islamic Dilemma?, the FAQ and the resources page) and two articles (the word-by-word verses and every verse on the Gospel) update on the next visit. No address changes. A page edited in WordPress keeps its own text; compare it with the theme's copy under Appearance, Theme content.

One FAQ answer links to `https://bismikaallahuma.org/islamic-dilemma/`, which is scheduled for 25 December 2026 at 15:00 Kuala Lumpur time. Upload after that article is public.

### To 1.7.5

Upload `inc/content/shortcodes.php` or the whole theme, then clear any page cache. Nothing else needs doing, and current pages show the same list as before.

### To 1.7.4

Upload `inc/content/shortcodes.php` or the whole theme, then clear any page or CDN cache. Nothing else changes. On the glossary, the reading list and the verse index, the On this page box no longer appears: each has fewer than two sections once the sidebar box titles are left out.

### To 1.7.3

Upload `assets/css/theme.css` or the whole theme, then clear any page or CDN cache so visitors get the new stylesheet.

### To 1.7.2

Upload the whole theme and let the next sync run. Theme posts take their new tags, in lower case and shared between posts. Tags the theme no longer uses stay on the site unless tag cleanup is switched on.

### To 1.7.1

Upload the whole theme. The read more gate's default scheme is now Theme (the gold button). If you saved the Reading settings before, your chosen scheme is kept; pick Theme under Appearance, Theme content, Reading, Colours to change.

### To 1.7.0

Upload the whole theme, including `inc/content/read-more.php`, `assets/css/read-more.css` and `assets/js/read-more.js`. Posts of 350 words or more now fold behind a Read Full Article button. To keep them in full, switch it off under Appearance, Theme content, Reading.

### To 1.6.2

Check that the host runs PHP 8.4 or later before updating. The theme no longer supports PHP 7.4 to 8.3.

Check Appearance, Theme content, Settings before updating. An existing choice to delete other tags still applies. Leave both settings off to keep your own material.

Upload the whole folder. Let WP-Cron run or use Sync now. If the sync reports a lock problem, retry after any running import finishes. If it persists, ask the host whether the database supports MySQL or MariaDB named locks.

Check an Arabic term in the glossary and the second page of Enrichment. The site keeps its permalink structure. A manual Rank Math title or description on Enrichment takes precedence.

### To 1.6.1

Upload the whole theme, including `inc/content/bible-links.php` and `assets/css/bibleref.css`. Nothing else to do.

### To 1.6.0

Upload the whole theme folder, including `inc/content/academic-options.php`, `inc/content/abstract-box.php`, `inc/content/citepress.php`, `inc/content/endmark.php`, `assets/css/abstract-box.css`, `assets/css/citepress.css`, `assets/js/citepress.js` and `assets/js/blocks.js`. Send the `inc/content/` files before `functions.php`, which lists them. A "Cite this page" box now appears under each article and page, and an end mark closes each article. To stop either, open Appearance, Theme content, Academic and switch it off. If the Abstract Box, CitePress or Endmark plugin is active, the theme leaves that part to the plugin; you may deactivate and delete the plugin, because the theme does the same work. The plugins' own settings are not read: set the look again on the Academic tab. Posts that use `[abstract]`, `[cite]` or `[endmark]` keep working.

### To 1.5.1

Upload the whole theme folder, including `assets/css/bibleref.css`. Nothing else to do. Bible references in stored content gain their links as pages render, so no post needs to be rewritten. To switch the links off, add `add_filter( 'islamicdilemma_bible_refs_enabled', '__return_false' );` in a small plugin.

### To 1.5.0

Upload the whole theme folder. Then, if Rank Math is active:

1. Under Settings, General, set the Site Title to "Islamic Dilemma Is No Dilemma". Rank Math kept the name it was given, and every title tag ends with the Site Title.
2. Open a page and view its source. The title should read like "What is the Islamic Dilemma | Islamic Dilemma Is No Dilemma", and there should be one `application/ld+json` script, the theme's.
3. A page whose Rank Math box holds a typed title or description keeps it. Clear the box to let the theme's value through.

The four rewritten pages (Home, Understanding the Islamic Dilemma, the full reply and the FAQ) update on the next page load. A page edited in WordPress keeps its own text; compare it with the theme's copy under Appearance, Theme content.

### To 1.4.20

Upload the whole theme folder. Nothing else to do. The Sīrah article is rewritten from the theme on the next page load, unless it was edited by hand.

### To 1.4.19

Upload the whole theme folder. Nothing else to do. The two new articles and the two glossary entries are added on the next page load.

### To 1.4.18

Upload the whole theme folder. Nothing else to do. Nothing changes on an existing site until a pair is added to `supersedes` or a `former` list is set. A post that carries no recorded checksum is now treated as edited and is kept as it is.

### To 1.4.17

Upload the whole theme folder. Nothing else to do. The sources article is rewritten from the theme on the next page load, unless it was edited by hand. The gradings still need a hand check on dorar.net; the article lists none as verified.

### To 1.4.16

Upload the whole theme folder. Nothing else to do. The three new articles are added on the next page load, and the Hebrew Bible article takes its new notes unless it was edited by hand.

### To 1.4.15

Upload the whole theme folder. Nothing else to do. Clear any page cache so `assets/css/admin.css` is fetched again.

### To 1.4.14

Upload the whole theme folder. Nothing else to do. On the next page load the theme sees a new version of the sources article and rewrites the installed copy, unless it was edited by hand. An edited copy stays as it is. Use Appearance, Theme content, tick the article and press "Restore the theme version of the selected items" to take the new text. Git history still holds the earlier text.

### To 1.4.13

Upload the whole theme folder. Nothing else to do. Clear any page cache so visitors fetch the new `assets/css/theme.css`.

### To 1.4.12

Upload the whole theme folder. Nothing else to do. Clear any page cache so phones fetch `assets/css/mobile.css`.

### To 1.4.11

Upload the whole theme folder. Then open Appearance, Theme content and press "Reset Updated dates set by image batches" once. It lists the items it changed, and it never touches an item you edited. On a site in a subfolder, also put a copy of `assets/brand/favicon.ico` in the domain root (or, with a Site Icon set, that icon converted to an ICO file named `favicon.ico`), since browsers ask for `/favicon.ico` there.


### To 1.4.10

Nothing to do. The new file is `assets/brand/favicon-32.png`. The first admin page writes the error pages again with the icon. If a `favicon.ico` file sits in the site root, the web server sends it and the theme never answers; delete it to use the theme's.

### To 1.4.9

Nothing to do. The first page load after the upload runs a one-time repair of the "Updated" dates.

- The repair looks at every theme item nobody has edited whose title, excerpt and text match the shipped files. If its modified date falls in or after the last sync made by an earlier version (with five minutes' grace), the date goes back to the date in its content file, or to its published date for a page. An item you edited keeps its date, and so does one whose date is older than the last sync.
- Appearance, Theme content lists the items it repaired under the last sync report. The option `islamicdilemma_dates_repaired` holds the version that ran it, so it runs once. To run it again, delete that option: `wp option delete islamicdilemma_dates_repaired`.
- From now on a sync keeps the modified date unless the text changed, and the image batches keep it too. Your own saves in the editor move it as before.
- Search engines read `dateModified` from the same date, so expect the older dates in the structured data after the next crawl.

### To 1.4.8

Nothing to do.

- Title tags stay under 60 characters. The front page and 43 pages and articles now take a short first part in the title tag only; their headings, addresses and the text are unchanged. Search Console may show the new titles after the next crawl.
- The structured data no longer names an Organization. The author is now the site's publisher, as `.claude/SEO.md` asks. Run the Rich Results Test on the front page and one article once the update is live.

### To 1.4.7

Nothing to do. The articles and pages gain their new parts on the next page load.

- The "Updated" date now shows the real date of the last change. Items the content sync wrote carry the date of that sync, so expect "Updated" with the day of the last sync on those.
- Key points stay empty until you type them in the Key points box on an edit screen, so no box shows on any page at first.
- If a page should not take contextual links, return false from the `islamicdilemma_contextual_links_enabled` filter for it, or remove its phrases from `inc/data/contextual-links.json`.
- The theme is now under the GNU GPL version 3 or later. The `LICENSE` file goes up with the folder.

### To 1.4.6

Nothing to do. The release adds documents and brings no new feature or content.

The routines every version change sets off still run once. The next admin page rewrites the error pages, which carry the version, and a cron scan a minute after the first page load queues any theme image still at its theme address; the image batches copy them into the Media Library afterwards, a few at a time.

### To 1.4.5

- Upload with hidden files shown, so the new `docs/.htaccess` goes up.
- On Apache, open an admin page: the theme writes "Block xmlrpc.php" and "Islamic Dilemma: block direct file access" into the site's `.htaccess`. Check the site afterwards. To leave the second section out, define `ISLAMICDILEMMA_BLOCK_DIRECT_FILES` as false in `wp-config.php` first.
- For a site in `/blog/` whose `wp-config.php` sits in the web root, the theme cannot refuse that file. Deny it in the web root's own `.htaccess` or the server configuration.
- On Nginx nothing is written. Ask the host to add these lines to the server block, above every other regex `location` (the PHP handler and any static-file block), since Nginx takes the first match. Leave out the last line while `ISLAMICDILEMMA_ALLOW_XMLRPC` is true, and, for a site in a subfolder, put the site's path in front of each rule but the first, which stays global, the theme-folder rules included. WordPress also reads `wp-config.php` from the folder above its own, so for a site in `/blog/` keep an unprefixed `location ~ ^/wp-config\.php(/|$) { return 403; }` beside the prefixed one.

  ```nginx
  location ~ /\.(git|claude) { return 403; }
  location ~ ^/wp-content/themes/islamicdilemma[^/]*/(.+/)?\.(?!well-known(/|$)) { return 403; }
  location ~ ^/wp-includes/(?!js/tinymce/wp-tinymce\.php$|ms-files\.php$).+\.php(/|$) { return 403; }
  location ~ ^/wp-admin/includes/.+\.php(/|$) { return 403; }
  location ~ ^/(wp-config\.php|wp-settings\.php|wp-config-sample\.php|wp-admin/install\.php|readme\.html)(/|$) { return 403; }
  location ~ ^/wp-content/themes/.+\.php(/|$) { return 403; }
  location ~ ^/wp-content/themes/islamicdilemma[^/]*/(tests|tools|docs)(/|$) { return 403; }
  location ~* ^/wp-content/themes/islamicdilemma[^/]*/.+\.md$ { return 403; }
  location = /xmlrpc.php { return 403; }
  ```

### To 1.4.4

- Upload with hidden files shown: the theme folder and `tests/` and `tools/` now carry an `.htaccess`.
- XML-RPC goes off. If a tool needs it (Jetpack, a mobile app), define `ISLAMICDILEMMA_ALLOW_XMLRPC` as true in `wp-config.php`.
- Images now reach the Media Library through WP-Cron. On a host where WP-Cron is switched off (`DISABLE_WP_CRON`), make sure a real cron job calls `wp-cron.php`, or the images stay at their theme addresses.

### To 1.4.0

Open any admin page once: the error pages are written into `wp-content`. To use the static pages for the errors Apache answers itself, paste the `ErrorDocument` lines from Appearance, Theme content, Error pages into the site's `.htaccess`.

### To 1.1.0

Fill in `author.json` in the theme folder. No byline, author box or author schema appears until `name` is set. `book.json` can stay empty until a book is announced.

### To 1.0.1

Slugs lose the words "a", "an" and "the". Addresses of the theme's own items change with the sync. Old addresses that crawlers still ask for are redirected from 1.4.4.

## Roadmap

Everything below is a plan, open to change. Each item names the evidence behind it. An item leaves this list when it ships, and goes into `docs/CHANGELOG.md`.

### Next

- Run `tests/live-logs-test.php` in CI. The other four test files run on every push, and this one does not (`.github/workflows/checks.yml`).
- Remove development files from a live site after an update: delete `.git`, `.claude` and `tests` on the first request after a version change. This theme only refuses them by `.htaccess`, which does nothing on Nginx, and the logs from 28 October to 4 November show 188 requests for `/.git/config`.
- Limit login attempts or offer a private login address. The logs from 28 October to 4 November show 2,655 login form posts, and 6 of them came from the owner.

- Finish the mobile-first work that 1.4.12 left. `assets/css/theme.css` still has 11 `max-width` queries and no `min-width` one. Move them to `min-width` one block at a time, with screenshots at the boundary widths. Why: the audit fixed what it measured, and the rest works but restates desktop values.
- A check of the live site for the book-cover details shipped after 1.4.11: the gold rule with a centre dot on every separator, and the gold top edge of the footer. They were tested on a mock-up page only. Look at a page with a separator and at the footer at 1440, 768 and 390 px.
- Record the work merged since 1.4.11 in `docs/CHANGELOG.md` under a new release number: the schema.org markup for every kind of content (`inc/seo/schema.php`, `tools/verify/schema_check.py`), the full 404 page, the fuller serializer, the book-cover details, and the one-time build of the site chrome on search pages. The `docs/readme.txt` changelog still carries the older block headed 1.1.0, which needs the same renumbering.

### Later

- The Book page. Crawlers asked for `/book/` 6 times in the same logs and got a 404, as designed. It opens when the book is announced and `book.json` has a title.
- A ready installer lock. The logs show fatal errors on `wp-login.php` and `xmlrpc.php` on 1 November while WordPress core was half uploaded. The theme cannot run then; a lock rule for `wp-admin/install.php` and `setup-config.php`, shown on the Error pages tab, would cover the worst case.

- Bring `tools/build/theme_trees.py` back in line with the hand-edited theme files. A full regeneration once overwrote hand edits to `parts/footer.html`, `patterns/bible-mirror.php` and `templates/tag.html`, and they had to be restored. Compare the generator's output with every hand-edited file before anyone regenerates the whole theme, and bring the generator into line first. Only `templates/404.html` has been regenerated since.
- The ESV New Testament pull. A bulk puller (`tools/verify/esv_pull.py`, with a rewrite of `tools/verify/esv.py` that adds aliases, a fetch error class and retries) was written and never run or committed. It lived in a git stash in one working copy only, so it is lost unless someone recovers it. Write it again when the verification of New Testament quotations is next needed.
- The Book page needs a title. `book.json` has none, so the page stays hidden. The companion book's title is still unknown.
- Page-width caps on the admin pages of the sister themes. `injil.help` lost its 1080 px cap in 3.36.1. The same kind of cap remains in `murtadd` (1080 px), `SM` and `compelling-evidence` (1100 px), `paulus` (1040 px), `abrahamic` (960 px), `lailatulqadar` (1024 px) and `TBE` (832 px). `bestofislam` showed none in its admin stylesheet, and `TMA` is private and was not checked.

### Ideas

- A "Last reviewed" line under the dates. The other themes carry one, and `.claude/SEO.md` asks for accurate dates; a date field beside the Key points box would feed it.
- A mid-article next step for long articles, before the third section. The one at the foot shipped in 1.4.7, and the longest articles run past 4,000 words before a reader reaches it.
- A Security tab: application passwords off, REST writes only from the editor, a spam gate and a security log.
- A `/.well-known/security.txt`. Scanners asked for it 28 times in the same logs.
- 410 Gone for addresses that never belonged to the site, as the other themes answer spam paths. The logs show no spam paths here yet, so this waits on evidence.
- More details from the cover of the book the study replies to, taken as ideas and never as artwork: a shallow V at the foot of the hero with fanning gold lines, wide-spaced capitals for author lines, and a cream title block with a gold hairline.

## Accessibility audit (WCAG 2.2 AA), 1.4.13

Measured on 9 November 2026 in a scratch WordPress with Chromium and axe-core at 1280 and 375 pixels on 57 pages and posts, with keyboard walks, the search dialog, 320 pixel reflow and text-spacing overrides.

| id | Severity | Criterion | Component | Finding | Status |
|---|---|---|---|---|---|
| ID-1 | Blocker | 2.4.1, 2.4.7 | Skip link | Invisible on focus (`clip` not reset) | Fixed |
| ID-2 | Major | 1.4.10 | Post lists, code | Long word or wide `pre` widened the page | Fixed |
| ID-3 | Moderate | 1.3.1 | Table figures | Same landmark name on every captionless table | Fixed |
| ID-4 | Minor | 1.3.1, 4.1.2 | Tables | Empty corner header cell | Fixed |
| ID-5 | Moderate | 1.3.1 | Author box | Two landmarks with one name on the About page | Fixed |
| ID-6 | Open | all | Whole site | Screen-reader pass (NVDA, VoiceOver) not done | Manual review |
| ID-7 | Open | 1.2.x | Embedded media | Captions and transcripts not audited | Manual review |

The search dialog is a native `dialog`: focus moves in, stays in, and returns to the toggle on Escape. The filter box on the tool pages is sticky above 600 pixels and no focused link was hidden behind it in a 76-stop walk; `scroll-padding-top` is set as a guard. Run `tests/a11y-axe.js` before a release.

## Mobile-first audit, 1.4.12

Measured on 9 November 2026 in a scratch WordPress with Chromium and axe-core at nine widths from 320 to 1280 pixels, on the front page, a long article with a wide table, code block, embed, gallery and long URLs, the Enrichment list, a category, search with and without results, the 404 page, log-in, the FAQ, glossary, verse index, contact, reading list, About, the dilemma page and the sitemap.

| Finding | Severity | Risk of the fix | Action |
|---|---|---|---|
| Breadcrumb with one long unbroken word widened the page by up to 334 px at 320 to 480 px | High | Low | Fixed in `assets/css/mobile.css` |
| Sticky filter box 150 to 283 px tall on a phone | Medium | Medium | Fixed: not sticky below 600 px; the desktop behaviour is unchanged |
| Layout shift on the front page at 768 px (0.32), the 404 page (0.14) and category lists at 360 px (0.15) | Medium | Low | Fixed: font preload |
| Links 15 to 22 px tall (breadcrumbs, "Read" links, tag chips, filter chips) | Medium | Low | Fixed: 44 px tap areas without moving the text |
| Text under 16 px in labels: header tagline 10.9 px, eyebrows 11 px, legal line 12.5 px | Low | Medium | Not changed; labels, not body copy |
| Gallery captions scroll inside the image (core behaviour) | Low | Medium | Not changed |
| 11 desktop-first `max-width` queries in `theme.css` | Low | High | Flagged |
| One image without width and height at 375 px | Low | Low | Flagged; it comes from the stress content |
| Forms: contact and search inputs have types, `autocomplete` and 16 px text | Info | None | None |

Remaining risks and follow-up:

- Move the `max-width` queries to `min-width`, one block at a time.
- Decide whether the 11 to 12.5 px label text should grow on phones.
- Test on a real phone with a screen reader.
