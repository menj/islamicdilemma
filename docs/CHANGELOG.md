# Changelog

Every release of the Islamic Dilemma theme, newest first. The version at the top matches `style.css` and the Stable tag in `docs/readme.txt`, which keeps a short form of the latest entries.

## 1.13.0 (2026-12-26)

One new article, on the charge of blasphemy.

- Added: "Why was Jesus accused of blasphemy? The trial and the stoning of Stephen compared", with three glossary entries (blasphemy, Son of Man, Daniel 7).
- Changed: "Did Jesus claim to be God?" adds the charge against Stephen and John 12:44, and links to the new article.
- Approved: the site owner approved the article for publication on 2026-12-26. Open checks at approval: the McGrath and Truex pages were not opened for this draft, the Yarbro Collins argument comes from its abstract, and no commentary on Acts 7:55–58 was consulted.

## 1.12.0 (2026-12-26)

The header, footer, tables and citation box join the journal design, and articles print cleanly.

- Added: `inc/presentation/finish.php`, `assets/css/finish.css` and `assets/js/running-head.js`.
- Added: a running head on articles with the title and the current section.
- Added: a print layout for articles. Menus and the sidebar are left out, and the article's address closes the last page.
- Added: a footer line naming the typefaces.
- Changed: the header has a finer gold rule and underlines the current menu item.
- Changed: tables use horizontal rules only, and the citation box is centred between rules.
- Changed: the footer is square under a double gold rule.

## 1.11.0 (2026-12-26)

The home page, article lists and glossary are set like a journal.

- Added: `inc/presentation/journal.php` and `assets/css/journal.css`.
- Changed: the hero and inner page headers have a square base closed by a double gold rule. The hero introduction is set in italic.
- Changed: the home page sections lose their rounded cards for ruled columns and rows.
- Changed: recent articles and archive lists read as a contents page, with the category and date or reading time beside each title.
- Changed: on the Enrichment page, the featured and category lists are ruled rows with small pictures.
- Changed: the glossary is set as a dictionary with a divider for each letter. Entries that start with ʿayn or hamza now file under their first letter.
- Added: `tests/journal-test.php`, and a check that the letters follow the glossary filter.

## 1.10.0 (2026-12-26)

Articles are set like pages of a journal.

- Added: `inc/content/reading.php`, `assets/css/reading.css` and `assets/js/reading.js`, on single posts only. Pages are unchanged.
- Changed: the reading text is larger on a narrower line, and set flush left on phones.
- Changed: the lead paragraph is in ink, with a madder drop cap and its first words in letterspaced capitals. The words are unchanged.
- Changed: sections are numbered and divided by an eight-point star. The On this page list carries the same numbers and marks the section being read.
- Changed: Qur'an verses sit open between two gold rules, with the reference on the lower one. Bible quotations take a single navy rule. Hadith and source extracts are indented without a card. Pullquotes are unchanged.
- Added: `tests/reading-test.php`.

## 1.9.0 (2026-12-26)

Footnotes, notes and links read like a scholarly edition.

- Added: `inc/content/apparatus.php`, `assets/css/apparatus.css` and `assets/js/apparatus.js`, on single posts and pages.
- Changed: footnote numbers are raised figures in madder with a 24px tap area. Pointing at one, tapping it or reaching it with the keyboard shows the note beside the text. Without JavaScript the numbers stay ordinary links.
- Changed: the notes list is set in the reading face under a double rule. The note you jump to is highlighted, and the return arrow reads "Return".
- Changed: links show their kind. Links in the text have a gold underline, links to other sites carry an arrow, Bible references are set in madder, and a link to a glossary entry has a dotted underline and shows the definition.
- Added: "Checked", "Partly checked" and "Not checked" are labelled with a diamond where they open a note on a source. The words are unchanged.
- Added: `tests/apparatus-test.php`.

## 1.8.0 (2026-12-24)

Pullquotes.

- Added: the core pullquote block has a framed card style, `assets/css/pullquote.css`. A thin gold frame stops short of two corners, where gold quotation marks sit, and the text is centred in the reading face. Every colour and face is a theme token, so a palette change in the Site Editor carries through. The file loads only on a page that holds a pullquote, through `wp_enqueue_block_style()` in `inc/presentation/pullquote.php`, and in the editor.
- Added: a pullquote that repeats words found elsewhere in its post carries `aria-hidden`, so a screen reader reads the sentence once. A pullquote with words of its own stays readable.
- Added: `::pull` in the plain-text article sources builds a pullquote. `tools/build/serialize_py.py` writes the block, and its markup was checked against WordPress's own serializer.
- Changed: each of the 37 articles gains one pullquote, a sentence repeated word for word from its own text. Nothing else in the articles changes.
- Added: `tests/pullquote-test.php`, run in CI, fails when an article has no pullquote, when a pullquote's words are not found in its article, or when the stylesheet uses a literal colour.

## 1.7.7 (2026-12-24)

The external readings are shown once.

- Fixed: "Perspectives from other writers" appeared on both the homepage and the first Enrichment page. It now appears on the Enrichment page only. The homepage keeps its research collections.
- Fixed: when no research collection resolves, the homepage shortcode prints nothing, where it would have left an empty editorial box.

## 1.7.6 (2026-12-24)

The pages answer the questions people search for.

- Changed: "Understanding the Islamic Dilemma" is titled "What is the Islamic Dilemma?" and its first lines give both halves of the argument and its conclusion. The address stays `/islamic-dilemma/`.
- Changed: "The verses of the dilemma, word by word" is titled "The Islamic Dilemma verses, word by word", with the title tag "Islamic Dilemma verses". The address stays the same.
- Changed: the FAQ asks "Is the Islamic Dilemma a good argument?" and "What does Injīl mean in the Qur'an?", and the first answer links to a companion article on how the first generation of Muslims read Q 5:48.
- Changed: the page on the argument gives its other names, and "Every verse on the Gospel, read in full" has the title tag "The Gospel in Islam".
- Changed: links to the renamed page and article use the new titles.

