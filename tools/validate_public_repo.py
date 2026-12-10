from __future__ import annotations
import json
import re
import subprocess
from pathlib import Path

from validate_holoscope_release import validate_holoscope_release

ROOT = Path(__file__).resolve().parents[1]
DISPLAY_NAME_CONFIG = ROOT / "config/portfolio-display-names.json"

FORBIDDEN_EXACT = {
    ".env",
    "config.php",
    "user.ini",
    "admin.local.php",
    "config.local.php",
}

FORBIDDEN_PARTS = {
    ".git",
    ".installer",
    "runtime",
    "operator",
}

FORBIDDEN_PREFIXES = (
    "characters/",
    "apps/yorei/schema/",
    "holoca/",
    "holoscope/",
    "shisha/",
    "secret/",
)

YOREI_ROOT = "apps/yorei/"
YOREI_PUBLIC_ROOT = "apps/yorei/public/"
AQUARIUM_ROOT = "apps/aquarium/"
AQUARIUM_PUBLIC_ROOT = "apps/aquarium/public/"
HOLOCA_ROOT = "services/holoca/"
HOLOCA_PUBLIC_ROOT = "services/holoca/public/"
HOLOSCOPE_ROOT = "services/holoscope/"
HOLOSCOPE_PUBLIC_ROOT = "services/holoscope/public/"
HOLOSCOPE_RELEASE_ROOT = "services/holoscope/release/"
EXPECTED_STAGE5_HOLOSCOPE_TREE = "f4b6133eab331a3d7db31e799c5d20dd3be2f095"
EXPECTED_STAGE5_HOLOSCOPE_FILE_COUNT = 87
CHEATSHEET_ROOT = "tools/cheatsheet/"
EXPECTED_STAGE9_CHEATSHEET_TREE = "9af9ecef421fcbf7329a9a9c1e23d8a1bae30d9a"
EXPECTED_STAGE9_CHEATSHEET_FILE_COUNT = 9
SHISHA_ROOT = "services/shisha/"
SHISHA_PUBLIC_ROOT = "services/shisha/public/"
EXPECTED_STAGE6_SHISHA_TREE = "ffa73f956069ac9f4189505e49957434e8bf74e2"
EXPECTED_STAGE6_SHISHA_FILE_COUNT = 16
SECRET_ROOM_ROOT = "apps/secret-room/"
SECRET_ROOM_PUBLIC_ROOT = "apps/secret-room/public/"
EXPECTED_STAGE7_SECRET_TREE = "c778ee30cac4737b1a4dcf0aec65241ece41ea20"
EXPECTED_STAGE7_SECRET_FILE_COUNT = 7

REQUIRED_STAGE1_FILES = {
    "index.html",
    "index-style.css",
    "index-script.js",
    "profile/index.html",
    "tools/anagram/index.html",
    "tools/actress-finder/index.html",
    "tools/cheatsheet/index.html",
    "tools/location-csv-checker/index.html",
    "tools/maze-maker/index.html",
    "tools/pixel-art-maker/index.html",
    "tools/word-generator/index.html",
    "works/dqb2/index.html",
    "works/formula-stratum-world/index.html",
    "works/madori/index.html",
    "works/prime-dot-art/index.html",
    "works/sphere/index.html",
}

REQUIRED_STAGE2_YOREI_FILES = {
    "apps/yorei/public/auth-page.css",
    "apps/yorei/public/auth-page.js",
    "apps/yorei/public/auth.html",
    "apps/yorei/public/auth.js",
    "apps/yorei/public/card-render.js",
    "apps/yorei/public/cards.html",
    "apps/yorei/public/cards.js",
    "apps/yorei/public/common.css",
    "apps/yorei/public/config.js",
    "apps/yorei/public/dictionaries.html",
    "apps/yorei/public/dictionaries.js",
    "apps/yorei/public/edit.html",
    "apps/yorei/public/edit.js",
    "apps/yorei/public/index.html",
    "apps/yorei/public/my-cards.html",
    "apps/yorei/public/my-cards.js",
    "apps/yorei/public/my-dicts.html",
    "apps/yorei/public/my-dicts.js",
    "apps/yorei/public/my.css",
    "apps/yorei/public/nav.js",
    "apps/yorei/public/plaza.css",
    "apps/yorei/public/yorei.css",
    "apps/yorei/public/yorei.html",
    "apps/yorei/public/yorei.js",
}

REQUIRED_STAGE3_AQUARIUM_FILES = {
    "apps/aquarium/public/aquarium.css",
    "apps/aquarium/public/aquarium.js",
    "apps/aquarium/public/aquarium.php",
    "apps/aquarium/public/index.php",
}

REQUIRED_STAGE4_HOLOCA_FILES = {
    "services/holoca/public/card_search_api.php",
    "services/holoca/public/holoca.css",
    "services/holoca/public/holoca.html",
    "services/holoca/public/holoca.js",
    "services/holoca/public/index.html",
}

EXPECTED_STAGE4_HOLOCA_BLOBS = {
    "services/holoca/public/card_search_api.php": "ac4194259e1bfdec98f25ba8a4c904fbd073cb2e",
    "services/holoca/public/holoca.css": "0020d0bf35b18ea9946f7c90ec7db4a0df604002",
    "services/holoca/public/holoca.html": "02eb47013930b19da91af62e0a665dec8c4a3be2",
    "services/holoca/public/holoca.js": "0ca68949ebbea99ff676bf764f8d9a8e73c1a575",
    "services/holoca/public/index.html": "02eb47013930b19da91af62e0a665dec8c4a3be2",
}

