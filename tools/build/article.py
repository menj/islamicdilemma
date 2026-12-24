"""Convert the plain-text article format into block trees.

File layout:
    key: value            front matter lines until the first blank line
                          ("dropcap: no" keeps the automatic drop cap off the opening paragraph)
    (blank line)
    body ...
    ===sidebar===         optional; everything after goes into sidebar boxes

Body syntax (one block per paragraph, blocks separated by blank lines):
    ## Heading {#anchor}           level-two heading (anchor optional)
    ### Heading                    level-three heading
    !lead Text                     lead paragraph
    !callout Text                  gold callout box
    ::ayah Q 5:47 | ARABIC | translation
    ::quran ARABIC                 standalone Qur'anic Arabic (KFGQPC font)
    ::hadith ARABIC                standalone hadith Arabic (Noto Naskh)
    ::arabic ARABIC                any other standalone Arabic (Arslan)
    «q|…» «h|…» «a|…»              inline Arabic of each kind, in guillemets
    > Quotation text -- Citation   scripture quotation
    - item / 1. item               list lines (consecutive lines form one list)
    ^ note text                    footnote lines (collected under "Notes")
    ::image file.jpg | alt | caption
    ::portrait file.jpg | alt | caption   (floated, graded head-and-shoulders photo)
    ::q Question | Answer               (FAQ accordion item)
    ::cards  (then lines "Title | text")  question cards
    ::timeline (then lines "date | title | text")
    ::shahada [message]                   (the testimony-of-faith box)
    | a | b |  markdown table (header row, separator row, body rows)
    Plain text                     paragraph
Inline: {Q 5:47} becomes a gold verse reference; *text* becomes <em>.
Sidebar syntax: "# Box title" starts a box, then "Label: text" gloss lines or plain lines.
"""
import re
import sys
from pathlib import Path

sys.path.insert(0, str(Path(__file__).parent))
from blocks import AYAH, B, COL, COLS, G, H, LIST, P, QUOTE, SC

IMG = "/wp-content/themes/islamicdilemma/assets/img/"


def smart(text):
    """Typographic quotes and apostrophes for plain text written with ' and "."""
    text = re.sub(r"(\w)'(\w)", "\\1’\\2", text)          # don't, Qur'an
    text = re.sub(r"(^|[\s(\[—])'", "\\1‘", text)
    text = text.replace("'", "’")
    text = re.sub(r'(^|[\s(\[—])"', "\\1“", text)
    text = text.replace('"', "”")
    return text


ARABIC_SPAN = {"q": "ar-q", "h": "ar-h", "a": "ar"}


def inline(text):
    text = smart(text)
    # «q|…» Qur'an, «h|…» hadith, «a|…» other Arabic, kept in guillemets
    text = re.sub(r"«([qha])\|([^»]+)»", lambda m: f'<span lang="ar" dir="rtl" class="{ARABIC_SPAN[m.group(1)]}">«{m.group(2)}»</span>', text)
    text = re.sub(r"\[([^\]]+)\]\(([^)\s]+)\)", r'<a href="\2">\1</a>', text)
    text = re.sub(r"\{([A-Z1-3][^{}#]*\d[^{}]*)\}", r'<span class="ref">\1</span>', text)
    text = re.sub(r"\*\*([^*\n]+)\*\*", r"<strong>\1</strong>", text)
    text = re.sub(r"(?<![\w*])\*([^*\n]+)\*(?![\w*])", r"<em>\1</em>", text)
    return text


def parse(path):
    raw = Path(path).read_text(encoding="utf-8")
    head, _, rest = raw.partition("\n\n")
    meta = {}
    for line in head.splitlines():
        k, _, v = line.partition(":")
        meta[k.strip()] = v.strip()
    body, _, side = rest.partition("===sidebar===")
    return meta, body.strip(), side.strip()