## 1.7.5 (2026-12-24)

The On this page list reads the sidebar boxes as boxes.

- Fixed: the list now leaves out every heading inside a sidebar box, at any depth and on any block with the box style. Before, it left out only headings styled as box titles, so a plain heading placed in a box still reached the list.
- Fixed: box and title classes are matched as whole names. A heading with a class that only contains one, such as `inside-title`, stays in the list, and a block styled `is-style-side-boxed` is not taken for a box.
- Changed: `tests/toc-test.php` adds these cases and checks every stored page with sidebar boxes for list entries without an anchor on the page.
- No current page changes: every stored box title already carries the title class, and every stored box is a group.

## 1.7.4 (2026-12-24)

The On this page list keeps to the page.

- Fixed: the On this page list in the sidebar named the sidebar's own boxes, such as Margin notes and Read next, and their links went nowhere. It now lists only the sections of the page. On the glossary, the reading list and the verse index, which have fewer than two sections, the list no longer appears.
- Added: `tests/toc-test.php`, run in CI, which checks the list against the stored pages.
- Changed: the page sources for the glossary, the reading list, the resources page, the verse index and the full reply now match their stored pages, so a full content rebuild changes nothing. A new source key, `dropcap: no`, keeps the automatic drop cap off an opening paragraph.

## 1.7.3 (2026-12-24)

The page hero lines up.

- Fixed: in the navy hero of every post and page, the title and excerpt start at the same left edge as the breadcrumb, the category and the byline. WordPress centred the two narrower blocks, which set the title and the excerpt in from the rest. The fix in 1.7.2 set their margin to zero instead, which pushed them past the left edge.

## 1.7.2 (2026-12-24)

Tags in lower case, and a sync that copes with them.

- Changed: post tags are in lower case, and no post has more than six. Glossary entries keep their own spelling, the build matches tags to entries without regard to case, and tag chips show in lower case.
- Changed: fifteen posts reuse tags that other posts share. Tags that named only one secondary reference on a single post are gone, so each tag archive lists more than one article.
- Fixed: a theme tag deleted on the site is recreated and given back to its posts again. The sync compared tag names with case, so after the change to lower case it recreated the tag but attached it to nothing.
- Fixed: a post whose tags are already right is no longer written again on every sync because a tag name differs only in case.
- Fixed: the article title and excerpt line up with the left edge of the breadcrumb and byline.
- Changed: two taḥrīf posts compare their page references for ʿAbd al-Jabbār, Ibn Ḥazm, al-Ṭūfī and Ibn Taymiyya with a research workbook. Claims it does not confirm stay marked unconfirmed, the al-Juwaynī passage is noted as a lost text, and the two al-Qurṭubīs are told apart.

## 1.7.1 (2026-12-18)

The read more gate wears the theme.

- Changed: a new colour scheme, Theme, is the default for the read more gate. Its button is the theme's own: antique gold with midnight navy text, a lighter gold on hover, a pill, set in IBM Plex Sans capitals, with the fade in the paper colour. The Automatic, Light, Dark and Custom schemes remain. A site that already saved the Reading settings keeps the scheme it chose.

## 1.7.0 (2026-12-18)

A read more gate for long posts.

- Added: `inc/content/read-more.php`, `assets/css/read-more.css` and `assets/js/read-more.js`. A long post shows its opening, fades the rest and offers a "Read Full Article" button. The whole text stays in the HTML the server sends, so search engines and AI crawlers read all of it. Without JavaScript, without CSS `:has()` support and when printing, the article shows in full. A footnote link, an anchor link or tabbing below the fold opens it, and a post that barely passes the fold opens at once.
- Added: a Reading tab under Appearance, Theme content: on or off, posts or pages, every screen or phones only (with the phone width), the height shown, the fewest words, the button text, the fade height, the corner radius, four colour schemes (Automatic, Light, Dark, Custom with six colours), categories, tags and posts that are never folded, and full text for signed-in users. It is on by default for posts of 350 words or more.
- Added: the filters `islamicdilemma_gate_applies` and `islamicdilemma_gate_priority`, and `tests/read-more-test.php`, with gate checks in `tests/endmark-test.php`.

## 1.6.2 (2026-12-18)

- Existing posts, pages and tags stay in place by default. The dry run lists optional removals. A failed import stops cleanup.
- The importer keeps the assigned WordPress author. A database lock covers imports and date repairs. Scheduled checks handle changed manifests and daily file verification.
- The hidden book stays out of public search and both sitemaps. The glossary accepts Arabic with or without vowel marks.
- Short article links follow the active permalink format. Paginated lists and searches have distinct URLs in structured data. Enrichment honours manual Rank Math fields.
- Repeated footnotes link back to each occurrence. The Site Editor recognises the brandmark and glossary entry blocks.
- Added tests for cleanup, concurrent imports, search, links, metadata and editor blocks. The disabled-Trash test now runs only the cases that apply to that setting.
- Changed: the theme needs PHP 8.4 or later, up from 7.4. CI no longer runs PHP 7.4.
- The Enrichment first page and the homepage gain featured research, latest replies, category picks, research collections and a header focus row. Four external readings link to the original publications, each with its author named.
- Adjacent homepage sections share one vertical gap. The doubled padding before the three reading steps is gone.
- The focus row and the editorial links have 44px tap areas on phones and touch screens. The focus row marks the current article with `aria-current`, and article cards give their date in a `time` element.
- Two article texts are corrected: the conclusion of the test of method and a Qur'an quotation boundary in the list of what is with you.
- `.claude/CONTENT-QUALITY.yaml` sets the content quality policy. The content quality workflow checks the policy, the checklist and the file checksums, and a manual run requires a human approval record for changed editorial files.

## 1.6.1 (2026-12-17)

Bible reference links: stricter checks and a fuller name for each link.

