#!/usr/bin/env python3
"""Move assets from public/images/ to SEO paths under public/images/, update references, remove figma/."""
from __future__ import annotations

import json
import re
import shutil
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
FIGMA = ROOT / "public" / "images" / "figma"
IMAGES = ROOT / "public" / "images"
MAP_FILE = Path(__file__).with_name("image-rename-map.json")

# old public-relative path (under images/) -> new path under images/
SEMANTIC_MAP: dict[str, str] = {
    # brand
    "figma/b3af5f3e-44c3-470d-8d2c-53a94dc30ae2.png": "brand/beat-the-streets-logo.png",
    "figma/b8297c90-79ff-4521-9348-77fee8ea845e.png": "brand/beat-the-streets-logo-legacy.png",
    "figma/5bf58bf0-a178-431e-bdd9-3c42a9573862.jpg": "brand/beat-the-streets-logo-footer.jpg",
    "figma/27eb6700-751c-455d-8c43-f9aead90d003.svg": "brand/programs-chevron.svg",
    "figma/643a53ab-6815-4e09-a51c-979aaf292775.svg": "brand/programs-chevron-legacy.svg",
    # home
    "figma/2f4afb5a-fb87-49c8-ae6c-4268af854947.png": "home/beat-the-streets-hero-texture.png",
    "figma/ed422809-3932-4b90-84cb-f49ba3ec732d.png": "home/youth-program-participant-1.png",
    "figma/50bb3ba7-f2e5-45bd-9852-db9ea0fad25c.png": "home/youth-program-participant-2.png",
    "figma/975c06e5-2e15-4ae9-bec8-704f365cf06e.png": "home/youth-portrait-3.png",
    "figma/e5358f7f-7bf6-4e15-87e1-780391eac0b8.png": "home/youth-portrait-4.png",
    "figma/cc5b8a93-a18c-4432-8472-e880f20640b0.png": "home/youth-portrait-5.png",
    "figma/cf891aca-2c28-46ee-b577-6ccae269645a.png": "home/intake-session.png",
    "figma/296dcb41-dc6a-4920-bbeb-aaf742ee1ebf.png": "home/testimonial-watercolor.png",
    "figma/d16e855d-e23d-4888-98c1-db675ec51402.jpg": "home/testimonial-texture.jpg",
    "figma/08a21a88-a3d4-4ed3-a80b-1651c9074a89.png": "home/educational-program-service.png",
    "figma/015e0e7e-4402-40b6-a09e-b76e912e3a7d.svg": "home/icon-location.svg",
    "figma/276a4a5a-472f-4367-8cca-be6217d8b9a2.svg": "home/icon-clock.svg",
    "figma/021072b5-5aba-4c2e-a5b6-8fea9daaf630.svg": "home/icon-mission.svg",
    "figma/bf34dc55-59a4-469b-89d6-80c448511425.svg": "home/icon-support.svg",
    "figma/86fdd609-def8-48e3-9267-f9211d96ce93.svg": "home/icon-community.svg",
    # donate
    "figma/e7edf506-438f-4b47-b1fa-53b26567f406.png": "donate/beat-the-streets-donate-texture.png",
    "figma/d3994e52-2c48-4e8d-b7e0-10bd9e7efe10.svg": "donate/icon-heart.svg",
    "figma/0c7f8a8c-1d2e-45e2-97f6-dd7787f92d2d.svg": "donate/paypal-mark.svg",
    "figma/5a585d6c-0a29-4afc-a55c-3c875fb6469a.svg": "donate/zelle-mark.svg",
    # partners
    "figma/11fd9b07-4d2b-4e14-8fca-298693f80291.png": "partners/john-muir-health.png",
    "figma/031449f1-66ca-4caa-a211-f08a0a26df0a.png": "partners/one-plant.png",
    "figma/0e7190f2-9b40-4956-a570-f6f9dadaa7af.png": "partners/partner-organization-3.png",
    "figma/dea8c0ab-efd1-4984-8fdc-821da74ba58a.png": "partners/corteva-agriscience.png",
    "figma/159c5b75-4dae-4899-a5cd-585aa1c7ae9d.png": "partners/sf-pretrial-diversion.png",
    "figma/e98d8cdc-c035-4112-9e6a-120719c92e81.png": "partners/homemade.png",
    "figma/7e3a7cfd-710b-438e-96d9-4c9ed21f60cb.png": "partners/partner-organization-7.png",
    # programs educational
    "figma/2729d0c6-2d78-4e3b-8ed7-0db7bd9a4cc2.png": "programs/educational/beat-the-streets-hero.png",
    "figma/1785dc92-9ebb-4346-99eb-c9850538bd96.png": "programs/educational/educational-program.png",
    "figma/9865309b-da17-4f95-876d-c250b52d8b2b.png": "programs/educational/after-school-program.png",
    "figma/72a43ec1-eb93-4d45-bbb2-b7ce66c2895e.png": "programs/educational/academic-success.png",
    "figma/d0d32d66-e00b-463b-9b41-80b7403dc064.png": "programs/educational/video-session.png",
    "figma/f1ce6248-b44b-4776-a10c-43a69c3f7e4c.png": "programs/educational/ged-scholarship.png",
    "figma/69c9d476-b241-4f24-a4cc-3f541db9bee0.png": "programs/educational/tutoring.png",
    # programs vocational
    "figma/5209900e-6cac-482a-a4fb-ed80bf8b771b.png": "programs/vocational/beat-the-streets-hero.png",
    "figma/2463850c-c6fd-459b-b650-fb9eef5c8c22.png": "programs/vocational/vocational-program.png",
    "figma/9be6d9e8-d74f-4182-8ed4-5c81afb4ea4e.png": "programs/vocational/hero-alt.png",
    # programs life-skills
    "figma/3e044608-a5b4-48b5-8dbd-388fea478b86.png": "programs/life-skills/beat-the-streets-hero.png",
    "figma/a1af3029-ea82-4c53-b747-c9c67093e7c2.png": "programs/life-skills/life-skills-program.png",
    "figma/37f92fca-8068-4baf-ad7f-9d27477d6297.png": "programs/life-skills/mentor-services.png",
    "figma/0444235f-391e-428d-82ae-3506b74e973a.png": "programs/life-skills/hero-portrait.png",
    # about
    "figma/cd435548-a6db-419b-8a08-a8e4800131f5.png": "about/beat-the-streets-hero.png",
    "figma/f8dfb5e7-5312-4c4a-b847-24c3c1901fe1.png": "about/intro-community.png",
    "figma/9b3bf164-6bd2-40ac-a99e-bfe22ea6fb18.png": "about/services-overview.png",
    "figma/2c8e0eec-ba9e-4cbe-a7ee-11a9f262d47c.png": "about/life-skills-section.png",
    "figma/cf032e51-736a-4015-b76d-48e0b09033d4.png": "about/video-poster.png",
    "figma/71d1579d-4dad-4415-b38b-65a58ea62646.png": "about/volunteer.png",
    "figma/about-team-tracy.png": "about/team-tracy.png",
    "figma/about-team-abiola.png": "about/team-abiola.png",
    "figma/about-team-veronica.png": "about/team-veronica.png",
    "figma/about-team-victoria.png": "about/team-victoria.png",
    "figma/about-team-malik.png": "about/team-malik.png",
    "figma/about-team-jay.png": "about/team-jay.png",
    "figma/about-team-tyra.png": "about/team-tyra.png",
    "figma/about-team-kimberly.png": "about/team-kimberly.png",
    "figma/1fdacfd7-4b93-45f9-a60d-4384ba001280.png": "about/resource-1.png",
    "figma/90e1d45b-300c-4b08-a5f3-48bfb89184ed.png": "about/resource-2.png",
    "figma/151fa771-4c57-401d-8c33-ad6738df068e.png": "about/resource-3.png",
    "figma/358b98cd-604c-4386-a410-157a29b0f198.png": "about/resource-4.png",
    "figma/927d6824-9b72-40f1-be1e-d159718969f8.png": "about/resource-5.png",
    "figma/31e809fb-8fc9-4b5b-9a52-610f06a2adec.png": "about/resource-6.png",
    "figma/cdcb5c03-35d5-4319-b492-c653e8ea6546.png": "about/resource-7.png",
    # events
    "figma/34516c9f-adb7-488d-8d17-2cafad271dd8.png": "events/beat-the-streets-hero.png",
    "figma/bf0935cc-f9e1-42fc-955b-6a1d2093e9ed.png": "events/game-night.png",
    "figma/38cc103f-a0aa-4df4-b5a6-b7c642e73607.png": "events/mbk-ambassador.png",
    "figma/d73c4f91-4902-4120-85fa-c412e9725490.png": "events/girls-empowerment.png",
    "figma/e2f0cbd3-fabf-46ca-a6b3-77465251a662.png": "events/fatherhood.png",
    "figma/6ca9e215-8b8e-494c-8062-7a5d84a1b357.png": "events/training-job.png",
    "figma/2d472f24-e3c0-45f8-a06f-1c9c1f2e6bcc.png": "events/medical-clinic.png",
    "figma/3ab422c6-f09a-477e-b990-d9cbe0df5c6b.png": "events/impact-thank-you-sponsors.png",
    "figma/2520f2e3-380c-4e72-9558-211e7d594d01.png": "events/impact-community-outreach.png",
    "figma/63165113-3434-409e-895f-e098889db4ee.png": "events/impact-family-programs.png",
    "figma/578352f7-3245-4f91-95ef-fc7386c98910.png": "events/impact-youth-activities.png",
    "figma/05c980e3-564f-4a2a-868a-7f805c7507be.png": "events/impact-educational-workshops.png",
    "figma/90b105b3-7410-4763-8f01-5e287fa7c8ff.png": "events/impact-community-events.png",
    "figma/aad9f9be-8825-4668-8059-c093882e8435.png": "events/gallery-community-gathering.png",
    "figma/01f981f4-dd59-409f-9584-9a7e20a7a7db.png": "events/gallery-youth-workshop.png",
    "figma/31beff89-4af3-4828-9402-b553d363ffb7.png": "events/gallery-food-distribution.png",
    "figma/ac77f1c8-45fd-4624-95e3-e9c7e07ffa26.png": "events/gallery-team-volunteers.png",
    "figma/886f1b08-3cab-47ab-a5c6-d35dbd3714a9.png": "events/gallery-community-support.png",
    "figma/f3d6833b-3999-4959-ae39-58acfff1a37e.png": "events/gallery-educational-session.png",
    "figma/2a258ab3-e321-4729-9d5d-0e87a53a6103.png": "events/gallery-kids-activities.png",
    "figma/ee1ef02c-2cee-463a-8ee2-096701e65229.png": "events/gallery-helping-families.png",
    "figma/a08ec0f4-a18e-44ce-9327-b677315192f0.png": "events/gallery-resource-fair.png",
    "figma/8e745e0e-f629-4bbe-af68-295d674715c8.png": "events/gallery-senior-program.png",
    "figma/467ab3dd-35fa-48f5-9bf1-c4c359d557e5.png": "events/gallery-community-center.png",
    # jobs
    "figma/1928ec5b-58dd-43cc-8826-8b8efe106085.png": "jobs/beat-the-streets-hero.png",
    "figma/b15743af-5b72-4c40-83cc-8e53eb385389.svg": "jobs/icon-location.svg",
    "figma/2755a3c3-bc54-4ac4-9cce-0988ef40046a.svg": "jobs/icon-department.svg",
    "figma/f4a5c098-ddfa-420d-8cfd-f78ab8ce0a8f.jpg": "jobs/gallery-1.jpg",
    "figma/6bfc6291-ee41-4d79-9b53-8e0971d83287.jpg": "jobs/gallery-2.jpg",
    "figma/cd278b8d-bae9-40a8-893d-b5fd8c4a2315.jpg": "jobs/gallery-3.jpg",
    "figma/00edb27d-ac21-407b-9e1c-6df9451b59d7.jpg": "jobs/gallery-4.jpg",
    "figma/a3f40f41-5c6e-44b0-85e0-9d3ae1777d70.jpg": "jobs/gallery-5.jpg",
    "figma/d0656071-59cc-48c5-b57e-a2d0362b9747.jpg": "jobs/gallery-6.jpg",
    "figma/fcdbec75-63ee-40ef-953f-346dd2e6e6f6.jpg": "jobs/gallery-7.jpg",
    # careers
    "figma/career-ux-designer.jpg": "careers/ux-designer.jpg",
    "figma/career-product-manager.jpg": "careers/product-manager.jpg",
    "figma/career-marketing-strategist.jpg": "careers/marketing-strategist.jpg",
    "figma/career-media-communication.jpg": "careers/media-communication.jpg",
    "figma/career-sewers-hand.jpg": "careers/sewers-hand.jpg",
    "figma/career-bakers.jpg": "careers/bakers.jpg",
    "figma/career-landscaping.jpg": "careers/landscaping.jpg",
    "figma/career-credit-checkers.jpg": "careers/credit-checkers.jpg",
    "figma/career-electrical-drafters.jpg": "careers/electrical-drafters.jpg",
    "figma/career-technical-writers.jpg": "careers/technical-writers.jpg",
    # portal / assessments
    "figma/portal-user-avatar.png": "portal/default-user-avatar.png",
    "figma/portal-careers-icon.svg": "portal/careers-icon.svg",
    "figma/learning-quiz-1.jpg": "assessments/learning-quiz-1.jpg",
    "figma/learning-quiz-2.jpg": "assessments/learning-quiz-2.jpg",
    "figma/missing-asset.png": "brand/placeholder.png",
}


