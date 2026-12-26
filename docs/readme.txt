=== Islamic Dilemma ===
Contributors: islamicdilemma
Requires at least: 6.7
Tested up to: 7.1
Requires PHP: 8.4
Stable tag: 1.13.0
Version: 1.13.0
License: GNU General Public License v3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html
Template: twentytwentyfive

Child theme of Twenty Twenty-Five for islamicdilemma.info.

== Description ==

This theme runs islamicdilemma.info, a Muslim reply to the "Islamic Dilemma" argument. It carries the whole site with it: the pages, the Enrichment articles, the glossary, the reading list and the reader tools.

Activation adds the pages and articles. WordPress checks for later changes in the background. Your edits stay in place.

The design is light only, in midnight navy, antique gold and parchment. Every font ships inside the theme, so nothing is fetched from Google or any other server.

== Installation ==

Twenty Twenty-Five must be installed first (Appearance, Themes). It comes with WordPress and need not be active.

With the WordPress uploader:

1. Go to Appearance, Themes, Add New, Upload Theme.
2. Choose islamicdilemma.zip and press Install Now.
3. Press Activate.

With FTP:

1. Turn on hidden files in your FTP program first. In FileZilla it is Server, Force showing hidden files. The theme has files whose names start with a dot (.htaccess) and they must go up too.
2. Upload the islamicdilemma folder into wp-content/themes under a temporary name, such as islamicdilemma-new. Send its .htaccess files first: the one at the top of the folder, then those in docs, tests and tools. On Apache their rules then apply to each file as it arrives, so the files they refuse on the live site are refused in the new folder too. Styles, scripts, fonts and images stay public, as they are on the live site. Nginx reads no .htaccess; there the server block rules do this work.
3. When every file is up, rename the old folder (if there is one) to islamicdilemma-old, then at once rename islamicdilemma-new to islamicdilemma. Do the two renames one straight after the other, at a quiet hour, with Appearance, Themes closed. A page asked for in the moment between them finds no theme and shows an error, and if WordPress opens that screen while the folder is missing, it switches the site to another theme. Delete islamicdilemma-old once the site looks right.
4. Activate the theme under Appearance, Themes if it is not active yet.

The folder must be called islamicdilemma, all lower case.

Uploading into the live folder file by file is riskier. While one of the theme's PHP files is missing or half written, visitors see a short "Back shortly" page instead of an error.

That page covers only those PHP files. functions.php itself, the templates, the stylesheets, the images and the content files are not checked, and while one of them is missing or cut off a page can look broken or show an error. The temporary folder and the rename avoid all of it.

Never upload WordPress itself (wp-admin, wp-includes and the files beside them) to a live folder that has no wp-config.php. In that state the WordPress installer answers anyone who finds it. Put wp-config.php in place first, or upload WordPress to a folder the web server does not serve (one outside public_html), then move it into place, as above.

== What happens on the first activation ==

The theme adds every page and article it carries, with their categories and tags. It sets Home as the front page and Enrichment as the page for articles.

It also changes a few site settings: the site title and tagline, 10 posts per page, and readable addresses (pretty permalinks) if they are off.

The theme keeps existing posts, pages and tags by default. The two cleanup settings are under Appearance, Theme content, Settings. An update keeps choices you saved in an earlier version.

A notice on the dashboard says what was added and what went to the Trash. Images are copied into the Media Library a few at a time in the background, so the first visits stay fast.

== Updating ==

Upload the new version in the same way as above. You need not press anything afterwards.

WordPress schedules a background check on the next page load. You can also use Sync now under Appearance, Theme content. New articles are added and unedited ones take the new text. An article the theme no longer carries goes to the Trash, unless you edited it.

Anything you changed by hand stays as you left it. That covers the text and the settings of an article: its author, address, date, status, categories, tags and featured image.

If you turn on tag cleanup, each successful sync permanently deletes tags outside the theme from all posts. Check the dry run under Appearance, Theme content before you sync.