- Fixed: the end of a range is checked like the start. "John 3:16-999", "Mark 14-99" and "John 3:16-5" are left unlinked.
- Fixed: an invalid numbered book such as "1 John 9:1" is left alone as a whole. Its tail is no longer read as "John 9:1".
- Fixed: after a range that ends in a later chapter, a bare verse belongs to that chapter. "Mark 14:1-16:8, 12" now links "12" to chapter 16.
- Changed: every Bible reference link carries an `aria-label` with the full reference, part-verse letter included, so a fragment such as "31-35" has a complete name for a screen reader. The duplicate `title` is gone.
- Changed: the dotted underline stays in print, so a reference remains distinguishable from plain text on paper.

## 1.6.0 (2026-12-17)

Three plugins built in: Abstract Box, CitePress and Endmark.

### Added
- Abstract box (`inc/content/abstract-box.php`, `assets/css/abstract-box.css`), after the Abstract Box plugin 2.2.9. The `[abstract]` shortcode and the Abstract box block print a boxed, titled summary in one of eight looks. Colours follow the palette (navy, gold, paper) unless the Academic tab or the shortcode sets them. Schema.org JSON-LD carries the abstract text as the page's `abstract`.
- Citations (`inc/content/citepress.php`, `assets/css/citepress.css`, `assets/js/citepress.js`), after the CitePress plugin 3.0.1. A "Cite this page" box under each article gives the page in twenty styles, with a style picker, a copy button and downloads in BibTeX, RIS, EndNote, CSL-JSON, CFF and Dublin Core. The author comes from `author.json`. `[cite]` and `[citepress_cite]` place a box by hand, `[cite mode="inline"]` prints (Author, year), and a Citation box block does the same. Google Scholar tags go into the head. The Sitemap, Glossary, Verse index, Reading list, Contact and Book pages get no box. The plugin's analytics tables and numbered bibliography are not built in.
- End mark (`inc/content/endmark.php`, `assets/css/endmark.css`), after Endmark 4.4.0. A small ornament closes the last running paragraph before the Notes. Symbol or picture, three places, a smallest word count, exclusions by category, tag and ID, no mark on phones or AMP, a margin, a switch on each page, the `[endmark]` shortcode, an End mark block and optional JSON-LD. Verse cards, columns, answer boxes, leads, Arabic lines and verse references never take it.
- An Academic tab on Appearance, Theme content (`inc/content/academic-options.php`), with the settings in the option `islamicdilemma_options`. `assets/js/blocks.js` is the editor script for the three blocks.
- `tests/academic-test.php` and `tests/endmark-test.php`, run in CI. The filters `islamicdilemma_cite_styles`, `islamicdilemma_cite_inline_templates`, `islamicdilemma_cite_authors`, `islamicdilemma_cite_enabled`, `islamicdilemma_cite_scholar_meta`, `islamicdilemma_abstract_schema_enabled`, `islamicdilemma_abstract_schema_type`, `islamicdilemma_endmark_enabled` and `islamicdilemma_endmark_schema_payload`. Each part steps aside while its plugin is active.

## 1.5.1 (2026-12-17)

A cited Bible verse links to The Bible Exposed.

### Added
- `inc/content/bible-links.php`, `assets/css/bibleref.css` and `tests/bible-links-test.php`. "John 3:16" links to `https://thebible.exposed/bible/john/3/#v16`, the reader's chapter page at that verse. A range links to its first verse, "Mark 14" links to the chapter, and in "Mark 3:21, 31-35; 6:3" each part links on its own. The reader is the TBE theme (github.com/menj/TBE).
- Spellings: full names, the usual abbreviations, Roman and written-out numbers, "Song of Songs" and the one-chapter books. A chapter or verse past the end of a book is not linked, and neither is a name that is not a Bible book.
- Never linked: text inside a heading, an existing link, code, Arabic, Hebrew or Greek, a verse card (`is-style-ayah`, `is-style-bible`, `is-style-verse-ref` and the Arabic and hadith styles) or a Qur'an reference badge. About 120 references in the stored posts and pages are covered.
- The filters `islamicdilemma_bible_refs_enabled` and `islamicdilemma_bible_ref_base` switch the links off or change the reader's address.

### Changed
- The link to John 15:23-27 in "Did the Prophet make the Torah his judge?" stays as written by hand; the filter skips existing links.

## 1.5.0 (2026-12-11)

The live site runs Rank Math, and the theme stood down for it, so its title format, descriptions, share images and structured data never reached a page. The theme now hands them to Rank Math.

### Added
- `inc/seo/rank-math.php`. With Rank Math active, the title tag comes from `islamicdilemma_title_parts()`, the meta, Open Graph and Twitter descriptions from the excerpt, and the share image from `islamicdilemma_page_image()` wherever Rank Math has none. The "Written by" label shows the author's name, and the front page carries no labels. Rank Math prints no JSON-LD, and the theme prints its own graph, with the author as a Person and no Organization. A title or description typed into Rank Math's box on a page or term wins. Filter `islamicdilemma_rank_math_bridge` turns all of this off.
- `islamicdilemma_seo_shaping()` in `inc/seo/seo.php`, which lets the title parts run while the theme builds a title for Rank Math.
- `tests/rank-math-bridge-test.php`, run in CI. It stands in for WordPress and for Rank Math's title order and checks the title, the end of the nested title pass, the descriptions, the image, the labels and the schema.

### Changed
- The Home page has an excerpt, so the front page has a description of its own.
- "Understanding the Islamic Dilemma" opens with a one-sentence account of the argument. Its section on origins is headed "Who came up with it, and its formal shape".
- "The Islamic Dilemma, answered in full" opens with its answer: the position from Q 5:48 that the dilemma leaves out.
- Search titles: "What is the Islamic Dilemma" for the argument page and "The Islamic Dilemma refuted" for the full reply (`inc/data/seo-titles.json`).
- The excerpts of the argument page, the full reply and the FAQ fit a search snippet, at 130 characters or fewer.
- FAQ: "Who makes the argument?" is now "Who came up with the Islamic Dilemma?", and "Does it show Islam is false?" is now "Is the Islamic Dilemma true?". The answer on the Injīl links to an account of the word's meaning.

