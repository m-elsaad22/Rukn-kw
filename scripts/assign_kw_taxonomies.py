#!/usr/bin/env python3
"""Bind every Kuwait article to its city and a 3-level category tree.

Each published post gets:
  cities: governorate term (capital / hawalli / ...)
  categories:
    - family (خدمات التنظيف)
    - service (تنظيف الشقق)
    - family-in-city (خدمات التنظيف في الكويت)

Creates any missing category with an Arabic description.
Does not write Rank Math titles. Does not publish the 24 duplicate drafts.
"""
from __future__ import annotations

import json
import sys
import time
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parent))
from kw_cities import CITIES, parse_slug
from kw_service_facts import FACTS, FAMILIES, family_of
from wp_kw_client import rest

ROOT = Path(__file__).resolve().parent
CATALOG = ROOT / "kw_posts_catalog.json"
PROGRESS = ROOT / "tax_assign_progress.json"

CITY_TERM_SLUG = {
    "kuwait": "capital",
    "hawalli": "hawalli",
    "farwaniya": "farwaniya",
    "mubarak-al-kabeer": "mubarak-al-kabeer",
    "al-ahmadi": "al-ahmadi",
    "al-jahra": "al-jahra",
}

FAM_SLUG = {
    "cleaning": "cleaning-services",
    "maintenance": "maintenance-services",
    "leaks": "leak-detection-insulation",
    "reno": "restoration-inspection",
    "install": "installation-finishing",
    "garden": "landscaping-services",
    "moving": "moving-storage",
    "solar": "solar-energy",
    "pest": "pest-control-sterilization",
    "tech": "craftsmen-technicians",
    "ship": "shipping-services",
    "paint": "painting-decor",
    "elec": "electrical-plumbing",
    "ac": "ac-cooling",
}

FAM_DESC = {
    "cleaning": "خدمات التنظيف في الكويت: منازل وفلل وشقق وخزانات ومفروشات. المادة تُختبر على الرخام والخشب قبل التعميم، والخزان مسار مستقل عن مسح الغرف.",
    "maintenance": "خدمات الصيانة في الكويت: أعطال يومية وعقود دورية للمنازل والمباني. العطل يُكتب بالصور قبل استبدال القطعة، والسلامة قبل الشكل.",
    "leaks": "كشف التسربات والعزل في الكويت: البقعة مكان ظهور الماء لا مكان المصدر. قياس بلا تكسير أولاً، ثم نطاق مكتوب بالدينار بعد المعاينة.",
    "reno": "الترميم والفحص في الكويت: الشروخ والرطوبة والبيارة قبل التشطيب الجديد. لا دهان فوق مصدر مفتوح.",
    "install": "التركيب والتشطيبات في الكويت: قياس وقاعدة وخامة تناسب الحر والغبار. الكاميرات والأبواب والشتر والخزانات تبدأ بالمعاينة لا بالكتالوج.",
    "garden": "تنسيق الحدائق في الكويت: ري وملوحة وظل. العشب يوم التسليم ليس اختبار أغسطس، والميول بعيداً عن البيت.",
    "moving": "النقل والتخزين في الكويت: حماية الرخام والأبواب والمصعد جزء من الاتفاق. الترقيم قبل الرفع.",
    "solar": "الطاقة الشمسية في الكويت: الظل والغبار على السطح قبل عدد الألواح. الهيكل لا يُثبَّت فوق عزل مثقوب.",
    "pest": "مكافحة الحشرات والتعقيم في الكويت: المصدر في المجلى أو المنهل أو الحوش. إغلاق الشق والطعام قبل المادة.",
    "tech": "الحرفيون والفنيون في الكويت: سباكة وكهرباء ونجارة وفتح أبواب. حدود التخصص تُعلن قبل فك الجدار أو القفل.",
    "ship": "الشحن من وإلى الكويت: وثائق ووزن حجمي وتغليف. السعر لا يُخمَّن من صورة الكرتون.",
    "paint": "الدهانات والديكور في الكويت: التحضير تحت إضاءة المكان. الواجهة صباحاً حتى لا تجف الطبقة في الظهيرة.",
    "elec": "الكهرباء والسباكة في الكويت: عزل اللوحة أو المحبس قبل الفك. الفيش الساخن زيارة لا مشترك أكبر.",
    "ac": "التكييف والتبريد في الكويت: غسيل زعانف وميل تصريف وقراءة مكتوبة قبل الشحن.",
}


def load_categories() -> dict:
    out = {}
    page = 1
    while True:
        rows = rest(f"/wp/v2/categories&per_page=100&page={page}", timeout=40)
        if not rows:
            break
        for c in rows:
            out[c["slug"]] = c
        if len(rows) < 100:
            break
        page += 1
    return out


def load_cities() -> dict:
    return {c["slug"]: c for c in rest("/wp/v2/cities&per_page=100", timeout=40)}