def body_blocks(body, drop_cap=True):
    blocks, notes = [], []
    first_para = drop_cap
    for chunk in re.split(r"\n\s*\n", body):
        chunk = chunk.strip()
        if not chunk:
            continue
        lines = chunk.splitlines()
        if chunk.startswith("## "):
            m = re.match(r"## (.+?)(?:\s*\{#([\w-]+)\})?$", chunk)
            blocks.append(H(2, inline(m.group(1)), anchor=m.group(2)))
        elif chunk.startswith("### "):
            blocks.append(H(3, inline(chunk[4:])))
        elif chunk.startswith("!lead "):
            blocks.append(P(inline(chunk[6:]), "is-style-lead"))
        elif chunk.startswith("!callout "):
            blocks.append(G("is-style-callout", P(inline(chunk[9:]))))
        elif chunk.startswith("::ayah "):
            ref, arabic, tr = [s.strip() for s in chunk[7:].split("|", 2)]
            blocks.append(AYAH(arabic, inline(tr), ref))
        elif chunk.startswith("|") and len(lines) >= 3 and re.match(r"\|[\s:|-]+\|$", lines[1]):
            # Markdown table: header row, separator, body rows
            row = lambda l: [c.strip() for c in l.strip().strip("|").split("|")]
            cells = lambda l, tag: {"cells": [{"content": inline(c), "tag": tag} for c in row(l)]}
            blocks.append(B("table", {"head": [cells(lines[0], "th")], "body": [cells(l, "td") for l in lines[2:]],
                                      "className": "is-style-ledger"}))
        elif chunk.startswith("::q "):
            # FAQ accordion: question | answer (answer may use inline markup)
            question, _, answer = chunk[4:].partition("|")
            blocks.append(B("details", {"summary": inline(question.strip()), "className": "faq-item"}, P(inline(answer.strip()))))
        elif chunk.startswith("::cards"):
            # Cards, one per line: Title | text
            cards = [[s.strip() for s in l.split("|", 1)] for l in lines[1:] if "|" in l]
            blocks.append(G("question-cards", *[G("question-card", H(3, inline(re.sub(r"^\d+\.\s*", "", ti))), P(inline(tx))) for ti, tx in cards]))
        elif chunk.startswith("::timeline"):
            # Timeline, one entry per line: date | title | text
            rows = [[s.strip() for s in l.split("|", 2)] for l in lines[1:] if l.count("|") >= 2]
            blocks.append(LIST([f"<strong>{inline(d)}</strong><span class=\"tl-title\">{inline(ti)}</span> {inline(tx)}" for d, ti, tx in rows], c="timeline"))
        elif chunk.startswith("::pull "):
            # Pullquote: a sentence repeated from the article itself, set large in a framed card.
            blocks.append(B("pullquote", {"value": inline(" ".join(lines)[7:].strip())}))
        elif chunk.startswith("::shortcode "):
            blocks.append(SC(chunk[12:].strip()))
        elif chunk.startswith("::shahada"):
            message = chunk[9:].strip() or "default"
            blocks.append(B("islamicdilemma/shahada", {} if message == "default" else {"message": message}))
        elif chunk.strip() == "::author":
            blocks.append(B("islamicdilemma/author-box", {"variant": "full"}))
        elif chunk.startswith("::quran "):
            blocks.append(P(chunk[8:].strip(), "is-style-quran"))
        elif chunk.startswith("::hadith "):
            blocks.append(P(chunk[9:].strip(), "is-style-hadith"))
        elif chunk.startswith("::arabic "):
            blocks.append(P(chunk[9:].strip(), "is-style-arabic"))
        elif chunk.startswith("::portrait "):
            file, alt, caption = [s.strip() for s in chunk[11:].split("|", 2)]
            blocks.append(B("image", {"url": IMG + file, "alt": smart(alt), "caption": caption, "className": "portrait",
                                      "align": "right", "sizeSlug": "full"}))
        elif chunk.startswith("::image "):
            file, alt, caption = [s.strip() for s in chunk[8:].split("|", 2)]
            blocks.append(B("image", {"url": IMG + file, "alt": smart(alt), "caption": caption, "className": "plate",
                                      "aspectRatio": "16/7", "scale": "cover", "sizeSlug": "full"}))
        elif chunk.startswith("> "):
            text, _, cite = " ".join(l[2:] if l.startswith("> ") else l for l in lines).rpartition(" -- ")
            # Bible quotations get the Bible style and fonts; anything else (Qur'an translations, creeds, historians) does not.
            bible = not cite.startswith("Q ") and re.match(r"(?:[123] )?[A-Z][a-z]+(?: of [A-Z][a-z]+)? \d+:", cite)
            blocks.append(QUOTE(inline(text), cite, "is-style-bible" if bible else "is-style-source"))
        elif all(re.match(r"(- |\d+\. )", l) for l in lines):
            ordered = lines[0][0].isdigit()
            blocks.append(LIST([inline(re.sub(r"^(- |\d+\. )", "", l)) for l in lines], ordered=ordered))
        elif chunk.startswith("^ "):
            notes += [inline(l[2:]) for l in lines]
        else:
            text = inline(" ".join(lines))
            blocks.append(P(text, "has-drop-cap" if first_para and len(text) > 200 and not blocks else None))
        first_para = False
    if notes:
        # Footnote markers in the body are written as [1], [2] ...
        blocks.append(H(2, "Notes", "notes-title"))
        blocks.append(LIST([f'{n} <a href="#r{i}" id="n{i}" aria-label="Back to text">↩</a>' for i, n in enumerate(notes, 1)],
                           ordered=True, c="is-style-notes"))
    return blocks