## 1.4.20 (2026-11-23)

Bible references now link to thebible.exposed.

### Changed
- "Did the Prophet make the Torah his judge?" (`torah-as-judge-in-ibn-ishaq`) links John 15:23–27 to `https://thebible.exposed/bible/john/15/#v23`.

## 1.4.19 (2026-11-23)

Two replies to Sam Shamoun's recent posts on Q 5:48, Q 66:12 and the Sīrah.

### Added
- "Al-Ṭabarī, al-Rāzī, al-Bayḍāwī and al-Qurṭubī on Q 5:48 and 66:12, read to the end" (`commentators-on-5-48-read-in-full`). It reads each commentary in Shamoun's own translation down to the lines his capitals skip. The Arabic of every quoted line was matched in the Shamela texts of al-Turkī's al-Ṭabarī, the Dār Iḥyāʾ al-Turāth al-Rāzī and al-Bayḍāwī, and the Dār al-Kutub al-Qurṭubī, and the notes give volume and page.
- "Did the Prophet make the Torah his judge? Ibn Isḥāq read in full" (`torah-as-judge-in-ibn-ishaq`). The Arabic of the Sīrah comes from the Shamela text of the al-Saqqā edition of Ibn Hishām. The grading of the stoning report from Ibn ʿUmar was checked on dorar.net.
- Glossary entries for Ibn Isḥāq and Sīrah, and short title parts for both articles in `inc/data/seo-titles.json`.

## 1.4.18 (2026-11-09)

New material now supersedes old material. No feature removed, no identifier renamed, no content changed: the `supersedes` map ships empty.

### Added
- `inc/content/supersede.php`. A `supersedes` map in `content/manifest.json` (old slug to new slug) and a `former` list on an item.
- A superseded item answers with a 301 to its replacement, is left out of lists, search, feeds, the sitemaps, `llms.txt`, the verse index and the category lists, is marked noindex, and is moved to the Trash by the sync unless it was edited. The 301 goes on working from the Trash.
- A renamed item keeps its post: the sync renames an unedited post in place and the old address redirects. An edited post keeps its address and its text.
- Guards: removals stop when the item count falls more than 10 percent below the last good sync, or when `ISLAMICDILEMMA_DISABLE_SUPERSEDE` is true. A bad checksum already stops the whole sync.
- Appearance, Theme content: a dry run of the next sync, a log of the last 100 changes and a side-by-side comparison of an edited item with the theme's copy.
- `tests/content-sync.php` covers the retirement, the rename, the guards, the log and the dry run.

### Changed
- A post with no recorded checksum now counts as edited, so the sync never overwrites or trashes it.
- `tools/build/build_content.py` keeps the `supersedes` map when it rebuilds the manifest, and writes `former` from a `former:` line in an article source.
- The 10 percent guard compares against the exact threshold, a failed retirement is an error in the report so the sync retries it, and the count baseline does not move while a guard holds removals.

## 1.4.17 (2026-11-09)

A second check of "Sources cited for written change in the Torah and the Gospel" against shamela.ws, with plain requests, an honest client name and a pause between requests.

### Changed
- Items whose wording or page was matched in the Arabic text now give the Shamela edition, volume and page, and the status moves from Not checked to Checked or Partly checked. Two items carry corrections: a saying credited to al-Ṭabarī is Ibn Jurayj's in Ibn Kathīr, and a remark credited to Ibn Ḥajar is quoted from his teacher.
- The article says that gradings could not be looked up on dorar.net, which refuses automated requests, and that each grading stands as the compilation reports it.

## 1.4.16 (2026-11-09)

Canon content, worked into the existing categories. The site structure, navigation and pages are unchanged.

### Added
- Three articles: `four-lists-four-regions` and `old-testament-before-the-quran` (Biblical Texts), and `quran-what-is-with-you-which-list` (Replies and Rejoinders). Each cites Samuel Davidson, *The Canon of the Bible* (1877), by printed page for what Fathers, lists and councils said, with a modern work beside it. Qur'an verses use Yusuf Ali's wording. Short title tags are in `inc/data/seo-titles.json`.
- Davidson in `content/reading-list.json` and under "Public-domain texts" in `docs/CREDITS.md`.

### Changed
- `hebrew-bible-before-masoretic-text`: the notes for the Samuel and Jeremiah scrolls cite Tov, *Textual Criticism of the Hebrew Bible*. The claims are unchanged, and Davidson is not cited there because his judgement of the Greek text predates the Qumran scrolls.

## 1.4.15 (2026-11-09)

Appearance, Theme content follows the owner's admin design brief. Presentation only: no option key, form field name or behaviour changed.

### Changed
- A header with an icon, the title, a short description and the version.
- Tabs with icons, an indicator bar on the active tab, `aria-current="page"` and horizontal scroll on small screens. The tabs stay links, so each opens by a page load.
- Cards group the settings. The two checkboxes are toggle switches that keep `role="switch"` and their form names. The item list scrolls inside a named region that takes keyboard focus.
- A footer with links and the version. The layout stacks at 782 pixels.
- Axe reports no violation on the three tabs at 1280, 782 and 375 pixels.

## 1.4.14 (2026-11-09)

The article "Sources cited for written change in the Torah and the Gospel" refers to the material and no longer names a person.

### Changed
- The excerpt, the lead and the notes in `tools/build/content/post-sources-for-written-change.txt` call the source a widely circulated compilation. The title of the compilation is no longer quoted. Every verse, hadith with its book and number, tafsir entry, Shamela check, "not checked" note and grading stays, and so does the statement that no grading was redone.
- `content/posts/sources-for-written-change.json` and `content/manifest.json` are rebuilt with `build_content.py refresh`.
- `docs/CREDITS.md` credits the compilation, and the SSOT now says that compilers are credited there only.

## 1.4.13 (2026-11-09)

