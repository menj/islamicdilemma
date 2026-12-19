"""Build the theme's JSON content files.

Step 1 (trees):   python3 build_content.py trees <trees-dir>
Step 2 (serialize with WordPress): node serialize.js <trees-dir> <markup-dir>
Step 3 (json):    python3 build_content.py json <markup-dir> <theme-dir>

Without a WordPress editor (posts only, core blocks only), regenerate chosen posts in place:
                  python3 build_content.py refresh <theme-dir> <post-slug> [<post-slug> ...]
"""
import json
import sys
from pathlib import Path

sys.path.insert(0, str(Path(__file__).parent))
import article

HERE = Path(__file__).parent
CONTENT = HERE / "content"

CATEGORIES = [
    {"slug": "quranic-studies", "name": "Qur'anic Studies",
     "description": "Close readings of the Qur'anic passages cited in the Islamic Dilemma debate, in Arabic, in context and with the classical commentaries."},
    {"slug": "biblical-texts", "name": "Biblical Texts",
     "description": "The Gospel, the New Testament and the history of the biblical text, read with Christian scholarship."},
    {"slug": "replies-and-rejoinders", "name": "Replies and Rejoinders",
     "description": "Answers to the follow-up claims made alongside the Islamic Dilemma, about Islam, sin, salvation and the nature of God."},
]
CAT_BY_NAME = {c["name"]: c["slug"] for c in CATEGORIES}

# A tag whose name matches an entry in term-entries.json keeps that entry's slug (the full name of a person
# can differ from the short slug in its URL).
ENTRY_SLUG = {e["name"].lower(): e["slug"] for e in json.loads((CONTENT / "term-entries.json").read_text(encoding="utf-8"))}

# Articles are dropped from URL slugs.
STOPWORDS = {"a", "an", "the"}


def slugify(name):
    import re, unicodedata
    plain = unicodedata.normalize("NFKD", name).encode("ascii", "ignore").decode().lower().replace("'", "")
    words = [w for w in re.split(r"[^a-z0-9]+", plain) if w and w not in STOPWORDS]
    return "-".join(words)

# Pages whose content comes from their template, not from an article file.
STATIC_PAGES = [
    {"type": "page", "slug": "home", "title": "Home",
     "excerpt": "The Islamic Dilemma says the Qur'an affirms a Bible it contradicts. Read the argument premise by premise, and the Muslim reply.", "order": 0, "blocks": []},
    {"type": "page", "slug": "enrichment", "title": "Enrichment",
     "excerpt": "Commentary, close readings and replies.", "order": 4, "blocks": []},
]


def items():
    for s in STATIC_PAGES:
        yield dict(s)
    for f in sorted(CONTENT.glob("*.txt")):
        meta, blocks = article.build(f)
        meta["blocks"] = blocks
        meta["words"] = article.word_count(f)
        yield meta


def cmd_trees(out):
    out = Path(out)
    out.mkdir(parents=True, exist_ok=True)
    for it in items():
        name = f'{it["type"]}--{it["slug"]}.json'
        (out / name).write_text(json.dumps(it["blocks"], ensure_ascii=False), encoding="utf-8")
    print("trees written to", out)


def cmd_json(markup_dir, theme_dir):
    markup_dir, theme = Path(markup_dir), Path(theme_dir)
    dest = theme / "content"
    for sub in ("pages", "posts"):
        (dest / sub).mkdir(parents=True, exist_ok=True)
        for old in (dest / sub).glob("*.json"):
            old.unlink()
    manifest = {"version": 1, "pages": [], "posts": []}
    tags = {}
    for it in items():
        html = (markup_dir / f'{it["type"]}--{it["slug"]}.html').read_text(encoding="utf-8").strip()
        # Theme and site URLs are filled in at import time, so the content works on any domain or subfolder.
        html = html.replace("/wp-content/themes/islamicdilemma/", "{{theme_uri}}/")
        html = html.replace('href="/', 'href="{{home_url}}/')
        record = {
            "slug": it["slug"],
            "title": article.smart(it["title"]).strip("“”") if it["title"].startswith('"') is False else article.smart(it["title"]),
            "excerpt": article.smart(it.get("excerpt", "")),
            "status": "publish",
            "content": html,
        }
        # "former: old-slug, older-slug" in the source lists earlier slugs; the sync renames the post in place.
        if it.get("former", "").strip():
            record["former"] = [x.strip() for x in it["former"].split(",") if x.strip()]
        if it["type"] == "page":
            record["menu_order"] = int(it.get("order", 0))
            path = dest / "pages" / f'{it["slug"]}.json'
            manifest["pages"].append(f'pages/{it["slug"]}.json')
        else:
            # "date: 2026-10-30" publishes at 09:00; "date: 2026-10-30 00:30" sets the time.
            date = it.get("date", "")
            record["date"] = (date + ":00" if " " in date else date + " 09:00:00") if date else ""
            if record["date"] and record["date"] > __import__("datetime").datetime.now().strftime("%Y-%m-%d %H:%M:%S"):
                print(f'WARNING: {it["slug"]} is dated {record["date"]}, in the future; WordPress will schedule it instead of publishing it')
            record["category"] = CAT_BY_NAME[it["category"]]
            record["tags"] = [article.smart(t.strip()) for t in it.get("tags", "").split(",") if t.strip()]
            for name in record["tags"]:
                tags[name] = ENTRY_SLUG.get(name.lower(), slugify(name))
            path = dest / "posts" / f'{it["slug"]}.json'
            manifest["posts"].append(f'posts/{it["slug"]}.json')
        path.write_text(json.dumps(record, ensure_ascii=False, indent=1), encoding="utf-8")
    # Tags are glossary entries: term-entries.json carries each tag's type, Arabic, category,
    # definition and related entries, and adds entries no article uses yet.
    entries = {e["slug"]: e for e in json.loads((CONTENT / "term-entries.json").read_text(encoding="utf-8"))}
    merged = {s: {"slug": s, "name": n} for n, s in tags.items()}
    for s, e in entries.items():
        merged[s] = dict(merged.get(s, {}), **e)
    (dest / "terms.json").write_text(json.dumps({"categories": [dict(c, name=article.smart(c["name"]), description=article.smart(c["description"])) for c in CATEGORIES],
                                                 "tags": [merged[s] for s in sorted(merged)]},
                                                ensure_ascii=False, indent=1), encoding="utf-8")
    (dest / "settings.json").write_text(json.dumps({"front_page": "home", "posts_page": "enrichment", "permalink_structure": "/%postname%/",
                                                    "blogname": "Islamic Dilemma Is No Dilemma", "blogdescription": "A Muslim reply to the “Islamic Dilemma” argument",
                                                    "posts_per_page": 10}, indent=1), encoding="utf-8")
    # The supersedes map (old slug to new slug) is kept by hand and survives a rebuild.
    old = dest / "manifest.json"
    manifest["supersedes"] = json.loads(old.read_text(encoding="utf-8")).get("supersedes", {}) if old.exists() else {}
    manifest["terms"] = "terms.json"
    manifest["settings"] = "settings.json"
    # Per-file checksums: any content change changes the manifest, which is what the theme checks first.
    import hashlib
    manifest["checksums"] = {f: hashlib.md5((dest / f).read_bytes()).hexdigest()
                             for f in manifest["pages"] + manifest["posts"] + ["terms.json", "settings.json"]}
    (dest / "manifest.json").write_text(json.dumps(manifest, indent=1), encoding="utf-8")
    print("content json:", len(manifest["pages"]), "pages,", len(manifest["posts"]), "posts")


