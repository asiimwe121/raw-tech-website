#!/usr/bin/env python3
"""Build knowledge.md (the chatbot's source of website facts) from index.html.

Usage:  python3 build_knowledge.py [index.html] [knowledge.md]
Upload the resulting knowledge.md to public_html/api/ next to chatbot.php.
Re-run it whenever the website text changes.
"""
import re, sys
from bs4 import BeautifulSoup, NavigableString

src = sys.argv[1] if len(sys.argv) > 1 else "index.html"
dst = sys.argv[2] if len(sys.argv) > 2 else "knowledge.md"

PAGES = {
    "home": "HOME",
    "gps-telematics": "GPS FLEET TRACKING AND TELEMATICS",
    "iot-connectivity": "IOT CONNECTIVITY (SIMS, ESIM, PRIVATE APN, BUSINESS PREPAID)",
    "wifi-management": "WIFI HOTSPOT MANAGEMENT",
    "who-we-are": "WHO WE ARE (ABOUT RAW TECHNOLOGY)",
}
SKIP_IDS = {"raw-chat-panel", "floatStack", "raw-cookie", "raw-blog-modal", "raw-careers-modal", "rawdocs-host"}

soup = BeautifulSoup(open(src, encoding="utf-8").read(), "lxml")
for t in soup(["script", "style", "svg", "noscript", "template", "iframe", "canvas"]):
    t.decompose()
for t in soup.find_all(attrs={"id": lambda i: i in SKIP_IDS}):
    t.decompose()
for t in soup.find_all(attrs={"aria-hidden": "true"}):
    # decorative only; real hidden *pages* are kept because they use hidden, not aria-hidden text nodes we need
    if t.name in ("span", "i", "img", "button") and not t.get_text(strip=True):
        t.decompose()

def clean(lines):
    out, seen_prev = [], None
    for l in lines:
        l = re.sub(r"\s+", " ", l).strip()
        if not l or l == seen_prev:
            continue
        out.append(l); seen_prev = l
    return out

def text_by_section(root):
    """Map innermost <section>/<header> id -> list of text lines, in document order."""
    order, bucket = [], {}
    for node in root.descendants:
        if not isinstance(node, NavigableString) or not node.strip():
            continue
        sec = node.find_parent(["section", "header"])
        while sec is not None and not sec.get("id"):
            sec = sec.find_parent(["section", "header"])
        sid = sec.get("id") if sec is not None else "main"
        if sid not in bucket:
            bucket[sid] = []; order.append(sid)
        bucket[sid].append(node.strip())
    return order, bucket

out = ["# RAW Technology website knowledge base",
       "Generated from index.html by build_knowledge.py. Do not edit by hand.", ""]

nav = soup.find("nav")
if nav:
    out += ["# SITE NAVIGATION", "## SITE NAVIGATION (menu)", *clean(nav.stripped_strings), ""]

main = soup.find(id="app-content") or soup.body
for view in main.find_all("section", attrs={"data-page": True}, recursive=False):
    key = view["data-page"]
    if key not in PAGES:
        continue
    order, bucket = text_by_section(view)
    out.append(f"# {PAGES[key]}")
    for sid in order:
        lines = clean(bucket[sid])
        if sum(len(l) for l in lines) < 25:
            continue
        out += [f"## [{sid}]", "\n".join(lines), ""]

footer = soup.find("footer")
if footer:
    out += ["# FOOTER", "## FOOTER", *clean(footer.stripped_strings), ""]

open(dst, "w", encoding="utf-8").write("\n".join(out))
print(f"wrote {dst}: {len(chr(10).join(out)):,} chars")