Accessibility audit against WCAG 2.2 AA with axe-core at 1280 and 375 pixels on 57 pages and posts, keyboard walks, 320 pixel reflow and text-spacing overrides. No feature removed and no identifier renamed.

### Fixed
- The skip link stayed invisible when it took focus, because the theme clipped it with the old `clip` property that core's focus rule does not reset (2.4.1, 2.4.7). `.screen-reader-text:focus` in `assets/css/theme.css` now shows it.
- A long unbroken word in a post title, or a wide code block, widened the page (1.4.10). Titles wrap anywhere, list items may shrink and `pre` scrolls inside its own box.
- Tables without a caption all carried the name "Table", so landmarks were not distinguishable (1.3.1). They are now "Table 1", "Table 2" and so on.
- An empty corner cell in a comparison table had no name (1.3.1). It gets a hidden "Item".
- The About page showed two author boxes with the same name. The short box is now "Written by".
- The sticky filter box on the glossary, verse index and reading list could cover a link that took focus (2.4.11). `assets/js/tools.js` keeps `scroll-padding-top` equal to the box's real height, with a CSS fallback.

### Added
- `tests/a11y-axe.js`, an axe-core run at 1280 and 375 pixels that exits 1 on any violation, best-practice rules included.

## 1.4.12 (2026-11-09)

Mobile-first audit at 320, 360, 375, 390, 414, 480, 768, 1024 and 1280 pixels on 16 page types. No feature removed, no class, id or hook renamed, and the site structure is unchanged.

### Fixed
- A breadcrumb that holds one very long unbroken word no longer widens the page on phones (a sideways scroll of up to 334 pixels at 320 pixels in the test).
- The filter box on the glossary, verse index and reading list scrolls with the page below 600 pixels. It was sticky and covered up to 35% of a phone screen.
- Layout shift on the front page at 768 pixels (0.32) and on the 404 page (0.14) falls to 0. The theme now preloads Marcellus and IBM Plex Sans, and Sabon Next LT on single views.
- Breadcrumb links, "Read" links, excerpt links, tag links and filter chips have 44 pixel tap areas on phones and touch screens. Card heights do not change.

### Added
- `assets/css/mobile.css`, loaded after `theme.css`.

## 1.4.11 (2026-11-05)

Appearance, Theme content gains a one-off button that puts back the published date on items whose "Updated" date came from an image batch. No feature removed and no content changed, so the release syncs nothing.

### Added
- The button "Reset Updated dates set by image batches" on the Content tab (`islamicdilemma_reset_image_batch_dates()` in `inc/content/content-sync.php`, drawn by `islamicdilemma_render_dates_reset()` in `inc/content/content-admin.php`). It resets an item only when nobody edited it (its stored checksum still matches), its title, excerpt and content match the shipped files, and its modified date is later than its published date and earlier than the first sync that keeps dates (`dates_kept`). A date written only while it still holds the value read, so an editor's save during the reset wins.
- The result is kept in the content state (`dates_reset`) and shown on the screen: the titles put back, the edited items left alone, the count left alone because a later theme version changed their text, and any item a database error stopped. The button shows only until it has run, or while an error remains.
- Checks for the reset in `tests/content-sync.php`.

### Changed
- Code comments and the error-page status label in `inc/presentation/error-pages.php` and `inc/security/hardening.php` say "another of the seven themes" in place of the old sister-theme wording.
- `docs/readme.txt` and `docs/README.md` say that a site in a subfolder needs a copy of `favicon.ico` at the domain root, because browsers ask for it there and WordPress never sees the request.

## 1.4.10 (2026-11-05)

The browser icon set is complete. No content changes, no feature removed.

### Added
- `assets/brand/favicon-32.png`, rendered by `tools/brand/render.js` from `favicon.svg` like the rest of the set, and linked by `islamicdilemma_brand_icons()`.
- `islamicdilemma_brand_icons()` runs on `admin_head` too. It already ran on the site and the login screen.
- The static error pages, the drop-ins and the per-site copies carry the 32px icon as a `data:` address (`islamicdilemma_error_page_icon()`), so the tab shows it on any path and in a subfolder install.

### Changed
- `/favicon.ico` sends an ETag and answers a matching `If-None-Match` (a list, a weak validator or `*`) with a 304, or a 412 for a method other than GET and HEAD. A HEAD request gets the headers alone, and with a Site Icon every method gets WordPress's redirect to it (`islamicdilemma_brand_favicon_early()` on `template_redirect` at -1). While the file is missing, WordPress answers as it would without the theme.

## 1.4.9 (2026-11-05)

The content sync and the image batches move the "Updated" date only when an item's text changes. Saves in the editor move it as before. No content changed, so the release syncs nothing.

### Fixed
- Synced items showed "Updated" with the day of a sync although their text was the same. WordPress gives every `wp_update_post()` the current time, and the image batches wrote the current time too. Now a sync writes an item only when something it sets differs, and a write that leaves the title, excerpt and content as they were keeps the existing `post_modified` and `post_modified_gmt`, through a `wp_insert_post_data` filter added for that one write. The image batches no longer touch the modified date, and a restore from the Trash that needs no write puts back the dates the item had in the Trash. Saves from the editor move it as before.
- The Article and WebPage `dateModified`, and `article:modified_time`, read the same corrected date, since they come from `post_modified`.

### Added
- `_islamicdilemma_content_hash`, the hash of an item's shipped title, excerpt and content. A sync compares it to tell a change of text from a change of order, tags or status.
- A one-time repair on the first request after the upgrade (`islamicdilemma_repair_modified_dates()`, flag `islamicdilemma_dates_repaired`). It runs before the sync, and measures from the last sync by an earlier version (`legacy_sync` in the content state). An unedited item whose text matches the shipped files and whose modified date falls in or after that sync gets its date from its content file, or its published date. Appearance, Theme content lists the items it repaired. A date is written only while it still holds the value the repair read, and a database error leaves the flag unset, so the repair runs again. The list of repaired items survives that retry.
- Checks in `tests/content-sync.php` and `tests/wordpress.php` for kept dates, moved dates, the repair, editor saves and the schema.