REQUIRED_STAGE6_SHISHA_FILES = {
    "services/shisha/public/.htaccess",
    "services/shisha/public/api/facets.php",
    "services/shisha/public/api/shops.php",
    "services/shisha/public/api/stations.php",
    "services/shisha/public/assets/app.css",
    "services/shisha/public/assets/app.js",
    "services/shisha/public/advisor/advisor.css",
    "services/shisha/public/advisor/index.html",
    "services/shisha/public/advisor/privacy.html",
    "services/shisha/public/advisor/terms.html",
    "services/shisha/public/config.example.php",
    "services/shisha/public/includes/bootstrap.php",
    "services/shisha/public/includes/postal-location-map.php",
    "services/shisha/public/index.php",
    "services/shisha/public/flavors/index.html",
    "services/shisha/public/flavors/catalog.json",
}

EXPECTED_STAGE6_SHISHA_BLOBS = {
    "services/shisha/public/.htaccess": "6408a95cff1909367a920ad45d4619aafc102641",
    "services/shisha/public/api/facets.php": "47226ce3db95252efbe7031e3a3d8184cf474fda",
    "services/shisha/public/api/shops.php": "ffb63f1b7e59805d6508e90035d877d611f5982d",
    "services/shisha/public/api/stations.php": "a1dcb038ec12426eea6436a4d25df614b485b92a",
    "services/shisha/public/assets/app.css": "6b10095a157c302059c22244a1c22f2ab87091b2",
    "services/shisha/public/assets/app.js": "2d32d955124ae589610b41bc336c7010815892bb",
    "services/shisha/public/advisor/advisor.css": "9c5c03343110e75b22a648ea35d418d2161d2068",
    "services/shisha/public/advisor/index.html": "ccc8c4f58d3a6738734ec936c4758049178bdb18",
    "services/shisha/public/advisor/privacy.html": "fdfff1d200dcab72885442ee87d2afaba2e10500",
    "services/shisha/public/advisor/terms.html": "1362890a443662f7132e205c2b20ced9bf549524",
    "services/shisha/public/config.example.php": "a45bee891e8ea336b414ab415ddf27b22b4faef8",
    "services/shisha/public/includes/bootstrap.php": "922d9948617b7f0cc3561c4c96686363c868fe8f",
    "services/shisha/public/includes/postal-location-map.php": "dd058d818928bc73bac1ea90bcbdb97ddea41703",
    "services/shisha/public/index.php": "97478df1c2536682acbe1cc8f3e5278ca4f6ef14",
    "services/shisha/public/flavors/index.html": "522f508f4c26da25bf45414c7c8b44f9762e23ee",
    "services/shisha/public/flavors/catalog.json": "3c9dca23b5c4961b1390981c8e5503dbb95219cd",
}

REQUIRED_STAGE7_SECRET_FILES = {
    "apps/secret-room/public/Hamigaki.png",
    "apps/secret-room/public/Kusarigama.png",
    "apps/secret-room/public/check.php",
    "apps/secret-room/public/index.html",
    "apps/secret-room/public/secret-effects.js",
    "apps/secret-room/public/secret.css",
    "apps/secret-room/public/secret.js",
}

EXPECTED_STAGE7_SECRET_BLOBS = {
    "apps/secret-room/public/Hamigaki.png": "646a28d3c35c8c51ae397d06c7dc03e6a87fcf33",
    "apps/secret-room/public/Kusarigama.png": "97e294dc4306b0da6bf26bfd906c3717350d9002",
    "apps/secret-room/public/check.php": "b37fff8c8e5793cd2b2b896527b5d9d44734de8d",
    "apps/secret-room/public/index.html": "432dcbcbde133db2c8d602f8df7b34af85e29c51",
    "apps/secret-room/public/secret-effects.js": "4810f9ecbdd1704ed3764272756c2ef6d2dcee75",
    "apps/secret-room/public/secret.css": "957e37f1926f8828c2c7bcaaa15beed7fac6a1eb",
    "apps/secret-room/public/secret.js": "99be18f8e3f2ef85b2066e6deab853e039d37f15",
}

TEXT_SUFFIXES = {
    ".html",
    ".htm",
    ".css",
    ".js",
    ".mjs",
    ".json",
    ".md",
    ".txt",
    ".py",
    ".yml",
    ".yaml",
    ".xml",
    ".csv",
    ".tsv",
    ".php",
}

SECRET_PATTERNS = [
    re.compile(r"-----BEGIN (?:RSA |EC |OPENSSH )?PRIVATE KEY-----"),
    # A bundled CSS-selector table contains password:"[type=password]".
    # This exact selector is not a credential; retain rejection of real literals.
    re.compile(r"(?i)\bpassword\b\s*[:=]\s*['\"](?!\[type=password\]['\"])[^'\"]{8,}['\"]"),
    re.compile(r"(?i)\b(?:passwd|api[_-]?key|access[_-]?token|secret[_-]?key)\b\s*[:=]\s*['\"][^'\"]{8,}['\"]"),
]


def fail(message: str) -> None:
    raise SystemExit(f"ERROR: {message}")


def tracked_paths() -> list[Path]:
    result = subprocess.run(
        ["git", "ls-files", "-z"],
        cwd=ROOT,
        check=True,
        capture_output=True,
    )
    return [ROOT / item.decode("utf-8") for item in result.stdout.split(b"\0") if item]


def git_blob_sha(path: Path) -> str:
    result = subprocess.run(
        ["git", "hash-object", path.relative_to(ROOT).as_posix()],
        cwd=ROOT,
        check=True,
        capture_output=True,
        text=True,
    )
    return result.stdout.strip()


