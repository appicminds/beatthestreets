#!/usr/bin/env python3
"""Download Figma MCP asset URLs from src/ into public/images/ and write asset-manifest.json."""
from __future__ import annotations

import base64
import json
import re
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
SRC = ROOT / "src"
OUT_DIR = ROOT / "public" / "images"
MANIFEST = OUT_DIR / "asset-manifest.json"
IMPORT_DIR = OUT_DIR / "_figma-import"

URL_RE = re.compile(r"https://www\.figma\.com/api/mcp/asset/[a-f0-9-]+")

EXTRA = [
    "https://www.figma.com/api/mcp/asset/7a7cdb5a-0b7b-4325-b49d-227c35ea0c5f",
    "https://www.figma.com/api/mcp/asset/c0409cd1-b16a-4505-b7ff-db26ab26dd75",
]

# 1x1 transparent PNG — used when Figma MCP returns 404 (expired asset)
MISSING_PNG = base64.b64decode(
    "iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=="
)


def sniff_ext(data: bytes) -> str:
    if data.startswith(b"\x89PNG\r\n\x1a\n"):
        return "png"
    if data.startswith(b"\xff\xd8\xff"):
        return "jpg"
    if len(data) >= 12 and data.startswith(b"RIFF") and data[8:12] == b"WEBP":
        return "webp"
    if data.startswith((b"<svg", b"<?xml")) or data.lstrip(b"\xef\xbb\xbf").startswith(b"<svg"):
        return "svg"
    if data.startswith((b"GIF87a", b"GIF89a")):
        return "gif"
    return "png"


def collect_urls() -> set[str]:
    urls: set[str] = set(EXTRA)
    for path in SRC.rglob("*.vue"):
        urls |= set(URL_RE.findall(path.read_text(encoding="utf-8")))
    for path in SRC.rglob("*.ts"):
        if path.name.endswith(".d.ts"):
            continue
        urls |= set(URL_RE.findall(path.read_text(encoding="utf-8", errors="ignore")))
    return urls


def find_existing(uid: str) -> Path | None:
    if not OUT_DIR.is_dir():
        return None
    for p in OUT_DIR.rglob(f"{uid}.*"):
        if p.is_file() and not p.name.startswith("."):
            return p
    return None


def download_one(url: str) -> Path | None:
    """Return written file path, or None if download failed (e.g. HTTP 404)."""
    uid = url.rsplit("/", 1)[-1]
    IMPORT_DIR.mkdir(parents=True, exist_ok=True)
    tmp = IMPORT_DIR / f".tmp-{uid}.bin"
    r = subprocess.run(
        ["curl", "-fsSL", url, "-o", str(tmp)],
        capture_output=True,
        timeout=180,
    )
    if r.returncode != 0:
        tmp.unlink(missing_ok=True)
        return None
    raw = tmp.read_bytes()
    tmp.unlink(missing_ok=True)
    if len(raw) < 12:
        return None
    ext = sniff_ext(raw)
    final = IMPORT_DIR / f"{uid}.{ext}"
    final.write_bytes(raw)
    return final


def ensure_missing_placeholder() -> Path:
    p = OUT_DIR / "brand" / "placeholder.png"
    if not p.exists():
        p.parent.mkdir(parents=True, exist_ok=True)
        p.write_bytes(MISSING_PNG)
    return p


def patch_navbar_new_brand() -> None:
    """Use header assets from Figma node 316:11173 (new file) after URLs are localized."""
    if not MANIFEST.is_file():
        return
    m: dict[str, str] = json.loads(MANIFEST.read_text(encoding="utf-8"))
    logo_url = "https://www.figma.com/api/mcp/asset/7a7cdb5a-0b7b-4325-b49d-227c35ea0c5f"
    chev_url = "https://www.figma.com/api/mcp/asset/c0409cd1-b16a-4505-b7ff-db26ab26dd75"
    if logo_url not in m or chev_url not in m:
        return
    logo = m[logo_url]
    chev = m[chev_url]
    path = ROOT / "src" / "components" / "TheNavbar.vue"
    if not path.is_file():
        return
    t = path.read_text(encoding="utf-8")
    t = re.sub(
        r"const logoSrc\s*=\s*\n?\s*['\"][^'\"]+['\"]",
        f"const logoSrc =\n  '{logo}'",
        t,
        count=1,
    )
    t = re.sub(
        r"const programsChevronSrc\s*=\s*\n?\s*['\"][^'\"]+['\"]",
        f"const programsChevronSrc =\n  '{chev}'",
        t,
        count=1,
    )
    path.write_text(t, encoding="utf-8")
    print("patched TheNavbar.vue (new Figma header assets)")


def apply_manifest_to_src() -> None:
    if not MANIFEST.is_file():
        return
    mapping: dict[str, str] = json.loads(MANIFEST.read_text(encoding="utf-8"))
    paths = list(SRC.rglob("*.vue")) + list(SRC.rglob("*.ts"))
    for path in paths:
        if path.name.endswith(".d.ts"):
            continue
        text = path.read_text(encoding="utf-8")
        new = text
        for remote, local in sorted(mapping.items(), key=lambda kv: -len(kv[0])):
            new = new.replace(remote, local)
        if new != text:
            path.write_text(new, encoding="utf-8")
            print(f"patched {path.relative_to(ROOT)}")


def main() -> None:
    urls = collect_urls()
    prev: dict[str, str] = {}
    if MANIFEST.is_file():
        try:
            prev = json.loads(MANIFEST.read_text(encoding="utf-8"))
        except json.JSONDecodeError:
            prev = {}
    mapping: dict[str, str] = dict(prev)
    missing_ph = ensure_missing_placeholder()
    missing_rel = f"/images/{missing_ph.relative_to(OUT_DIR).as_posix()}"

    for url in sorted(urls):
        uid = url.rsplit("/", 1)[-1]
        hit = find_existing(uid)
        if hit is not None:
            mapping[url] = f"/images/{hit.relative_to(OUT_DIR).as_posix()}"
            print(f"SKIP {uid} ({hit.name})")
            continue
        print(f"GET {uid} …")
        final = download_one(url)
        if final is None:
            print(f"WARN {uid}: download failed, using placeholder", file=sys.stderr)
            mapping[url] = missing_rel
            continue
        mapping[url] = f"/images/{final.relative_to(OUT_DIR).as_posix()}"

    OUT_DIR.mkdir(parents=True, exist_ok=True)
    MANIFEST.write_text(json.dumps(dict(sorted(mapping.items())), indent=2), encoding="utf-8")
    print(f"Done: {len(mapping)} entries -> {MANIFEST}")
    print("Note: assign imports from public/images/_figma-import/ to semantic paths manually or via rename-images-seo.py")


if __name__ == "__main__":
    try:
        main()
        apply_manifest_to_src()
        patch_navbar_new_brand()
    except Exception as e:
        print(f"ERROR: {e}", file=sys.stderr)
        sys.exit(1)