## 1.4.8 (2026-11-05)

Search fixes. No content changed, so the release syncs nothing.

### Fixed
- Title tags ran over 60 characters on the front page and 43 pages and articles. `inc/data/seo-titles.json` now gives each a short first part of 27 characters at most, and `islamicdilemma_title_parts()` cuts any other long part at a word. Every tag keeps the form `<page> | Islamic Dilemma Is No Dilemma`, and headings keep their full titles. The front page uses the short form of the tagline, "Muslim reply to the dilemma".
- The JSON-LD graph printed an Organization node, which `.claude/SEO.md` rules out. It is gone; the author, as a Person, is now the WebSite's publisher. `tests/wordpress.php` checks that no Organization is printed and that the author publishes the site, and that the title tags it reads stay under 60 characters.

### Added
- `tests/seo-titles-test.php`, run in CI: every shipped page, article, category and tag, and the front page, gets a title tag under 60 characters.

## 1.4.7 (2026-11-05)

The parts of an article page, built into the single and page templates. No content changed, so the release syncs nothing.

### Fixed
- The "Updated" date on articles and pages repeated the publication date, since the second date block lacked its "modified" setting. It now shows the date of the last change, and only when that falls on a later day than the publication.
- At phone width a table wider than the screen could not be scrolled from the keyboard (axe: scrollable-region-focusable). Each table is now a focusable region named by its caption.

### Added
- A Key points box on the edit screen of posts and pages (`_islamicdilemma_key_points`, one point a line, at most six). The points show in a box above the text, and the speakable selectors name it. With the box empty nothing shows.
- A next step after the author box: the next article in the same category or the next page on the reading path, the article's notes (or Sources and scholarship), and the Contact page. It never links to the page it sits on.
- A reading progress bar: a thin gold bar at the top of articles and inner pages, decorative and hidden from screen readers.
- Contextual links: the first mention of a phrase in `inc/data/contextual-links.json` links to the article or page on this site that treats it. One new link a paragraph, six a page, never in headings, quotations, verse cards, tables, notes or Details blocks, and never to an address the text already links to.
- A FAQ style for Details blocks and the "Questions readers ask" pattern. The questions show on the page only; no FAQPage markup is printed, as `.claude/SEO.md` requires.
- A table style: navy header row, banded rows and the caption below.
- `tests/article-parts-test.php`, run in CI, for the links engine and the word count.

### Changed
- Pages show their reading time beside the dates, as articles do.
- The reading time and the Article `wordCount` count letters with their marks, so a transliterated word such as taḥrīf or qirāʾāt counts once.
- The theme is licensed under the GNU GPL version 3 or later (it was version 2 or later). `LICENSE` at the theme root holds the full text, and `style.css` and `docs/readme.txt` carry the new header lines.
- `.claude/skills/theme-docs/SKILL.md` gains its Licence section.

## 1.4.6 (2026-11-05)

Documentation only: no new feature, setting or content. The routines a version change sets off still run once (the error pages are rewritten, and the image scan queues theme images still at their theme address for the image batches).

### Added
- `docs/CHANGELOG.md` (this file), with every release the readme carried until now.
- `docs/SSOT.md`, the fixed facts and rules: identity, the owner decisions word for word, the search rules, the writing rules and the release checklist.
- `docs/UPGRADING.md`: how to update a live site over FTP, a note per version, and a roadmap.
- `.claude/skills/theme-docs/SKILL.md`, the documentation standard for the five base documents, and one line in `.claude/CLAUDE.md` that points to it.

### Changed
- `docs/readme.txt` is written for the site owner: what the theme does, how to install and update it over FTP, each tab of Appearance, Theme content, and a FAQ. Its changelog keeps the last three releases.
- `docs/README.md` gains the boot sequence, the hooks, filters, options and constants, the exact `.htaccess` sections with their Nginx equivalents, the upload guard, multisite behaviour and the full list of checks.

### Fixed
- The readme named Amiri among the fonts. Amiri left in 1.1.0; the credits now list the fonts the theme serves.
- The README left `inc/security/` out of the file map, the Tags setting out of the settings, and `tests/htaccess-files-test.php` and `tests/live-logs-test.php` out of the checks.

## 1.4.5 (2026-11-05)

- The web server now refuses the files that never serve a page, before WordPress runs. A live Apache 2.4 check found wp-settings.php, wp-config-sample.php, readme.html, wp-admin/install.php, PHP in wp-includes and the docs folder all answering 200.
- The theme keeps two sections in the site's .htaccess: "Block xmlrpc.php", a marker other themes share, while XML-RPC is off, and "Islamic Dilemma: block direct file access".
- The second section refuses PHP in wp-includes (the TinyMCE loader and ms-files.php stay open), wp-admin/includes and the themes folder, wp-config.php in the core folder (and one folder up when the .htaccess sits above the core folder), wp-settings.php, wp-config-sample.php, wp-admin/install.php, readme.html, .git and .claude, and the theme's tests, tools and docs folders.
- Both sections are written on an administrator's visit, at most once an hour, and taken out when another theme is activated. On a network they stay, since every site shares one .htaccess.
- Define ISLAMICDILEMMA_BLOCK_DIRECT_FILES as false in wp-config.php to leave the second one out. The rules carry the site's own folder, so a site in a subfolder is covered.
- Without mod_rewrite, an Apache 2.4 <If> on the requested file's path refuses the same files. On a live server with mod_rewrite off, 70 request paths per setup answered as expected.
- The theme folder's .htaccess refuses docs/ and every Markdown file by name, and docs/ carries a deny file of its own. The quick reference PDF in assets/downloads stays open.
- tests/htaccess-files-test.php checks the lines and runs them over the request paths, at the domain root and in a subfolder. On a live Apache 2.4 server, at the root and in /blog/, with and without mod_alias, 71 request paths per setup all answered as expected.

## 1.4.4 (2026-11-05)