def git_tree_sha(rel_path: str) -> str:
    result = subprocess.run(
        ["git", "rev-parse", f"HEAD:{rel_path}"],
        cwd=ROOT,
        check=True,
        capture_output=True,
        text=True,
    )
    return result.stdout.strip()


def main() -> None:
    display_name_config = json.loads(DISPLAY_NAME_CONFIG.read_text(encoding="utf-8"))
    display_works = display_name_config.get("works", [])
    if display_name_config.get("schemaVersion") != 1 or not isinstance(display_works, list):
        fail("portfolio display-name config schema is invalid")
    if not all(isinstance(work, dict) for work in display_works):
        fail("portfolio display-name entry must be an object")

    # A work can have exactly one public-facing genre. Unlisted works remain
    # registered but must not appear in the visible homepage directory.
    allowed_genres = ("web-tool", "website", "distribution", "exhibit")
    expected_genre_counts = {
        "web-tool": 16, "website": 8, "distribution": 7, "exhibit": 2,
    }
    visible_works = [work for work in display_works if work.get("listed", True) is True]
    observed_genre_counts = {
        genre: sum(work.get("genre") == genre for work in visible_works)
        for genre in allowed_genres
    }
    if observed_genre_counts != expected_genre_counts:
        fail(f"portfolio genre allocation differs from the approved list: {observed_genre_counts}")
    seen_numbers: set[str] = set()
    seen_ids: set[str] = set()
    seen_routes: set[str] = set()
    portfolio_index = (ROOT / "index.html").read_text(encoding="utf-8")
    expected_count_marker = f'<span id="projectCount">{len(visible_works)}</span>'
    if expected_count_marker not in portfolio_index:
        fail(f"portfolio projectCount does not match visible works: expected {len(visible_works)}")
    if "data-categories=" in portfolio_index:
        fail("portfolio still contains overlapping legacy categories")
    filters = re.findall(r'<button type="button" data-filter="([^"]+)"', portfolio_index)
    if filters != ["all", *allowed_genres]:
        fail(f"portfolio filters must correspond to the four exclusive genres: {filters}")

    expected_rows: set[tuple[str, str, str, str]] = set()
    for work in display_works:
        number = str(work.get("number", ""))
        project_id = str(work.get("projectId", ""))
        japanese_name = str(work.get("japaneseName", ""))
        english_name = str(work.get("englishName", ""))
        route = str(work.get("route", ""))
        genre = work.get("genre")
        listed = work.get("listed", True)
        if not all((number, project_id, japanese_name, english_name, route)):
            fail(f"portfolio display-name entry has blank fields: {work!r}")
        if number in seen_numbers or project_id in seen_ids or route in seen_routes:
            fail(f"portfolio display-name entry is duplicated: {work!r}")
        if genre not in allowed_genres:
            fail(f"portfolio work must have exactly one approved genre: {work!r}")
        if type(listed) is not bool:
            fail(f"portfolio listed must be a boolean: {work!r}")
        seen_numbers.add(number)
        seen_ids.add(project_id)
        seen_routes.add(route)
        if listed:
            expected_rows.add((genre, route, number, japanese_name))

    found_rows = re.findall(
        r'<a class="project-row" data-genre="([^"]+)" href="([^"]+)" role="listitem">'
        r'<span>([^<]+)</span><strong>([^<]+)</strong>',
        portfolio_index,
    )
    if len(found_rows) != len(visible_works) or set(found_rows) != expected_rows:
        fail("portfolio rows differ from registered, listed works and exclusive genres")
    if len(found_rows) != len(set(found_rows)):
        fail("portfolio contains duplicate index rows")
    # Numeric identifiers are the public directory's stable reading order.
    # Grouping HTML by genre makes the printed numbers jump (000 -> 006),
    # even though each interactive filter already matches data-genre.
    ordered_numbers = [int(row[2]) for row in found_rows]
    if ordered_numbers != sorted(ordered_numbers):
        fail("portfolio index must be displayed in ascending project number order")
    hidden = [work for work in display_works if work.get("listed", True) is False]
    if {work.get("projectId") for work in hidden} != {"ai-judgement-lab", "prime-dot-art", "actress-finder"}:
        fail("only the approved retired/hidden works may be absent from the homepage index")

    # Retired works remain in the legacy city inventory for map coordinate
    # integrity, but must never be offered as clickable buildings or listings.
    city_projects = json.loads((ROOT / "portfolio-city/data/projects.json").read_text(encoding="utf-8"))["projects"]
    for retired_id in ("prime-dot-art", "actress-finder"):
        registered = [item for item in city_projects if item.get("id") == retired_id]
        if len(registered) != 1 or registered[0].get("listed") is not False:
            fail(f"retired Portfolio City work is still listed: {retired_id}")
    city_runtime = (ROOT / "portfolio-city/city.js").read_text(encoding="utf-8")
    if "projectPayload.projects.filter((project) => project.listed !== false)" not in city_runtime:
        fail("Portfolio City does not filter delisted projects")

    # Japanese copy and homepage/profile layout contract (2026-10-22).
    # Check specific approved UI decisions instead of rejecting grammatical
    # Japanese commas across arbitrary text, source code, or quotations.
    featured_section = portfolio_index.split('<div class="featured-list">', 1)
    if len(featured_section) != 2:
        fail("portfolio featured section is missing")
    featured_links = re.findall(
        r'class="featured-work__link" href="([^"]+)"',
        featured_section[1].split("</section>", 1)[0],
    )
    expected_featured = [
        "/pose-studio/",
        "/reference-shape-editor-pwa/",
        "/minimalizer/",
    ]
    if featured_links != expected_featured:
        fail(f"portfolio featured works must be Pose/Shape/Minimalizer: {featured_links}")
    for stale in ("システムエンジニア 4年", ">About<", "Selected / 03"):
        if stale in portfolio_index:
            fail(f"obsolete portfolio copy remains: {stale}")
    profile_html = (ROOT / "profile/index.html").read_text(encoding="utf-8")
    for stale in (
        "システムエンジニア 4年",
        'class="profile-intro__lead"',
        "最初の制作物は、Visual Basicの脱出ゲーム。",
        "「アプリ」だけでなく、仕組みそのものへ。",
        "From first build to now",
    ):
        if stale in profile_html:
            fail(f"obsolete profile copy remains: {stale}")
    for required in ("学生時代", "システム開発と運用", "最近の個人開発"):
        if required not in profile_html:
            fail(f"profile timeline is missing its Japanese section: {required}")
    homepage_css = (ROOT / "index-style.css").read_text(encoding="utf-8")
    profile_css = (ROOT / "profile/d_profile.css").read_text(encoding="utf-8")
    if ".recent-section .section-heading h2" not in homepage_css:
        fail("recent updates heading must retain its compact type scale")
    if "font-size: clamp(1.8rem, 4.5vw, 3.3rem)" not in profile_css:
        fail("profile name must retain its compact type scale")

    tracked = tracked_paths()
    tracked_rel = {path.relative_to(ROOT).as_posix() for path in tracked}

    missing_stage1 = sorted(REQUIRED_STAGE1_FILES - tracked_rel)
    if missing_stage1:
        fail("missing required Stage 1 files: " + ", ".join(missing_stage1))

    missing_yorei = sorted(REQUIRED_STAGE2_YOREI_FILES - tracked_rel)
    if missing_yorei:
        fail("missing required Stage 2 YOREI files: " + ", ".join(missing_yorei))

    missing_aquarium = sorted(REQUIRED_STAGE3_AQUARIUM_FILES - tracked_rel)
    if missing_aquarium:
        fail("missing required Stage 3 AQUARIUM files: " + ", ".join(missing_aquarium))

    missing_holoca = sorted(REQUIRED_STAGE4_HOLOCA_FILES - tracked_rel)
    if missing_holoca:
        fail("missing required Stage 4 HOLOCA files: " + ", ".join(missing_holoca))

    missing_shisha = sorted(REQUIRED_STAGE6_SHISHA_FILES - tracked_rel)
    if missing_shisha:
        fail("missing required Stage 6 SHISHA files: " + ", ".join(missing_shisha))

    missing_secret = sorted(REQUIRED_STAGE7_SECRET_FILES - tracked_rel)
    if missing_secret:
        fail("missing required Stage 7 SECRET files: " + ", ".join(missing_secret))

    holoscope_files = sorted(rel for rel in tracked_rel if rel.startswith(HOLOSCOPE_PUBLIC_ROOT))
    if len(holoscope_files) != EXPECTED_STAGE5_HOLOSCOPE_FILE_COUNT:
        fail(
            "Stage 5 HoloScope public shell file-count mismatch: "
            f"expected {EXPECTED_STAGE5_HOLOSCOPE_FILE_COUNT}, got {len(holoscope_files)}"
        )

    for rel_text in sorted(tracked_rel):
        if rel_text.startswith(FORBIDDEN_PREFIXES):
            fail(f"deferred/private surface is not allowed in Stage 5: {rel_text}")

        if rel_text.startswith(YOREI_ROOT):
            if not rel_text.startswith(YOREI_PUBLIC_ROOT):
                fail(f"non-public YOREI surface is not allowed: {rel_text}")
            if rel_text not in REQUIRED_STAGE2_YOREI_FILES:
                fail(f"unreviewed YOREI public file is not allowed: {rel_text}")

        if rel_text.startswith(AQUARIUM_ROOT):
            if not rel_text.startswith(AQUARIUM_PUBLIC_ROOT):
                fail(f"non-public AQUARIUM surface is not allowed: {rel_text}")
            if rel_text not in REQUIRED_STAGE3_AQUARIUM_FILES:
                fail(f"unreviewed AQUARIUM public file is not allowed: {rel_text}")

        if rel_text.startswith(HOLOCA_ROOT):
            if not rel_text.startswith(HOLOCA_PUBLIC_ROOT):
                fail(f"non-public HOLOCA surface is not allowed: {rel_text}")
            if rel_text not in REQUIRED_STAGE4_HOLOCA_FILES:
                fail(f"unreviewed HOLOCA public file is not allowed: {rel_text}")

        if rel_text.startswith(HOLOSCOPE_ROOT):
            if not (rel_text.startswith(HOLOSCOPE_PUBLIC_ROOT) or rel_text.startswith(HOLOSCOPE_RELEASE_ROOT)):
                fail(f"non-public HoloScope surface is not allowed: {rel_text}")

        if rel_text.startswith(SHISHA_ROOT):
            if not rel_text.startswith(SHISHA_PUBLIC_ROOT):
                fail(f"non-public SHISHA surface is not allowed: {rel_text}")
            if rel_text not in REQUIRED_STAGE6_SHISHA_FILES:
                fail(f"unreviewed SHISHA public file is not allowed: {rel_text}")

        if rel_text.startswith(SECRET_ROOM_ROOT):
            if not rel_text.startswith(SECRET_ROOM_PUBLIC_ROOT):
                fail(f"non-public SECRET surface is not allowed: {rel_text}")
            if rel_text not in REQUIRED_STAGE7_SECRET_FILES:
                fail(f"unreviewed SECRET public file is not allowed: {rel_text}")

    actual_holoscope_tree = git_tree_sha("services/holoscope/public")
    if actual_holoscope_tree != EXPECTED_STAGE5_HOLOSCOPE_TREE:
        fail(
            "Stage 5 HoloScope locked-source tree mismatch: "
            f"expected {EXPECTED_STAGE5_HOLOSCOPE_TREE}, got {actual_holoscope_tree}"
        )

    holoscope_home = (ROOT / "services/holoscope/public/templates/pages/home.php").read_text(encoding="utf-8")
    holoscope_css = (ROOT / "services/holoscope/public/assets/css/editorial.css").read_text(encoding="utf-8")
    holoscope_htaccess = (ROOT / "services/holoscope/public/.htaccess").read_text(encoding="utf-8")
    for marker in ('class="observatory-brief"', 'id="observatoryBriefTitle"', 'class="observatory-axes"', 'class="observation-flow"'):
        if marker not in holoscope_home:
            fail(f"HoloScope Stage 9 portfolio marker missing: {marker}")
    for marker in (".observatory-brief", ".observatory-axes", ".observation-flow"):
        if marker not in holoscope_css:
            fail(f"HoloScope Stage 9 responsive marker missing: {marker}")
    route_rule = "RewriteRule ^(?:streams|members|learning|articles|generations|games|events|series|stats|admin)(?:/.*)?$ index.php [QSA,L,NC]"
    if route_rule not in holoscope_htaccess:
        fail("HoloScope Stage 9 application-route precedence rule missing")
    if holoscope_htaccess.index("Internal application resources") > holoscope_htaccess.index("Current application routes"):
        fail("HoloScope internal-resource deny must precede Stage 9 application route precedence")

    release_failures = validate_holoscope_release()
    if release_failures:
        fail("HoloScope reviewed release validation failed: " + "; ".join(release_failures))

    cheatsheet_files = sorted(rel for rel in tracked_rel if rel.startswith(CHEATSHEET_ROOT))
    if len(cheatsheet_files) != EXPECTED_STAGE9_CHEATSHEET_FILE_COUNT:
        fail(
            "Stage 9 technical cheatsheet file-count mismatch: "
            f"expected {EXPECTED_STAGE9_CHEATSHEET_FILE_COUNT}, got {len(cheatsheet_files)}"
        )

    actual_cheatsheet_tree = git_tree_sha("tools/cheatsheet")
    if actual_cheatsheet_tree != EXPECTED_STAGE9_CHEATSHEET_TREE:
        fail(
            "Stage 9 technical cheatsheet tree mismatch: "
            f"expected {EXPECTED_STAGE9_CHEATSHEET_TREE}, got {actual_cheatsheet_tree}"
        )

    cheatsheet_html = (ROOT / "tools/cheatsheet/index.html").read_text(encoding="utf-8")
    cheatsheet_css = (ROOT / "tools/cheatsheet/cheatsheet.css").read_text(encoding="utf-8")
    cheatsheet_js = (ROOT / "tools/cheatsheet/cheatsheet.js").read_text(encoding="utf-8")
    for marker in (
        'id="referenceBriefTitle"', 'class="reference-flow"',
        'data-scope="python"', 'data-scope="web"',
        'id="clearSearch"', 'aria-keyshortcuts="/"',
    ):
        if marker not in cheatsheet_html:
            fail(f"Technical cheatsheet Stage 9 presentation marker missing: {marker}")
    for marker in (
        "const scopeDefinitions", "new URLSearchParams", "history.replaceState",
        "event.key === '/'", "event.key === 'Escape'", "function clearConditions()",
    ):
        if marker not in cheatsheet_js:
            fail(f"Technical cheatsheet Stage 9 interaction marker missing: {marker}")
    for marker in (
        ".reference-brief", ".scope-panel", '.scope-chip[aria-pressed="true"]',
        ".index-nav a[hidden]",
    ):
        if marker not in cheatsheet_css:
            fail(f"Technical cheatsheet Stage 9 responsive marker missing: {marker}")

    cheatsheet_fragments = "".join(
        (ROOT / f"tools/cheatsheet/sections/{index:02}.html").read_text(encoding="utf-8")
        for index in range(1, 7)
    )
    if len(re.findall(r"<section\b", cheatsheet_fragments)) != 28:
        fail("Technical cheatsheet must retain exactly 28 sections")
    tbody_blocks = re.findall(r"<tbody>(.*?)</tbody>", cheatsheet_fragments, flags=re.S)
    row_count = sum(block.count("<tr") for block in tbody_blocks)
    if row_count != 326:
        fail(f"Technical cheatsheet must retain exactly 326 entries, got {row_count}")
    for stale in ("pyscript.net/alpha", "ブラウゞ"):
        if stale in cheatsheet_html or stale in cheatsheet_fragments:
            fail(f"Technical cheatsheet verified stale marker remains: {stale}")
    for current in (
        "Python 3.7以降はLIFO順",
        "https://pyscript.net/releases/2026.7.3/core.css",
        "https://pyscript.net/releases/2026.7.3/core.js",
        'type="py"',
    ):
        if current not in cheatsheet_fragments:
            fail(f"Technical cheatsheet verified Stage 9 correction missing: {current}")

    shisha_files = sorted(rel for rel in tracked_rel if rel.startswith(SHISHA_PUBLIC_ROOT))
    if len(shisha_files) != EXPECTED_STAGE6_SHISHA_FILE_COUNT:
        fail(
            "Stage 6 SHISHA public viewer file-count mismatch: "
            f"expected {EXPECTED_STAGE6_SHISHA_FILE_COUNT}, got {len(shisha_files)}"
        )

    actual_shisha_tree = git_tree_sha("services/shisha/public")
    if actual_shisha_tree != EXPECTED_STAGE6_SHISHA_TREE:
        fail(
            "Stage 6 SHISHA locked-source tree mismatch: "
            f"expected {EXPECTED_STAGE6_SHISHA_TREE}, got {actual_shisha_tree}"
        )

    for rel_text, expected_sha in sorted(EXPECTED_STAGE6_SHISHA_BLOBS.items()):
        actual_sha = git_blob_sha(ROOT / rel_text)
        if actual_sha != expected_sha:
            fail(
                f"SHISHA locked-source blob mismatch: {rel_text}: "
                f"expected {expected_sha}, got {actual_sha}"
            )

    shisha_html = (ROOT / "services/shisha/public/index.php").read_text(encoding="utf-8")
    shisha_css = (ROOT / "services/shisha/public/assets/app.css").read_text(encoding="utf-8")
    for marker in (
        'id="collector"', 'id="liveTitle"',
        'id="pref"', 'id="cities"', 'id="line"', 'id="station"',
        'id="query"', 'id="openAt"', 'id="openNow"', 'id="near"',
        'id="radius"', 'id="search"', 'id="count"', 'id="sort"',
        'id="view"', 'id="results"', 'id="more"',
    ):
        if marker not in shisha_html:
            fail(f"SHISHA Stage 9 presentation/interaction marker missing: {marker}")
    if 'class="project-intro"' in shisha_html:
        fail("SHISHA HTML must not contain project-intro sections")
    for marker in (
        ".site-hero", ".live-interface", "@media(max-width:720px)",
    ):
        if marker not in shisha_css:
            fail(f"SHISHA Stage 9 responsive marker missing: {marker}")

    secret_files = sorted(rel for rel in tracked_rel if rel.startswith(SECRET_ROOM_PUBLIC_ROOT))
    if len(secret_files) != EXPECTED_STAGE7_SECRET_FILE_COUNT:
        fail(
            "Stage 7 SECRET public entrance file-count mismatch: "
            f"expected {EXPECTED_STAGE7_SECRET_FILE_COUNT}, got {len(secret_files)}"
        )

    actual_secret_tree = git_tree_sha("apps/secret-room/public")
    if actual_secret_tree != EXPECTED_STAGE7_SECRET_TREE:
        fail(
            "Stage 7 SECRET locked-source tree mismatch: "
            f"expected {EXPECTED_STAGE7_SECRET_TREE}, got {actual_secret_tree}"
        )

    for rel_text, expected_sha in sorted(EXPECTED_STAGE7_SECRET_BLOBS.items()):
        actual_sha = git_blob_sha(ROOT / rel_text)
        if actual_sha != expected_sha:
            fail(
                f"SECRET locked-source blob mismatch: {rel_text}: "
                f"expected {expected_sha}, got {actual_sha}"
            )

    # The individual encyclopedia homepage uses one colophon, not an About
    # and a separate contact marketing section. Its first issue date is the
    # 2026-09-24 reviewed production edition of 個人大辞典.
    home_html = (ROOT / "index.html").read_text(encoding="utf-8")
    home_css = (ROOT / "index-style.css").read_text(encoding="utf-8")
    for marker in (
        'id="colophon" aria-labelledby="colophon-title"',
        '<h2 class="colophon-section__heading" id="colophon-title">奥付</h2>',
        '<p class="colophon__site-name">個人大辞典</p>',
        '<time datetime="2026-09-24">2026年09月24日</time>',
        'href="/D_PROFILE/d_profile.html">watarionn</a>',
        'href="mailto:watarionn@gmail.com">watarionn@gmail.com</a>',
        'href="https://github.com/watarionn">https://github.com/watarionn</a>',
        '<a href="#colophon">奥付</a>',
    ):
        if marker not in home_html:
            fail(f"Homepage colophon contract marker missing: {marker}")
    for removed in ('id="about"', 'id="contact"', 'href="#about"',
                    'href="#contact"', 'class="about-row"',
                    'class="contact-links"'):
        if removed in home_html:
            fail(f"Legacy About/Contact block remains: {removed}")
    if home_html.count('id="colophon"') != 1:
        fail("Homepage must have exactly one colophon block")
    for selector in (".colophon__site-name", ".colophon__entry",
                     ".colophon__entry a:focus-visible"):
        if selector not in home_css:
            fail(f"Homepage colophon responsive styles missing: {selector}")

    aquarium_php = ROOT / "apps/aquarium/public/aquarium.php"
    aquarium_index = ROOT / "apps/aquarium/public/index.php"
    if aquarium_php.read_bytes() != aquarium_index.read_bytes():
        fail("AQUARIUM index.php must remain byte-identical to aquarium.php")

    aquarium_text = aquarium_php.read_text(encoding="utf-8")
    if "require_once __DIR__ . '/../../config.php';" not in aquarium_text:
        fail("AQUARIUM source must preserve the reviewed private config.php dependency")

    aquarium_js = (ROOT / "apps/aquarium/public/aquarium.js").read_text(encoding="utf-8")
    aquarium_css = (ROOT / "apps/aquarium/public/aquarium.css").read_text(encoding="utf-8")
    for marker in ('<h1>水族館</h1>', 'id="fish-search"', 'id="visible-count"', 'id="random-fish"', 'class="fish-card-trigger"'):
        if marker not in aquarium_text:
            fail(f"AQUARIUM Stage 9 presentation marker missing: {marker}")
    for marker in ("function normalizeText(", "function applyFilter(", "function setScope(", "history.replaceState", "event.key === '/'"):
        if marker not in aquarium_js:
            fail(f"AQUARIUM Stage 9 interaction marker missing: {marker}")
    for marker in ("Stage 9 portfolio framing / Aquarium Field Index", ".explorer", ".scope-switch", ".fish-card-trigger"):
        if marker not in aquarium_css:
            fail(f"AQUARIUM Stage 9 responsive marker missing: {marker}")

    holoca_html = ROOT / "services/holoca/public/holoca.html"
    holoca_index = ROOT / "services/holoca/public/index.html"
    if holoca_html.read_bytes() != holoca_index.read_bytes():
        fail("HOLOCA index.html must remain byte-identical to holoca.html")

    for rel_text, expected_sha in sorted(EXPECTED_STAGE4_HOLOCA_BLOBS.items()):
        actual_sha = git_blob_sha(ROOT / rel_text)
        if actual_sha != expected_sha:
            fail(
                f"HOLOCA locked-source blob mismatch: {rel_text}: "
                f"expected {expected_sha}, got {actual_sha}"
            )

    holoca_api = (ROOT / "services/holoca/public/card_search_api.php").read_text(encoding="utf-8")
    required_api_literals = (
        "$configPath = __DIR__ . '/../../config.php';",
        "$charset = defined('DB_CHARSET')",
        "? (string) DB_CHARSET : 'utf8mb4'",
        "ce.official_id = c.official_id",
        "t.official_id = c.official_id",
        "a.official_id = c.official_id",
        "ce2.official_id = c.official_id",
        "ab.official_id = c.official_id",
        "if (!is_file($configPath))",
        "respond_service_error(503);",
        "'error' => '検索サービスは現在利用できません。',",
        "error_log('HOLOCA card search failed: '",
    )
    for literal in required_api_literals:
        if literal not in holoca_api:
            fail(f"HOLOCA hardened API contract missing: {literal}")
    for stale_join in (
        "ce.card_no = c.card_no", "t.card_no = c.card_no", "a.card_no = c.card_no",
        "ce2.card_no = c.card_no", "ab.card_no = c.card_no",
    ):
        if stale_join in holoca_api:
            fail(f"HOLOCA stale card_no join remains: {stale_join}")

    holoca_js = (ROOT / "services/holoca/public/holoca.js").read_text(encoding="utf-8")
    if "data-card-index" not in holoca_js or "bindSearchResultActions" not in holoca_js:
        fail("HOLOCA search-result event binding hardening is missing")
    if "const cardJson" in holoca_js or "addFromSearch('${cardJson}'" in holoca_js:
        fail("HOLOCA must not embed serialized card JSON in inline event handlers")

    holoca_html_text = holoca_html.read_text(encoding="utf-8")
    holoca_css = (ROOT / "services/holoca/public/holoca.css").read_text(encoding="utf-8")
    for marker in (
        'class="project-intro"', 'id="summary-oshi"', 'id="summary-main"',
        'id="summary-yell"', 'id="deck-health"', 'data-tab="deck"',
        'data-tab="search"', 'aria-hidden="true"',
    ):
        if marker not in holoca_html_text:
            fail(f"HOLOCA Stage 9 presentation marker missing: {marker}")
    for attribute in ("onclick=", "oninput=", "onchange=", "onkeydown=", "onblur=", "onerror="):
        if attribute in holoca_html_text or attribute in holoca_js:
            fail(f"HOLOCA inline event handler remains: {attribute}")
    for marker in (
        "function bindStaticActions()", "function updateDeckHealth()", "function downloadImage()",
        "canvas.toBlob", "aria-current=\"page\"",
        "modal.setAttribute('aria-hidden','false')", "modal.setAttribute('aria-hidden','true')",
    ):
        if marker not in holoca_js:
            fail(f"HOLOCA Stage 9 interaction marker missing: {marker}")
    for marker in ("Stage 9 portfolio framing / HOLOCA Deck Lab", "tbody td::before", ".project-intro-grid"):
        if marker not in holoca_css:
            fail(f"HOLOCA Stage 9 responsive marker missing: {marker}")

    dqb2_html = (ROOT / "works/dqb2/index.html").read_text(encoding="utf-8")
    dqb2_js = (ROOT / "works/dqb2/dqb2.js").read_text(encoding="utf-8")
    dqb2_css = (ROOT / "works/dqb2/dqb2.css").read_text(encoding="utf-8")
    for marker in ('class="project-intro"', 'id="material-count"', 'data-scope="items"', 'id="result-count"'):
        if marker not in dqb2_html:
            fail(f"DQB2 Stage 9 presentation marker missing: {marker}")
    for marker in ("function getUniqueMaterialCount()", "function trapModalFocus(event)", "grid.replaceChildren()"):
        if marker not in dqb2_js:
            fail(f"DQB2 Stage 9 interaction marker missing: {marker}")
    if "innerHTML" in dqb2_js:
        fail("DQB2 must not use HTML-string rendering")
    for marker in (".block-illustration", ".room-grid", "@media (max-width: 560px)"):
        if marker not in dqb2_css:
            fail(f"DQB2 Stage 9 responsive marker missing: {marker}")

    maze_html = (ROOT / "tools/maze-maker/index.html").read_text(encoding="utf-8")
    maze_js = (ROOT / "tools/maze-maker/maze_maker.js").read_text(encoding="utf-8")
    maze_css = (ROOT / "tools/maze-maker/maze_maker.css").read_text(encoding="utf-8")
    for marker in ('id="page-title">迷路作成補助器', 'id="btn-undo"', 'id="grid-size-stat"', 'role="grid"'):
        if marker not in maze_html:
            fail(f"Maze Maker Stage 9 presentation marker missing: {marker}")
    for marker in ("function undo()", "function redo()", "mazeBody.replaceChildren()", "function escapeHtmlText"):
        if marker not in maze_js:
            fail(f"Maze Maker Stage 9 interaction marker missing: {marker}")
    if "mazeBody.innerHTML" in maze_js or "btn.innerHTML" in maze_js:
        fail("Maze Maker must not use HTML-string UI rendering")
    for marker in ("Stage 9 portfolio framing / Maze Draft Board", ".route-illustration", ".maze-stats"):
        if marker not in maze_css:
            fail(f"Maze Maker Stage 9 responsive marker missing: {marker}")

    anagram_html = (ROOT / "tools/anagram/index.html").read_text(encoding="utf-8")
    anagram_js = (ROOT / "tools/anagram/anagram.js").read_text(encoding="utf-8")
    anagram_css = (ROOT / "tools/anagram/anagram.css").read_text(encoding="utf-8")
    for marker in ('id="page-title">アナグラム補助器', 'id="composeModeBtn"', 'id="chunkModeBtn"', 'id="copyResultBtn"'):
        if marker not in anagram_html:
            fail(f"Anagram Stage 9 presentation marker missing: {marker}")
    for marker in ("new Intl.Segmenter", "function evaluateUsage()", "let chunkSelected = new Set()", "tileArea.replaceChildren()"):
        if marker not in anagram_js:
            fail(f"Anagram Stage 9 interaction marker missing: {marker}")
    if any(marker in anagram_js for marker in ("tileArea.innerHTML", "chunkList.innerHTML", "builtTiles.innerHTML")):
        fail("Anagram must not use HTML-string UI clearing")
    for marker in ("Stage 9 portfolio framing / Letter Workbench", ".letter-illustration", ".tile.state-built"):
        if marker not in anagram_css:
            fail(f"Anagram Stage 9 responsive marker missing: {marker}")

    word_html = (ROOT / "tools/word-generator/index.html").read_text(encoding="utf-8")
    word_js = (ROOT / "tools/word-generator/word_generator.js").read_text(encoding="utf-8")
    word_css = (ROOT / "tools/word-generator/word_generator.css").read_text(encoding="utf-8")
    for marker in ('id="tool-title">単語の山札', 'id="timer-display"', 'id="draw-history"', 'data-seconds="90"'):
        if marker not in word_html:
            fail(f"Word Generator Stage 9 presentation marker missing: {marker}")
    for marker in ("function addHistory(", "kataGenreGrid.replaceChildren()", "ngList.replaceChildren()", "function toggleTimer()", "event.key.toLowerCase() === 'd'"):
        if marker not in word_js:
            fail(f"Word Generator Stage 9 interaction marker missing: {marker}")
    if "ngList.innerHTML" in word_js:
        fail("Word Generator must not use HTML-string NG-word clearing")
    for marker in ("Stage 9 portfolio framing / Word Draw Table", ".round-timer", ".history-panel"):
        if marker not in word_css:
            fail(f"Word Generator Stage 9 responsive marker missing: {marker}")

    actress_html = (ROOT / "tools/actress-finder/index.html").read_text(encoding="utf-8")
    actress_js = (ROOT / "tools/actress-finder/actress_finder.js").read_text(encoding="utf-8")
    actress_css = (ROOT / "tools/actress-finder/actress_finder.css").read_text(encoding="utf-8")
    for marker in ('id="brief-title">推薦条件を整理する', 'id="build-brief"', 'id="result-json"'):
        if marker not in actress_html:
            fail(f"Actress Finder Stage 9 presentation marker missing: {marker}")
    for marker in ("function buildPrompt()", "function parseSuggestions(value)", "resultList.replaceChildren", "new URLSearchParams"):
        if marker not in actress_js:
            fail(f"Actress Finder Stage 9 interaction marker missing: {marker}")
    for forbidden in ("innerHTML", "api.anthropic.com", "fetch("):
        if forbidden.lower() in actress_js.lower() or forbidden.lower() in actress_html.lower():
            fail(f"Actress Finder unsafe/external marker remains: {forbidden}")
    for marker in ("Stage 9 portfolio framing / Actress Index Recommendation Brief", ".result-row", ".focus-options"):
        if marker not in actress_css:
            fail(f"Actress Finder Stage 9 responsive marker missing: {marker}")
    for path in tracked:
        rel = path.relative_to(ROOT)
        parts = set(rel.parts)

        if any(part in FORBIDDEN_PARTS for part in parts):
            fail(f"forbidden tracked path component: {rel}")

        if path.name in FORBIDDEN_EXACT or path.name.startswith(".env."):
            fail(f"forbidden public file: {rel}")

        if path.is_symlink():
            fail(f"symlink is not allowed in public repository: {rel}")

        if path.suffix.lower() not in TEXT_SUFFIXES:
            continue

        try:
            text = path.read_text(encoding="utf-8")
        except UnicodeDecodeError as exc:
            fail(f"expected UTF-8 text file is not UTF-8: {rel}: {exc}")

        for pattern in SECRET_PATTERNS:
            if pattern.search(text):
                fail(f"high-confidence secret-like content detected: {rel}")

    print(f"Public repository boundary validation passed ({len(tracked)} tracked files).")
    print(
        "Stage 7 required surfaces are present; YOREI, AQUARIUM, HOLOCA, HoloScope, SHISHA, and the locked "
        "SECRET entrance source are limited to reviewed public slices; protected/private surfaces are absent."
    )


if __name__ == "__main__":
    main()
