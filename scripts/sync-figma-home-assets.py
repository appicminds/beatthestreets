#!/usr/bin/env python3
"""Download fresh Figma MCP assets from design export and patch Vue sources."""
from __future__ import annotations

import json
import re
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / "public" / "images"
MANIFEST_FILE = OUT / "asset-manifest.json"

# semantic key -> relative path under public/images/
SEMANTIC_PATHS: dict[str, str] = {
    "logo-header": "brand/beat-the-streets-logo-legacy.png",
    "logo-footer": "brand/beat-the-streets-logo-footer.jpg",
    "programs-chevron": "brand/programs-chevron-legacy.svg",
    "hero-banner-bg": "home/beat-the-streets-hero-texture.png",
    "hero-texture": "home/beat-the-streets-hero-texture.png",
    "photo-1": "home/youth-program-participant-1.png",
    "photo-2": "home/youth-program-participant-2.png",
    "photo-3": "home/youth-portrait-3.png",
    "photo-4": "home/youth-portrait-4.png",
    "photo-5": "home/youth-portrait-5.png",
    "intake-photo": "home/intake-session.png",
    "testimonial-watercolor": "home/testimonial-watercolor.png",
    "testimonial-texture": "home/testimonial-texture.jpg",
    "service-educational": "home/educational-program-service.png",
    "icon-location": "home/icon-location.svg",
    "icon-clock": "home/icon-clock.svg",
    "icon-mission": "home/icon-mission.svg",
    "icon-support": "home/icon-support.svg",
    "icon-community": "home/icon-community.svg",
    "donate-heart": "donate/icon-heart.svg",
    "paypal-mark": "donate/paypal-mark.svg",
    "zelle-mark": "donate/zelle-mark.svg",
    "lock-icon": "donate/zelle-mark.svg",
    "logo-header-new": "brand/beat-the-streets-logo.png",
    "programs-chevron-new": "brand/programs-chevron.svg",
    "donate-banner": "home/beat-the-streets-hero-texture.png",
}
DESIGN_EXPORT = Path(
    "/Users/aliraza/.cursor/projects/Users-aliraza-Desktop-appicminds-beatthestreets/agent-tools/1ff26b7a-dcea-42d0-abd8-a505bb9e656e.txt"
)
SRC = ROOT / "src"

URL_RE = re.compile(r"https://www\.figma\.com/api/mcp/asset/[a-f0-9-]+")

# Figma node 316:11173 — header card (new file iESC6ZNGEQcCNMtJYaXSIs)
HEADER_EXTRA = [
    "https://www.figma.com/api/mcp/asset/b3af5f3e-44c3-470d-8d2c-53a94dc30ae2",
    "https://www.figma.com/api/mcp/asset/27eb6700-751c-455d-8c43-f9aead90d003",
]

# const name -> URL from design export (node 7:405)
SEMANTIC = {
    "logo-header": "imgLogoOrig2",
    "logo-footer": "imgLogoOrig1",
    "programs-chevron": "imgIcon",
    "hero-banner-bg": "imgBackground",
    "hero-texture": "imgBackground",
    "photo-1": "imgRectangle11",
    "photo-2": "imgRectangle6",
    "photo-3": "imgRectangle3",
    "photo-4": "imgRectangle8",
    "photo-5": "imgRectangle10",
    "intake-photo": "imgImage6",
    "testimonial-watercolor": "imgBackground1",
    "testimonial-texture": "imgBackground2",
    "service-educational": "imgHomepageEducationPng",
    "icon-location": "imgSvg5",
    "icon-clock": "imgSvg6",
    "icon-mission": "imgSvg7",
    "icon-support": "imgSvg8",
    "icon-community": "imgSvg9",
    "donate-heart": "imgContainer",
    "paypal-mark": "imgGroup",
    "zelle-mark": "imgContainer1",
    "lock-icon": "imgContainer1",
    "sponsor-1": "imgImage7",
    "sponsor-2": "imgImage14",
    "sponsor-3": "imgImage15",
    "sponsor-4": "imgImage8",
    "sponsor-5": "imgImage12",
    "sponsor-6": "imgImage13",
    "sponsor-7": "imgImage9",
    "logo-header-new": "EXTRA:0",
    "programs-chevron-new": "EXTRA:1",
    # Reuse portraits for inner pages until dedicated frames are exported
    "portrait-a": "imgImage7",
    "portrait-b": "imgImage14",
    "portrait-c": "imgImage15",
    "portrait-d": "imgImage8",
    "portrait-e": "imgImage12",
    "portrait-f": "imgImage13",
    "portrait-g": "imgImage9",
    "portrait-h": "imgImage10",
    "program-educational-hero": "imgHomepageEducationPng",
    "program-vocational-hero": "imgImage11",
    "program-life-skills-hero": "imgImage10",
    "donate-banner": "imgBackground",
}