- Fixes from the server logs. Old addresses that crawlers still ask for now redirect (301).
- The verse tags without separators, /tag/q-568/, q-546, q-548, q-2946 and q-5727, go to /tag/q-5-68/ and the rest. A dated address such as /2026/10/27/is-the-god-of-islam-distant/ goes to the published post with that slug, or with the slug as the theme now writes it, without "a", "an" or "the".
- Images are no longer copied into the Media Library on init, inside a visitor's request. The content sync writes the posts with the theme's own image addresses and queues them.
- A cron batch then adds at most 3 images, each started within its first 8 seconds (a copy already running cannot be stopped part-way), rewrites the post and renews its checksum, and schedules the next batch while any are left. Each waiting post carries a marker that stays until the post is finished, so a batch cut short leaves it queued.
- A post edited by hand leaves the queue untouched: the batch looks again after its sideloads and leaves a post an editor changed in the meantime, and the content is written only if it is still, byte for byte, what the batch read. An image that already has its copy costs the batch nothing.
- An image whose copy failed is tried again a day later, and each batch takes the waiting posts in a random order, so one post that cannot finish never holds up the rest. A batch that gets nothing done comes back an hour later, not a minute.
- The post's modified date moves, and the usual save hooks fire (through wp_after_insert_post), so caches hear of the change. After an update, a one-time cron scan also queues the theme's own posts that still hold an image at its theme address, which the earlier importer could leave behind.
- A post whose write failed stays queued, a post queued while a batch runs is kept, and a batch that finds the theme half uploaded is rescheduled.
- A theme caught half uploaded answers 503 with Retry-After instead of a fatal error. Every file functions.php loads is checked before any loads, and a half-written one is caught too. functions.php itself is parsed before it runs, so it cannot guard itself.
- The error log gets one line per problem every ten minutes. The login screen (by its path), AJAX, cron and WP-CLI go on.
- Visitors who are not logged in get no /wp/v2/users routes. ?author=N goes straight to the About page, before WordPress could name the account in a redirect.
- XML-RPC is off: xmlrpc.php answers 403, and the pingback header and RSD link go. Define ISLAMICDILEMMA_ALLOW_XMLRPC as true in wp-config.php to keep it.
- The theme folder carries an .htaccess that refuses every dot entry (.git, .claude and the like; .well-known stays open), any PHP file in the theme, and the tests and tools folders. Dot folders are refused without mod_alias and mod_rewrite too, by an Apache 2.4 <If>. Those two folders carry an .htaccess of their own, and their PHP scripts exit outside the command line.

## 1.4.3 (2026-11-05)

- Image alt text gets typographic apostrophes when the article sources are turned into blocks, so the WordPress serializer and tools/build/serialize_py.py write the same markup. Before, only the Python serializer converted them, and three images kept a straight apostrophe. These were the Birmingham manuscript in "None can change His words" and on the Qur'an manuscript timeline, and the Konya manuscript on "The Islamic Dilemma, answered in full".
- tools/build/check_serializer.py passes again for every stored post.

## 1.4.2 (2026-11-05)

- The homepage reads as one story. After the opening argument card come the shape of the dilemma and its missing third option, then the Bible held to the same test, then the three steps to read the case in full, then the latest Enrichment articles.
- Each homepage section opens with a line that leads on from the one before. No section was removed.
- On a network, switching theme leaves the error pages in place, since every site shares wp-content and another site may still run the theme.
- Another theme's error page is replaced only when its "safe to delete" mark sits in the file's header comment.

## 1.4.1 (2026-11-05)

- The working rules for contributors moved into the .claude folder of the repository. Nothing on the site changes, and the installable archive still leaves them out.

## 1.4.0 (2026-11-05)

- Error pages in the theme's design. On activation the theme writes php-error.php (500), db-error.php (503) and maintenance.php (503) into wp-content. Each is a standalone page with its styles inline, so it shows when WordPress cannot run.
- A fatal error from a file missing in wp-includes/, wp-admin/ or the theme, which is what a half finished update leaves, gets a 503 and a page that asks the visitor to reload in a minute or two.
- The files carry the line "Written by the Islamic Dilemma theme; safe to delete". The theme replaces copies another theme wrote and leaves any other file alone. Switching to another theme removes them.
- Appearance > Theme content has a new Error pages tab: the state of each file, an Install error pages button and the .htaccess lines for static pages for 403, 500, 502, 503 and 504. The theme writes those pages into wp-content/islamicdilemma-errors/ with the site's own addresses, and ships copies for a site at the domain root in errors/.
- The publication and update dates in the page header now use the header's light grey, which passes WCAG AA on navy.

## 1.3.0 (2026-11-05)

- Glossary entries now carry an image. A tag takes an optional entry image, chosen from the media library on its edit screen and stored as id_image.
- An entry with no image of its own uses the featured image of the newest article with that tag. Failing that, it takes a photograph shipped with the theme: Qur'an folios for Qur'an entries, codices and Bibles for biblical ones, hadith manuscripts, mosque geometry and scales for theology, and books or scrolls for people and works. The slug picks the photograph, so it stays the same.
- Topic pages open the glossary card with the image as a banner. The glossary page shows a small thumbnail beside each entry, and search and filtering work as before.
- The entry image is the topic page's og:image and its primaryImageOfPage.

## 1.2.1 (2026-11-05)

- Topic archives: the glossary entry now heads the main column, at the width of the post cards, and the sidebar starts level with it. On phones the entry, the posts and the sidebar stack in that order.
- Archive and search excerpts are set flush left with no automatic hyphenation. Cards in a list sit 16px apart, the gap the list sets, instead of 34px.

## 1.2.0 (2026-11-05)