def cmd_refresh(theme_dir, slugs):
    """Rewrite the named posts' JSON with serialize_py, then refresh terms.json, the manifest and its checksums.

    The result is what `json` writes for the same sources; tools/build/check_serializer.py proves that for the
    stored posts. Pages (columns, patterns) still need the full serialize.js route.
    """
    import hashlib, serialize_py
    dest = Path(theme_dir) / "content"
    tags = {}
    manifest_posts = []
    for it in items():
        if it["type"] != "post":
            continue
        record_path = dest / "posts" / f'{it["slug"]}.json'
        if it["slug"] in slugs:
            html = serialize_py.markup(it["blocks"]).strip()
            html = html.replace("/wp-content/themes/islamicdilemma/", "{{theme_uri}}/").replace('href="/', 'href="{{home_url}}/')
            date = it.get("date", "")
            record = {
                "slug": it["slug"],
                "title": article.smart(it["title"]).strip("“”") if it["title"].startswith('"') is False else article.smart(it["title"]),
                "excerpt": article.smart(it.get("excerpt", "")),
                "status": "publish",
                "content": html,
                "date": (date + ":00" if " " in date else date + " 09:00:00") if date else "",
                "category": CAT_BY_NAME[it["category"]],
                "tags": [article.smart(x.strip()) for x in it.get("tags", "").split(",") if x.strip()],
            }
            if it.get("former", "").strip():
                record["former"] = [x.strip() for x in it["former"].split(",") if x.strip()]
            record_path.write_text(json.dumps(record, ensure_ascii=False, indent=1), encoding="utf-8")
        if record_path.exists():
            manifest_posts.append(f'posts/{it["slug"]}.json')
            for name in (x.strip() for x in it.get("tags", "").split(",") if x.strip()):
                name = article.smart(name)
                tags[name] = ENTRY_SLUG.get(name.lower(), slugify(name))
    entries = {e["slug"]: e for e in json.loads((CONTENT / "term-entries.json").read_text(encoding="utf-8"))}
    merged = {s: {"slug": s, "name": n} for n, s in tags.items()}
    for s, e in entries.items():
        merged[s] = dict(merged.get(s, {}), **e)
    (dest / "terms.json").write_text(json.dumps({"categories": [dict(c, name=article.smart(c["name"]), description=article.smart(c["description"])) for c in CATEGORIES],
                                                 "tags": [merged[s] for s in sorted(merged)]},
                                                ensure_ascii=False, indent=1), encoding="utf-8")
    manifest = json.loads((dest / "manifest.json").read_text(encoding="utf-8"))
    manifest["posts"] = manifest_posts
    # Keep the existing order of the checksum list so a refresh changes only what changed.
    wanted = manifest["pages"] + manifest["posts"] + ["terms.json", "settings.json"]
    sums = {f: manifest["checksums"][f] for f in manifest["checksums"] if f in wanted}
    for f in wanted:
        sums[f] = hashlib.md5((dest / f).read_bytes()).hexdigest()
    manifest["checksums"] = sums
    (dest / "manifest.json").write_text(json.dumps(manifest, indent=1), encoding="utf-8")
    print("refreshed:", ", ".join(slugs), "|", len(manifest["posts"]), "posts in manifest")


if __name__ == "__main__":
    if sys.argv[1] == "trees":
        cmd_trees(sys.argv[2])
    elif sys.argv[1] == "refresh":
        cmd_refresh(sys.argv[2], sys.argv[3:])
    else:
        cmd_json(sys.argv[2], sys.argv[3])