UPGRADING.md in the theme's docs folder has a note for each version and says what is planned next.

== Settings ==

Everything is under Appearance, Theme content. The screen has five tabs.

= Content =

A list of every page and article the theme carries, with its state. An item matches the theme, has a newer version waiting, or is not imported yet. Or you edited it, or deleted it, and the theme leaves it alone.

Sync now brings the site up to date at once. To throw away your edits to an item and take the theme's version, tick it and press "Restore the theme version of the selected items".

Some items show an "Updated" date that an image batch set, although nobody changed them. The button "Reset Updated dates set by image batches" puts their published date back. It skips every item you edited and every item whose text differs from the theme, and it lists what it changed. Press it once.

= Settings =

First activation can move other posts and pages to the Trash after the theme imports its own content. This setting starts off and applies only to the first import.

Tag cleanup starts off. Turning it on permanently removes other tags from the entire site on each sync.

= Academic =

The abstract box, the citations and the end mark.

Abstract box: the look (eight to choose from), corner radius, a small lift on hover, schema.org JSON-LD and its type, and five optional colours. Empty colours follow the theme palette. Place a box with the [abstract] shortcode or the Abstract box block.

Citations: a "Cite this page" box under each article, in twenty styles with a copy button and downloads (BibTeX, RIS, EndNote, CSL-JSON, CFF, Dublin Core). Choose where it goes, which styles are offered and which comes first, the author name, how many names come before "et al.", the pages that get none, and the Google Scholar tags in the page head. The reader's browser makes the copy and the downloads; nothing is sent anywhere. Place a box by hand with [cite] or the Citation box block; [cite mode="inline"] prints a short reference such as (Juferi, 2026).

End mark: a small ornament that closes the article. Choose the symbol or a picture, where it stands (end of the last paragraph, before the Notes, or at the end), the pages that get none, and whether phones see it. A page can switch it off in the End mark box beside the editor, or place it with [endmark] or the End mark block.

= Reading =

The read more gate. A long post shows its opening, fades the rest and offers a Read Full Article button. Choose posts or pages, every screen or phones only, the height shown, the fewest words (350 by default), the button text, the fade height and corner radius, a colour scheme (Automatic, Light, Dark or Custom), and the categories, tags and posts that are never folded. The whole text stays in the HTML for search engines, and the article shows in full without JavaScript and when printing.

If the Abstract Box, CitePress or Endmark plugin is active, the theme leaves that part to the plugin.

= Error pages =

When WordPress cannot run (during an update, after a PHP fault, or with the database down) it shows three pages from wp-content. The theme writes them in its own design. This tab shows each page's state and has an Install error pages button.

The tab also gives the lines to add to the site's .htaccess for the errors the web server answers itself. Copy them from the tab, since they carry your site's real addresses.

== Frequently Asked Questions ==

= How do I add key points to an article? =

Open the article or page and find the Key points box beside the editor. Type one point a line, up to six, and update. They show in a box above the text. Leave the box empty and no box shows; the short description under the title already sums up the article.

= Can I add questions and answers to an article? =

Yes. Insert the "Questions readers ask" pattern, or give a Details block the FAQ style. The questions show on the page as they are. The theme adds no FAQ markup for search engines: the site's search rules leave that type out.

= Will an update overwrite what I wrote? =

No. An article you edited keeps your text, and one you deleted is never put back. Articles you write yourself keep their text; only the Tags setting reaches them, by deleting tags the theme does not carry.

= Where did my old posts go? =

If cleanup was on during the first import, look under Posts, Trash or Pages, Trash. You can usually restore items within 30 days.

= I see "Back shortly" on the site. =

The theme is incomplete on the server, usually because an upload is still running or stopped part-way. Upload the missing files, or the whole folder again. The login screen keeps working while this shows, unless the file missing or broken is functions.php itself.

= The Book page says "not found". =