def build_url_map() -> dict[str, str]:
    return {f"/images/{k}": f"/images/{v}" for k, v in SEMANTIC_MAP.items()}


def write_map_file() -> None:
    out = {f"public/images/{k}": f"public/images/{v}" for k, v in SEMANTIC_MAP.items()}
    MAP_FILE.write_text(json.dumps(out, indent=2), encoding="utf-8")
    print(f"Wrote {MAP_FILE} ({len(out)} entries)")


def move_files() -> list[str]:
    errors: list[str] = []
    for old_rel, new_rel in SEMANTIC_MAP.items():
        src = IMAGES / old_rel
        dst = IMAGES / new_rel
        if not src.is_file():
            errors.append(f"Missing source: {src}")
            continue
        dst.parent.mkdir(parents=True, exist_ok=True)
        if dst.exists() and dst.resolve() != src.resolve():
            # same target from duplicate mapping
            pass
        shutil.move(str(src), str(dst))
    return errors


def replace_in_tree() -> None:
    url_map = build_url_map()
    # longest paths first to avoid partial replacements
    items = sorted(url_map.items(), key=lambda x: len(x[0]), reverse=True)
    dirs = [ROOT / "src", ROOT / "scripts", ROOT / "public" / "images"]
    for d in dirs:
        if not d.exists():
            continue
        for f in d.rglob("*"):
            if f.is_file() and f.suffix in {
                ".vue",
                ".js",
                ".py",
                ".json",
                ".css",
                ".html",
                ".md",
            }:
                if f.name == "image-rename-map.json":
                    continue
                text = f.read_text(encoding="utf-8")
                orig = text
                for old, new in items:
                    text = text.replace(old, new)
                text = text.replace("/images", "/images")
                text = text.replace("public/images", "public/images")
                if text != orig:
                    f.write_text(text, encoding="utf-8")
                    print(f"Updated {f.relative_to(ROOT)}")