- New article: "Is there a Christian dilemma? A test of method". It sets Hebrews 8:13 against Exodus 31:16–17, takes Matthew 2:23, Marcion and the Pseudo-Clementines, and says plainly that parity is no proof.
- Affirm and reinterpret: a section on Daniel 9 rereading Jeremiah's seventy years and on 1QpHab column 7, and a section on the seal of the prophets (33:40) against later claimants. The dilemma's two parts are now called its two claims.
- Judge by it, uphold it: Q 5:47 read with Q 3:85, and the rebuke of Q 2:85.
- Where is the Injil?: the reports of Waraqa (Bukhārī 3), the Negus and the Torah on the cushion (Abū Dāwūd 4449), and a note that the reply built on 7:156 is weak.
- Classical scholars on taḥrīf: Ibn ʿAbbās in Bukhārī 7363, read beside the majority view.
- FAQ: one answer reworded.
- Structured data: the author Person carries url and sameAs https://menj.bio, and every WebPage, Article and BlogPosting names that Person as author.

## 1.1.0 (2026-11-02)

- Author identity: author.json in the theme drives the byline, the author box after every article, the full profile on the About page (#author) and the author structured data. Nothing shows until a name is set.
- Structured data (one JSON-LD graph per page): WebSite, Person, WebPage/AboutPage/ProfilePage/CollectionPage, Article and BlogPosting, BreadcrumbList, ImageObject with credit and licence, and speakable sections. Only types Google Search supports; no Organization.
- Unique meta descriptions, Open Graph and Twitter cards, rel=author, canonical links on archives, noindex on search results, robots.txt rules, and /llms.txt for AI assistants. Stands down when an SEO plugin is active.
- Author archives redirect to the About page; usernames are kept out of the sitemap and feeds.
- New Sitemap page (HTML), linked in the footer. "Read more" links replaced with descriptive anchors.
- Reading text is justified, with hyphenation. An "Updated" date appears when an article changes.
- New articles: the qirāʾāt and the Qur'an's preservation; Q 15:9 and 6:115; Jesus' claims in the Gospels; "Son of God" and Q 5:116; Q 4:157 and the crucifixion; what the New Testament manuscripts can and cannot show. New page: Talking with Christians about the Islamic Dilemma.
- Fonts, all self-hosted WOFF2, unsubset: Sabon Next LT for reading text (Literata for missing transliteration letters); SBL BibLit, Greek and Hebrew for Bible quotations; KFGQPC Hafs Uthmanic Script for Qur'anic Arabic; Noto Naskh Arabic for hadith; Arslan Wessam for other Arabic. Amiri removed.
- Block quotations are styled as Bible quotations only when they quote the Bible; other sources use a new Source quotation style.
- Qur'an quotations are now in the Uthmani script, verified word for word.
- Companion-book support: book.json drives a Book page and per-chapter notes; hidden until a title is set.
- Site title: "Islamic Dilemma Is No Dilemma". In the hero, "false" is set in rubric red.
- Shahada block (islamicdilemma/shahada): the testimony of faith in the Uthmani script, in a navy panel with a double gold frame, star corners and a geometric pattern. Six closing lines to choose from. Placed only on Why Islam, the invitation, the testimonies, sin and repentance, Paul, the Muslim response and "Did Jesus claim to be God?".
- New pages: Christians who became Muslim (eight accounts, with portraits) and More errors in the case for the dilemma. New articles: the letters' deity texts; "a human book full of errors".
- Portraits: a new ::portrait marker; graded 4:5 photos with a gold frame. Every photo now has rounded corners, a gold hairline and a soft shadow.
- Brandmark and icons (assets/brand): the owner's raised fist, with the nail mark in rubric, on a parchment disc inside a gold eight-pointed star on navy. Favicon (SVG, ICO 16–48, PNG 96), Apple touch icon, 192/512 and maskable icons, and a web manifest. A Site Icon set in WordPress takes precedence.
- Custom login screen: brandmark and site title, the basmala in the Uthmani script, a parchment and geometric ground, a rounded card with pill fields and button, and gold and rubric notices.
- The study Reconsidering the "Islamic Dilemma" (2026) is worked into the site within its existing structure.
- Eight new articles cover classical scholarship on taḥrīf, which Bible, the scrolls of Abraham and Moses, the Hebrew Bible before the Masoretic text, the setting of the confirmation verses, the proof-texts, the argument's two standards, and Q 3:84 with its neighbours.
- New sections sit on the Islamic Dilemma page, the Muslim response, Paul, Q 5:48, the manuscripts article and Resources. The authors and platforms the study names are now named.
- Tables in articles (markdown tables in the authoring format). Post dates accept a time ("date: 2026-10-30 00:30").
- Transliteration marks ʿ and ʾ now come from SBL BibLit instead of Literata, so they sit tight in Sabon text.
- Reader tools: a FAQ, ten honest questions for Christians, a side-by-side table of Jesus in the Gospels and the Qur'an, a manuscript timeline, a filterable glossary and reading list, a verse index, a page on how Christians answer, a quick-reference PDF and a contact form. The contact form uses a hidden trap field, a signed timestamp and a rate limit. The glossary and reading list are seed content in content/*.json.
- Writing style: all site text follows the writing rules in .claude/skills/anti-ai-writing-style/SKILL.md in the repository. tools/style/lint.py checks the authoring files and the rendered pages.
- Resources: al-Maktabah al-Shāmilah, al-Durar al-Saniyyah, Daily Hadith Online and Aḥmad ʿAlī al-Imām's Variant Readings of the Qur'an.

## 1.0.1 (2026-11-02)

- Content: new page "Errors in the case for the dilemma"; hadith footnotes carry collection numbers; tafsir citations corrected after verification.
- URL slugs drop the articles "a", "an" and "the"; tag slugs follow the same rule.
- Sync: every content file is watched for changes, including the manifest.
- Sync: hand edits to settings (status, slug, date, order, parent, template, comments, categories, tags, featured image) now count as edits and are kept.
- Sync: removing non-theme content on first activation stays on by default, with a setting under Appearance → Theme content to switch it off.
- Images in content are added to the Media Library on import, so WordPress serves responsive sizes; phones get a smaller hero photo.
- Search overlay: closing is safe under rapid repeated input.