It stays hidden until the book's title is filled in, in book.json in the theme folder. Nothing else changes until then.

= I use an SEO plugin. =

With Yoast, AIOSEO, SEOPress or The SEO Framework active, the theme leaves the search tags and structured data to the plugin.

Rank Math is the exception. It still prints the tags, but the theme hands it the short title for each page, the description from its excerpt and the share image, and it puts the theme's structured data in place of Rank Math's. A title or description you type into Rank Math's box on a page still wins.

= My host runs Nginx. =

The theme writes its .htaccess rules only on Apache. On Nginx, give your host the rules in UPGRADING.md (in the theme's docs folder, under "To 1.4.5") to add to the server settings.

= My site is in a subfolder. Where does the browser icon go? =

Browsers ask for /favicon.ico at the top of the domain, such as example.com/favicon.ico, even when the site lives in example.com/blog/. WordPress never sees that request, so put a copy of the theme's favicon.ico in the domain root folder. The icon tags in each page cover the pages either way. If you have set a Site Icon, put that icon there, converted to an ICO file named favicon.ico, instead.

== Upgrade Notice ==

= 1.13.0 =
One new article on the blasphemy charge. Upload the theme and open any admin page.

= 1.12.0 =
The header, footer, tables, citation box and printed articles have a new design. Upload the whole folder. Your content is not changed.

= 1.11.0 =
The home page, article lists and glossary have a new design. Upload the whole folder. Your content is not changed.

= 1.10.0 =
Articles have a new reading layout. Upload the whole folder. Your content is not changed.

= 1.9.0 =
Footnotes, notes and links have a new design. Upload the whole folder. Your content is not changed.

= 1.8.0 =
Upload the theme and open any admin page. All 37 articles update by themselves with a pullquote each; clear any page cache afterwards.

= 1.7.7 =
Upload the theme and clear any page cache. The homepage stops repeating the external readings, which stay on the Enrichment page.

= 1.7.6 =
Upload the theme and open any admin page. Three pages and two articles update by themselves; clear any page cache afterwards.

= 1.7.5 =
Upload the theme and clear any page cache. Current pages show the same On this page list as in 1.7.4.

= 1.7.4 =
Upload the theme and clear any page cache. The On this page list no longer shows the sidebar box titles.

= 1.7.3 =
Upload the theme and clear any page cache. The hero title and excerpt line up with the breadcrumb and byline.

= 1.7.2 =
Upload the whole theme. Post tags are now lower case and shared between posts, and a deleted theme tag returns to its posts on the next sync.

= 1.7.1 =
The Read Full Article button now uses the theme's colours and shape unless you chose another scheme.

= 1.7.0 =
Long posts now fold behind a Read Full Article button by default. Switch it off under Appearance, Theme content, Reading. Upload the whole folder.

= 1.6.2 =
The theme now needs PHP 8.4 or later. Upload the whole folder. Check both cleanup settings and leave them off to keep your content. If your host runs scheduled tasks separately, check that WordPress cron is running.

= 1.6.1 =
Bible reference links are stricter and have fuller names for screen readers.

= 1.6.0 =
Upload the whole theme folder. A "Cite this page" box now appears under each article by default; switch it off under Appearance, Theme content, Academic. If you run the Abstract Box, CitePress or Endmark plugin, the theme leaves that part to the plugin.

= 1.5.1 =
Upload the whole theme folder. Nothing else to do. Cited Bible verses link to thebible.exposed from the next page load.

= 1.5.0 =
Upload the whole theme folder. If Rank Math is active, set the Site Title under Settings, General to "Islamic Dilemma Is No Dilemma", because every title tag ends with it. The four rewritten pages update on the next page load unless you edited them.

= 1.4.20 =
Upload the whole theme folder. Nothing else to do. The Sīrah article takes its new link on the next page load unless you edited it.

= 1.4.19 =
Upload the whole theme folder. Nothing else to do. The two new articles are added on the next page load.

= 1.4.18 =
Upload the whole theme folder. Nothing else to do. Under Appearance, Theme content, the Content tab now shows what the next sync would do and what the last ones did.

= 1.4.17 =
Upload the whole theme folder. Nothing else to do. The sources article takes its revised notes on the next page load unless you edited it.

= 1.4.16 =
Upload the whole theme folder. Nothing else to do. Three new Enrichment articles and one article with new notes arrive on the next page load.

= 1.4.15 =
Upload the whole theme folder. Nothing else to do. Clear any page cache so the admin screen loads its new stylesheet.

= 1.4.14 =
Upload the whole theme folder. Nothing else to do. The sources article takes the new text on the next page load unless you edited it.

= 1.4.13 =
Upload the whole theme folder. Nothing else to do. Clear any page cache so visitors fetch the new stylesheet.

= 1.4.12 =
Upload the whole theme folder. Nothing else to do. Clear any page cache so phones fetch the new stylesheet.

= 1.4.11 =
Upload the whole theme folder. Then, under Appearance, Theme content, press "Reset Updated dates set by image batches" once. On a site in a subfolder, also put a copy of assets/brand/favicon.ico in the domain root folder (or, with a Site Icon set, that icon converted to an ICO file named favicon.ico).

= 1.4.10 =
Nothing to do. The first admin page writes the error pages again with the icon.

= 1.4.9 =
Nothing to do. A theme update now moves the "Updated" line only when it changes the text of an article or page. On the first page load after the update, items whose date came only from a theme update get their published date back.

= 1.4.8 =
Nothing to do. Title tags now stay under 60 characters, and the structured data names the author as the site's publisher.

= 1.4.7 =
Nothing to do. Articles and pages gain a key points box, a reading progress bar, links to related pages in the running text and a next step at the foot. The theme is now under the GNU GPL version 3 or later.

= 1.4.6 =
Documentation only: no new feature or content. As after any update, the error pages are rewritten once.

== Changelog ==

= 1.13.0 =
* New article: Why was Jesus accused of blasphemy? The article on whether Jesus claimed to be God now links to it.

= 1.12.0 =
* A running head on articles, new header, footer, table and citation styles, and a clean layout for printing.

= 1.11.0 =
* A journal design for the home page, article lists and glossary, with letter dividers in the glossary.

= 1.10.0 =
* A new article layout: larger reading text, a drop cap, numbered sections and a new design for quotations.

= 1.9.0 =
* New footnote numbers, a note preview beside the text, a redesigned notes list, link styles that show where a link goes and labels for checked and unchecked sources.

= 1.8.0 =
* Pullquotes: a sentence from the article set large in a framed card, with gold quotation marks at two corners. Every article now carries at least one.

= 1.7.7 =
* "Perspectives from other writers" appears on the Enrichment page only. The homepage no longer repeats it.

= 1.7.6 =
* The page on the argument is titled "What is the Islamic Dilemma?" and opens with the answer. Two FAQ questions are reworded, and the word-by-word article names the Islamic Dilemma in its title.

= 1.7.5 =
* The On this page list leaves out every heading inside a sidebar box, not only the box titles, and keeps a section whose class only looks like a box title.

= 1.7.4 =
* The On this page list shows only the sections of the page. It no longer lists the sidebar boxes, such as Margin notes and Read next.

= 1.7.3 =
* The hero title and excerpt start at the same left edge as the breadcrumb and byline on every post and page.

= 1.7.2 =
* Post tags are lower case, at most six to a post, and shared between posts. A deleted theme tag is recreated and given back to its posts. The article title lines up with the byline.

= 1.7.1 =
* The read more gate has a Theme colour scheme, now the default: the theme's gold pill button on a paper fade.

= 1.7.0 =
* A read more gate: a long post shows its opening, fades the rest and offers a Read Full Article button. The whole text stays in the HTML for search engines, and the full article shows without JavaScript and when printing. Set it on the new Reading tab. On by default for posts of 350 words or more.

= 1.6.2 =
* The theme needs PHP 8.4 or later.
* The theme keeps existing posts, pages and tags by default. It preserves the WordPress author and checks updates in the background.
* The glossary accepts Arabic searches. The hidden book stays out of search and sitemaps.
* Article links, page numbers in search metadata, Enrichment titles, repeated notes and two editor previews have been corrected.
* Enrichment and the homepage gain featured research, category picks and four attributed external readings. The homepage sections share one gap.

= 1.6.1 =
* Bible reference links: the end of a range is checked like the start ("John 3:16-999" is not linked), "1 John 9:1" no longer links as "John 9:1", a bare verse after "Mark 14:1-16:8" links to chapter 16, every link has a full accessible name, and the underline stays in print.

= 1.6.0 =
* Three of the owner's plugins built in: an abstract box ([abstract] or the Abstract box block), a Cite this page box in twenty styles with copy and download buttons ([cite] or the Citation box block, and Google Scholar tags), and the end mark ([endmark] or the End mark block, with a switch on each page). A new Academic tab holds their settings.

= 1.5.1 =
* A cited Bible verse, such as John 3:16 or Mark 3:21, 31-35, links to that verse in the reader at thebible.exposed. Qur'an references, Arabic text, headings and verse cards are not linked.

= 1.5.0 =
* With Rank Math active, the title tags, descriptions, share image and structured data now come from the theme, as they do without it.
* The Home page has a description of its own.
* The argument page opens with what the Islamic Dilemma is, and the full reply opens with its answer from Q 5:48.
* Shorter search titles and descriptions for the argument page, the full reply and the FAQ, and two FAQ questions asked the way readers search for them.

= 1.4.20 =
* The Sīrah article links its John 15 reference to the verse on thebible.exposed.

= 1.4.19 =
* Two new replies under Replies and Rejoinders: one reads the commentaries of al-Ṭabarī, al-Rāzī, al-Bayḍāwī and al-Qurṭubī on Q 5:48 and 66:12 to the end, and one reads the Sīrah passages on the Torah in full. Their Arabic was checked against the Shamela texts and their hadith gradings against dorar.net. Ibn Isḥāq and Sīrah join the glossary.

= 1.4.18 =
* A newer article can replace an older one. The old address redirects to the new one, the old article leaves lists, search, feeds, the sitemap and llms.txt, and the sync moves it to the Trash unless you edited it. A renamed item keeps its post and its old address redirects. Theme content shows a dry run, a log of the last 100 changes, and a side-by-side comparison of your copy with the theme's before you restore. Nothing the theme did not write is touched, and the theme never deletes.

= 1.4.17 =
* The sources article for written change records a second check against shamela.ws. About twenty items that were marked Not checked now cite the volume and page of the Arabic text, and the grading notes say they were not looked up on dorar.net.

= 1.4.16 =
* Three new articles on the canon: Four lists, four regions; The Old Testament before the Qur'an; and When the Qur'an says "what is with you", which list does it mean? Samuel Davidson's history of the canon (1877) joins the reading list and the credits. The article on the Hebrew Bible before the Masoretic Text cites Tov for the Samuel and Jeremiah scrolls.

= 1.4.15 =
* The Theme content screen has a header with the version, tabs with icons, cards, toggle switches for its two settings, and a footer. It works at 782 and 375 pixels. The settings and what they do are unchanged.

= 1.4.14 =
* The sources article refers to the material and no longer names a person. Every verse, hadith, tafsir entry and Shamela check stays.

= 1.4.13 =
* Accessibility audit (WCAG 2.2 AA). The skip link now shows when it takes keyboard focus, a long word in a title or a wide code block stays inside its column, tables get unique names, an empty table header gets a hidden name, and the two author boxes on the About page have different names.

= 1.4.12 =
* Mobile-first audit. A long title in the breadcrumb no longer makes a phone scroll sideways, the filter box on the tool pages stops covering the screen, links are easier to tap, and the pages stop jumping while the fonts load.

= 1.4.11 =
* A button under Appearance, Theme content puts the published date back on items that show "Updated" only because of an image batch. It leaves edited items alone and lists what it changed.
* The readme says where the browser icon goes on a site in a subfolder: a copy of favicon.ico in the domain root.

= 1.1.0 =
* Author identity: author.json in the theme drives the byline, the author box after every article, the full profile on the About page (#author) and the author structured data. Nothing shows until a name is set.
* Structured data (one JSON-LD graph per page): WebSite, Person, WebPage/AboutPage/ProfilePage/CollectionPage, Article and BlogPosting, BreadcrumbList, ImageObject with credit and licence, and speakable sections. Only types Google Search supports; no Organization.
* Unique meta descriptions, Open Graph and Twitter cards, rel=author, canonical links on archives, noindex on search results, robots.txt rules, and /llms.txt for AI assistants. Stands down when an SEO plugin is active.
* Author archives redirect to the About page; usernames are kept out of the sitemap and feeds.
* New Sitemap page (HTML), linked in the footer. "Read more" links replaced with descriptive anchors.
* Reading text is justified, with hyphenation. An "Updated" date appears when an article changes.
* New articles: the qirāʾāt and the Qur'an's preservation; Q 15:9 and 6:115; Jesus' claims in the Gospels; "Son of God" and Q 5:116; Q 4:157 and the crucifixion; what the New Testament manuscripts can and cannot show. New page: Talking with Christians about the Islamic Dilemma.
* Fonts, all self-hosted WOFF2, unsubset: Sabon Next LT for reading text (Literata for missing transliteration letters); SBL BibLit, Greek and Hebrew for Bible quotations; KFGQPC Hafs Uthmanic Script for Qur'anic Arabic; Noto Naskh Arabic for hadith; Arslan Wessam for other Arabic. Amiri removed.
* Block quotations are styled as Bible quotations only when they quote the Bible; other sources use a new Source quotation style.
* Qur'an quotations are now in the Uthmani script, verified word for word.
* Companion-book support: book.json drives a Book page and per-chapter notes; hidden until a title is set.
* Site title: "Islamic Dilemma Is No Dilemma". In the hero, "false" is set in rubric red.
* Shahada block (islamicdilemma/shahada): the testimony of faith in the Uthmani script, in a navy panel with a double gold frame, star corners and a geometric pattern. Six closing lines to choose from. Placed only on Why Islam, the invitation, the testimonies, sin and repentance, Paul, the Muslim response and "Did Jesus claim to be God?".
* New pages: Christians who became Muslim (eight accounts, with portraits) and More errors in the case for the dilemma. New articles: the letters' deity texts; "a human book full of errors".
* Portraits: a new ::portrait marker; graded 4:5 photos with a gold frame. Every photo now has rounded corners, a gold hairline and a soft shadow.
* Brandmark and icons (assets/brand): the owner's raised fist, with the nail mark in rubric, on a parchment disc inside a gold eight-pointed star on navy. Favicon (SVG, ICO 16–48, PNG 96), Apple touch icon, 192/512 and maskable icons, and a web manifest. A Site Icon set in WordPress takes precedence.
* Custom login screen: brandmark and site title, the basmala in the Uthmani script, a parchment and geometric ground, a rounded card with pill fields and button, and gold and rubric notices.
* The study Reconsidering the "Islamic Dilemma" (2026) is worked into the site within its existing structure.
* Eight new articles cover classical scholarship on taḥrīf, which Bible, the scrolls of Abraham and Moses, the Hebrew Bible before the Masoretic text, the setting of the confirmation verses, the proof-texts, the argument's two standards, and Q 3:84 with its neighbours.
* New sections sit on the Islamic Dilemma page, the Muslim response, Paul, Q 5:48, the manuscripts article and Resources. The authors and platforms the study names are now named.
* Tables in articles (markdown tables in the authoring format). Post dates accept a time ("date: 2026-10-30 00:30").
* Transliteration marks ʿ and ʾ now come from SBL BibLit instead of Literata, so they sit tight in Sabon text.
* Reader tools: a FAQ, ten honest questions for Christians, a side-by-side table of Jesus in the Gospels and the Qur'an, a manuscript timeline, a filterable glossary and reading list, a verse index, a page on how Christians answer, a quick-reference PDF and a contact form. The contact form uses a hidden trap field, a signed timestamp and a rate limit. The glossary and reading list are seed content in content/*.json.
* 404 page: a custom page that returns a real 404 status and noindex, with search, links to every main page and the four latest articles, and a note on reporting a broken link.
* Structured data: schema.org markup now covers every kind of content the theme prints (quotations, verse cards, citations, tables, lists, images, sections, the FAQ, glossary, reading list, timeline, testimonies, contact page, header, footer and navigation, search results and archives). tools/verify/schema_check.py checks every page against the live schema.org vocabulary.
* Writing style: all site text follows docs/anti-ai-writing-style.md. tools/style/lint.py checks the authoring files and the rendered pages.
* Resources: al-Maktabah al-Shāmilah, al-Durar al-Saniyyah, Daily Hadith Online and Aḥmad ʿAlī al-Imām's Variant Readings of the Qur'an.

= 1.4.10 =
* The browser icon set gains a 32px icon, and the icons show in the admin as well as on the site and the login screen.
* The site answers /favicon.ico with less traffic: a browser that already holds the icon gets a short "not changed" answer. The error pages show the icon in the tab.

= 1.4.9 =
* A theme update moves the "Updated" line under the title only when it changes the words: the title, the summary or the text. A picture moved into the Media Library keeps the old date too. Your own saves in the editor move it as before.
* A one-time repair gives the published date back to items that carried the day of the last theme update. Anything you edited yourself keeps its date.

= 1.4.8 =
* Every title tag stays under 60 characters. Long titles take a short form in the browser tab and in search results only; the headings on the pages are unchanged.
* The structured data names the author, not an organisation, as the site's publisher.

= 1.4.7 =
* The "Updated" date shows the date of the last change, and only when it falls on a later day than the publication. Until now it repeated the publication date.
* A Key points box on the edit screen fills a box above the article. A next step after the author box offers the next article, the notes and the Contact page.
* A thin gold bar at the top fills as you read. The first mention of a subject another page treats links to that page.
* Pages show their reading time, which now counts transliterated words such as taḥrīf once. Wide tables scroll from the keyboard on a phone, and Details blocks take a new FAQ style.
* The theme is now under the GNU GPL version 3 or later, with the full text in LICENSE.

= 1.4.6 =
* Documentation only. A changelog, a single source of truth and upgrade notes join the readme and the README in the docs folder. The readme now speaks to the site owner, and the fonts it lists are the ones the theme serves.

The full history is in CHANGELOG.md in the theme's docs folder.

== Copyright ==

Islamic Dilemma WordPress theme, Copyright 2026 islamicdilemma.info. Distributed under the terms of the GNU GPL version 3 or later. The full text is in the LICENSE file.

Fonts:
* Marcellus, Literata, IBM Plex Sans and Noto Naskh Arabic, under the SIL Open Font License 1.1.
* KFGQPC HAFS Uthmanic Script, under the licence of the King Fahd Glorious Qur'an Printing Complex.
* Arslan Wessam, a free font by Arslan (Dev-Point).
* Sabon Next LT, under the site owner's licence from Monotype.
* SBL BibLit, SBL Greek and SBL Hebrew, under the licence of the Society of Biblical Literature.

Photographs: Pexels License, public domain images from Wikimedia Commons, and portraits and the author photo supplied by the site owner. Every image is listed with its source in CREDITS.md.