def remove_figma_dir() -> None:
    if not FIGMA.exists():
        return
    remaining = list(FIGMA.iterdir())
    # move unreferenced assets to archive
    archive = IMAGES / "_archive"
    if remaining:
        archive.mkdir(parents=True, exist_ok=True)
        for p in remaining:
            if p.name in {".DS_Store"}:
                p.unlink(missing_ok=True)
                continue
            dest = archive / p.name
            shutil.move(str(p), str(dest))
            print(f"Archived unreferenced: {p.name}")
    if FIGMA.exists():
        try:
            FIGMA.rmdir()
        except OSError:
            shutil.rmtree(FIGMA)
    print("Removed public/images/")


def write_asset_manifest() -> None:
    manifest_path = IMAGES / "asset-manifest.json"
    semantic_old = FIGMA / "semantic-paths.json"
    keys: dict[str, str] = {}
    if semantic_old.exists():
        raw = json.loads(semantic_old.read_text(encoding="utf-8"))
        url_map = build_url_map()
        for key, path in raw.items():
            keys[key] = url_map.get(path, path.replace("/images/", "/images/"))
    else:
        for k, v in SEMANTIC_MAP.items():
            keys[k.replace("figma/", "").split("/")[-1]] = f"/images/{v}"
    manifest_path.write_text(json.dumps(keys, indent=2), encoding="utf-8")
    print(f"Wrote {manifest_path}")


def main() -> None:
    write_map_file()
    errs = move_files()
    if errs:
        for e in errs:
            print(f"WARN: {e}")
    replace_in_tree()
    write_asset_manifest()
    remove_figma_dir()
    print("Done.")


if __name__ == "__main__":
    main()