def sniff_ext(data: bytes) -> str:
    if data.startswith(b"\x89PNG\r\n\x1a\n"):
        return "png"
    if data.startswith(b"\xff\xd8\xff"):
        return "jpg"
    if len(data) >= 12 and data.startswith(b"RIFF") and data[8:12] == b"WEBP":
        return "webp"
    if data.lstrip(b"\xef\xbb\xbf").startswith((b"<svg", b"<?xml")):
        return "svg"
    return "png"


def parse_design_export() -> dict[str, str]:
    text = DESIGN_EXPORT.read_text(encoding="utf-8")
    consts: dict[str, str] = {}
    for m in re.finditer(
        r'const (img\w+) = "(https://www\.figma\.com/api/mcp/asset/[a-f0-9-]+)"', text
    ):
        consts[m.group(1)] = m.group(2)
    consts["EXTRA:0"] = HEADER_EXTRA[0]
    consts["EXTRA:1"] = HEADER_EXTRA[1]
    return consts


def download(url: str, rel_path: str) -> str | None:
    dest = OUT / rel_path
    if dest.is_file():
        return f"/images/{rel_path}"
    uid = url.rsplit("/", 1)[-1]
    for p in OUT.rglob(f"{uid}.*"):
        if p.is_file() and not p.name.startswith("."):
            return f"/images/{p.relative_to(OUT).as_posix()}"
    dest.parent.mkdir(parents=True, exist_ok=True)
    tmp = OUT / f".tmp-{uid}"
    r = subprocess.run(["curl", "-fsSL", url, "-o", str(tmp)], capture_output=True, timeout=180)
    if r.returncode != 0:
        tmp.unlink(missing_ok=True)
        return None
    raw = tmp.read_bytes()
    tmp.unlink(missing_ok=True)
    if len(raw) < 8:
        return None
    ext = sniff_ext(raw)
    if dest.suffix.lstrip(".") != ext:
        dest = dest.with_suffix(f".{ext}")
    dest.write_bytes(raw)
    return f"/images/{dest.relative_to(OUT).as_posix()}"


