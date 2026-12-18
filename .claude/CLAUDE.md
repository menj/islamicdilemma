# Working on this repository

Read `.claude/FARUQI.md` first. It sets out the Faruqian core, al-tawḥīd as Ismāʿīl Rājī al-Fārūqī expounded it in *Al Tawhid: Its Implications for Thought and Life*, which runs through the themes and content of this site and its eight sister sites. Do not deviate from it.

Also read `.claude/SEO.md` and apply it to every page, template, article and design change. The owner asked for these rules, from Google's SEO Starter Guide and its list of supported structured data, to apply at all times.

## Owner decisions

- The site's author is Mohd Elfie Nieshaem Juferi (author.json). The paper *Reconsidering the "Islamic Dilemma"* (2026) is the site's backbone.
- People, publications and organisations named in that paper may be named on the site as the paper names them. Do not name others who present the argument.
- Keep the existing site structure: navigation, pages, their order and their existing sections stay. The paper is worked in through new enrichment articles in the existing categories and through added sections and citations within existing pages, never by restructuring them.

## Writing style

Read `.claude/skills/anti-ai-writing-style/SKILL.md` (the `anti-ai-writing-style` skill) and apply it to all English text on the site: pages, articles, theme strings, README and changelog. The owner asked for strict enforcement. In short: no contractions (possessives and direct quotations are exempt), no em dashes, none of the banned words, phrases or transitions, no negative parallelisms, short paragraphs (one or two sentences, three at most), sentence-case headings, no bold lead-in bullets, no padding triads. Run `python3 tools/style/lint.py` before committing; it must report no violations.

- Photographs come only from Wikimedia Commons, Pexels and Pixabay, plus the owner's own supplied images. API keys for these services are never written into code or committed; read them from the environment.
- Qur'an English translations are A. Yusuf Ali's (1934–37 original wording). Do not substitute another translation or the site's own wording. Quote his exact words; run `python3 -I tools/verify/yusufali.py . report` to compare verse cards with his text. His translation is verbatim: change punctuation only, and say so in `docs/CREDITS.md`. One exception, by the owner's decision: write "God" wherever his text has "Allah" (in prose, quotations and verse cards alike); the verifiers apply this substitution.
- Grammar quoted from the Quranic Arabic Corpus is pulled with `python3 -I tools/verify/corpus_morphology.py . fetch <sura:verse> ...` into `tools/verify/corpus-morphology.json`, and `show <sura:verse>` prints a verse's tags. The Corpus's "Java API" is a text-only library; the tags come from its word-by-word pages.
- Images are AVIF or WebP only. Convert anything else with `tools/images/convert.py` before it is committed.
- New or changed posts can be built without a running WordPress: `python3 tools/build/build_content.py refresh . <post-slug> ...` writes the post JSON, `terms.json`, the manifest and its checksums. `python3 tools/build/check_serializer.py` proves the serializer against every stored post. Pages (columns, patterns) still go through `serialize.js`.

Keep the five base documents to `.claude/skills/theme-docs/SKILL.md` whenever a change affects what they describe.


## Mandatory content quality remediation

Apply [CONTENT-QUALITY.yaml](CONTENT-QUALITY.yaml) v2.0.0 to every content audit, creation and revision. Assess CQ-01 through CQ-40 and run the mandatory five-step pass. Preserve authorship, theology, quotations and verified facts under the applicable conservative profile. Compare source and generated JSON against the original. Record missing evidence as unverified. Style checks are subordinate to semantic integrity. Never fabricate evidence or human review. Publication requires documented actual human approval and explicit authorisation; automated checks do not substitute for either.