def sidebar_blocks(side):
    boxes, current = [], None
    for line in side.splitlines():
        line = line.strip()
        if not line:
            continue
        if line.startswith("# "):
            current = [H(2, line[2:], "side-title")]
            boxes.append(current)
        else:
            label, sep, text = line.partition(": ")
            if sep and len(label) < 24 and "<" not in label:
                current.append(P(f"<strong>{label}</strong> {inline(text)}", "gloss"))
            else:
                current.append(P(inline(line), "gloss"))
    return [G("is-style-side-box", *box) for box in boxes]


def footnote_refs(blocks):
    """Keep one target per note and give every reference its own return link."""
    counts = {}

    def marker(match):
        num = match[1]
        counts[num] = counts.get(num, 0) + 1
        suffix = "" if counts[num] == 1 else f"-{counts[num]}"
        return f'<sup class="n"><a href="#n{num}" id="r{num}{suffix}">{num}</a></sup>'

    def visit(nodes):
        for node in nodes:
            attrs = node["attributes"]
            if "content" in attrs:
                attrs["content"] = re.sub(r"\[(\d+)\]", marker, attrs["content"])
            yield node
            yield from visit(node.get("innerBlocks", []))

    for node in visit(blocks):
        if node["attributes"].get("className") != "is-style-notes":
            continue
        for num, item in enumerate(node["innerBlocks"], 1):
            for index in range(2, counts.get(str(num), 0) + 1):
                item["attributes"]["content"] += (
                    f' <a aria-label="Back to reference {num}, occurrence {index}" href="#r{num}-{index}">↩</a>'
                )
    return blocks


def build(path):
    meta, body, side = parse(path)
    main = footnote_refs(body_blocks(body, meta.get("dropcap", "yes") != "no"))
    blocks = []
    if meta.get("image"):
        file, alt, caption = [s.strip() for s in meta["image"].split("|", 2)]
        blocks.append(B("image", {"url": IMG + file, "alt": smart(alt), "caption": caption, "align": "wide", "className": "plate wide",
                                  "aspectRatio": "16/6", "scale": "cover", "sizeSlug": "full"}))
    if meta.get("type") == "page":
        blocks.append(COLS("article-grid", COL("64%", *main),
                           COL("36%", G("sidebar", SC("[islamicdilemma_toc]"), *sidebar_blocks(side))), align="wide"))
    else:
        blocks += main  # posts: the single template supplies the sidebar
    return meta, blocks


def word_count(path):
    """English words in the body (Arabic lines and front matter excluded)."""
    _, body, _ = parse(path)
    text = re.sub(r"::ayah [^|]*\|[^|]*\|", "", body)
    text = re.sub(r"::(arabic|quran|hadith) .*", "", text)
    text = re.sub(r"[؀-ۿ]+", "", text)
    text = re.sub(r"<[^>]+>|\{|\}|[#>*^!]|::\w+|--", " ", text)
    return len(re.findall(r"[A-Za-zÀ-ž’'ʿʾḥṣṭẓḍāīū]+(?:[-’'][A-Za-zÀ-ž]+)*|\d+(?::\d+)?", text))