def upsert_category(by_slug: dict, name: str, slug: str, parent: int, description: str) -> int:
    existing = by_slug.get(slug)
    if existing:
        have_desc = (existing.get("description") or "").strip()
        need = (
            existing.get("name") != name
            or int(existing.get("parent") or 0) != int(parent or 0)
            or have_desc == ""
        )
        if need:
            updated = rest(
                f"/wp/v2/categories/{existing['id']}",
                method="POST",
                body={"name": name, "slug": slug, "parent": int(parent or 0), "description": description},
                timeout=40,
            )
            by_slug[slug] = updated
            return int(updated["id"])
        return int(existing["id"])
    created = rest(
        "/wp/v2/categories",
        method="POST",
        body={"name": name, "slug": slug, "parent": int(parent or 0), "description": description},
        timeout=40,
    )
    by_slug[created.get("slug") or slug] = created
    by_slug[slug] = created
    print(f"NEW CAT {slug} -> {created['id']}", flush=True)
    return int(created["id"])


def ensure_terms(by_slug: dict) -> dict:
    fam_ids = {}
    for fam, slug in FAM_SLUG.items():
        fam_ids[fam] = upsert_category(by_slug, FAMILIES[fam], slug, 0, FAM_DESC[fam])
    svc_ids = {}
    for i, (service_slug, spec) in enumerate(FACTS.items(), 1):
        desc = (
            f"تصنيف {spec['noun']} عبر محافظات الكويت الست. {spec['problem']} "
            f"الجمهور: {spec['audience']}. كل محافظة مقال مستقل بعد المعاينة بالدينار الكويتي."
        )
        svc_ids[service_slug] = upsert_category(
            by_slug, spec["noun"], f"svc-{service_slug}", fam_ids[spec["family"]], desc
        )
        if i % 80 == 0:
            print(f"SVC {i}/{len(FACTS)}", flush=True)
    famcity_ids = {}
    for fam, fam_name in FAMILIES.items():
        for city_key, city in CITIES.items():
            name = f"{fam_name} في {city['name']}"
            desc = (
                f"{fam_name} داخل {city['label']}. {city['buildings']} {city['climate']} "
                f"المقالات مربوطة بهذه المحافظة فقط."
            )
            famcity_ids[(fam, city_key)] = upsert_category(
                by_slug, name, f"fam-{fam}-{city_key}", fam_ids[fam], desc
            )
    return {"fam": fam_ids, "svc": svc_ids, "famcity": famcity_ids}


def wanted_for(slug: str, ids: dict, city_terms: dict) -> tuple[list[int], list[int]]:
    svc, city_key = parse_slug(slug)
    city_slug = CITY_TERM_SLUG.get(city_key)
    city_id = int(city_terms[city_slug]["id"]) if city_slug in city_terms else None
    spec = FACTS.get(svc)
    fam = (spec or {}).get("family") or family_of(svc)
    cats = []
    if fam in ids["fam"]:
        cats.append(ids["fam"][fam])
    if svc in ids["svc"]:
        cats.append(ids["svc"][svc])
    if (fam, city_key) in ids["famcity"]:
        cats.append(ids["famcity"][(fam, city_key)])
    cats = list(dict.fromkeys(cats))
    cities = [city_id] if city_id else []
    return cats, cities


def incomplete_services(by_slug: dict) -> set[str]:
    need = set()
    for slug in FACTS:
        key = f"svc-{slug}"
        c = by_slug.get(key)
        if not c or int(c.get("count") or 0) < 6:
            need.add(slug)
    return need


def assign(ids: dict, city_terms: dict, only_services: set[str] | None) -> dict:
    rows = json.loads(CATALOG.read_text())["results"]
    done = set()
    if PROGRESS.exists():
        done = set(json.loads(PROGRESS.read_text()).get("done") or [])
    updated = skipped = 0
    failed = []
    for r in rows:
        pid = int(r["ID"])
        slug = r["post_name"]
        svc, _city = parse_slug(slug)
        if only_services is not None and svc not in only_services:
            skipped += 1
            continue
        if pid in done:
            skipped += 1
            continue
        cats, cities = wanted_for(slug, ids, city_terms)
        if not cats and not cities:
            skipped += 1
            continue
        body = {}
        if cats:
            body["categories"] = cats
        if cities:
            body["cities"] = cities
        try:
            rest(f"/wp/v2/posts/{pid}", method="POST", body=body, timeout=30)
            done.add(pid)
            updated += 1
            time.sleep(0.12)
            if updated % 25 == 0:
                PROGRESS.write_text(json.dumps({"done": sorted(done)}))
                print(f"POST {updated} {slug} cats={cats} city={cities}", flush=True)
        except Exception as e:
            failed.append({"id": pid, "slug": slug, "err": str(e)[:220]})
            print(f"FAIL {pid} {slug}: {e}", flush=True)
            time.sleep(2)
    PROGRESS.write_text(json.dumps({"done": sorted(done)}))
    return {
        "updated": updated,
        "skipped": skipped,
        "n_failed": len(failed),
        "failed": failed[:15],
        "done": len(done),
    }


def main():
    print("=== cities ===", flush=True)
    city_terms = load_cities()
    print({k: v["id"] for k, v in city_terms.items()}, flush=True)
    print("=== categories ===", flush=True)
    by_slug = load_categories()
    print("loaded", len(by_slug), flush=True)
    print("=== ensure terms ===", flush=True)
    ids = ensure_terms(by_slug)
    need = incomplete_services(by_slug)
    print(f"services still incomplete: {len(need)}", flush=True)
    print("=== assign ===", flush=True)
    result = assign(ids, city_terms, need if need else None)
    print(result, flush=True)
    print("done", flush=True)


if __name__ == "__main__":
    raise SystemExit(main() or 0)