def main() -> None:
    if not DESIGN_EXPORT.is_file():
        print(f"Missing design export: {DESIGN_EXPORT}", file=sys.stderr)
        sys.exit(1)
    consts = parse_design_export()
    OUT.mkdir(parents=True, exist_ok=True)
    paths: dict[str, str] = {}
    url_to_path: dict[str, str] = {}

    for key, const in SEMANTIC.items():
        url = consts.get(const)
        if not url:
            print(f"WARN: no URL for {key} ({const})", file=sys.stderr)
            continue
        if url in url_to_path:
            paths[key] = url_to_path[url]
            continue
        rel = SEMANTIC_PATHS.get(key)
        if not rel:
            print(f"WARN: no SEMANTIC_PATHS for {key}", file=sys.stderr)
            continue
        local = download(url, rel)
        if not local:
            print(f"WARN: failed {key} {url}", file=sys.stderr)
            continue
        url_to_path[url] = local
        paths[key] = local
        print(f"OK {key} -> {local}")

    manifest = {**paths, "figma_urls": url_to_path}
    MANIFEST_FILE.write_text(json.dumps(manifest, indent=2), encoding="utf-8")

    # Patch Vue files
    p = paths
    replacements = {
        "/images/brand/placeholder.png": None,  # handled per-file below
    }

    # HomeView script section — direct string replacements
    home = SRC / "views" / "HomeView.vue"
    ht = home.read_text(encoding="utf-8")
    ht = ht.replace("bg-[url('/images/hero-banner-bg.png')]", f"bg-[url('{p['hero-banner-bg']}')]")
    ht = re.sub(
        r"heroTexture: '[^']+'",
        f"heroTexture: '{p['hero-texture']}'",
        ht,
    )
    for k, sk in [
        ("intakePhoto", "intake-photo"),
        ("testimonialWatercolor", "testimonial-watercolor"),
        ("testimonialTexture", "testimonial-texture"),
        ("iconLocation", "icon-location"),
        ("iconClock", "icon-clock"),
        ("iconMission", "icon-mission"),
        ("iconSupport", "icon-support"),
        ("iconCommunity", "icon-community"),
        ("donateHeart", "donate-heart"),
        ("paypalMark", "paypal-mark"),
        ("zelleMark", "zelle-mark"),
        ("lockIcon", "lock-icon"),
    ]:
        ht = re.sub(rf"{k}: '[^']+'", f"{k}: '{p[sk]}'", ht, count=1)
    photos = ["photo-1", "photo-2", "photo-3", "photo-4", "photo-5"]
    for i, photo in enumerate(photos):
        ht = re.sub(
            r"image: '[^']+'",
            f"image: '{p[photo]}'",
            ht,
            count=1,
        )
    for _ in range(3):
        ht = re.sub(
            r"image: '[^']+'",
            f"image: '{p['service-educational']}'",
            ht,
            count=1,
        )
    for sk in [f"sponsor-{i}" for i in range(1, 8)]:
        ht = re.sub(
            r"'/images/[^']+'",
            f"'{p[sk]}'",
            ht,
            count=1,
        )
    home.write_text(ht, encoding="utf-8")
    print("patched HomeView.vue")

    nav = SRC / "components" / "TheNavbar.vue"
    nt = nav.read_text(encoding="utf-8")
    nt = re.sub(
        r"const logoSrc\s*=\s*\n?\s*'[^']+'",
        f"const logoSrc =\n  '{p['logo-header-new']}'",
        nt,
        count=1,
    )
    nt = re.sub(
        r"const programsChevronSrc\s*=\s*\n?\s*'[^']+'",
        f"const programsChevronSrc =\n  '{p['programs-chevron-new']}'",
        nt,
        count=1,
    )
    nav.write_text(nt, encoding="utf-8")
    print("patched TheNavbar.vue")

    foot = SRC / "components" / "TheFooter.vue"
    ft = foot.read_text(encoding="utf-8")
    ft = re.sub(
        r'src="[^"]*figma[^"]*"',
        f'src="{p["logo-footer"]}"',
        ft,
        count=1,
    )
    foot.write_text(ft, encoding="utf-8")

    for rel, banner_key in [
        ("components/DonateSection.vue", "donate-banner"),
        ("views/DonationView.vue", "donate-banner"),
    ]:
        fp = SRC / rel
        t = fp.read_text(encoding="utf-8")
        t = re.sub(r'src="[^"]+"', f'src="{p[banner_key]}"', t, count=1)
        fp.write_text(t, encoding="utf-8")
        print(f"patched {rel}")

    portrait_cycle = [
        p["portrait-a"],
        p["portrait-b"],
        p["portrait-c"],
        p["portrait-d"],
        p["portrait-e"],
        p["portrait-f"],
        p["portrait-g"],
        p["portrait-h"],
    ]
    pi = 0
    for vue in sorted(SRC.rglob("*.vue")):
        if vue.name == "HomeView.vue":
            continue
        t = vue.read_text(encoding="utf-8")
        if "missing-asset" not in t and "figma.com" not in t:
            continue
        while "missing-asset" in t or "/images/" in t:
            if "missing-asset" in t:
                t = t.replace("'/images/brand/placeholder.png'", f"'{portrait_cycle[pi % len(portrait_cycle)]}'", 1)
                pi += 1
            else:
                break
        t = re.sub(r"https://www\.figma\.com/api/mcp/asset/[a-f0-9-]+", lambda m: p.get("portrait-a", m.group(0)), t)
        if "missing-asset" in t:
            t = t.replace("/images/brand/placeholder.png", portrait_cycle[0])
        vue.write_text(t, encoding="utf-8")
        print(f"patched {vue.relative_to(ROOT)}")

    # Program heroes
    prog_map = {
        "EducationalProgramView.vue": "program-educational-hero",
        "VocationalProgramView.vue": "program-vocational-hero",
        "LifeSkillsProgramView.vue": "program-life-skills-hero",
    }
    for name, key in prog_map.items():
        fp = SRC / "views" / "programs" / name
        if not fp.exists():
            continue
        t = fp.read_text(encoding="utf-8")
        t = re.sub(r'src="[^"]+"', f'src="{p[key]}"', t)
        fp.write_text(t, encoding="utf-8")
        print(f"patched programs/{name}")


if __name__ == "__main__":
    main()
