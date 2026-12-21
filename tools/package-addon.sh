#!/usr/bin/env bash
# Builds one of the small addon ZIPs (SSL Nav Visibility, Checkout Credit).
#
#   bash tools/package-addon.sh SslNavVisibility ssl-nav-visibility-addon [version] [source-path] [dist-path]
#   bash tools/package-addon.sh CheckoutCredit checkout-credit-addon [version] [source-path] [dist-path]
#
# Archives are named <base>-<version>.zip (no "v"), matching the checked-in
# addon archives. Existing versioned archives are never overwritten. Entry
# names use forward slashes and are prefixed <Addon>/ so the archive extracts
# under modules/Addons/<Addon>.
#
# Optional arguments (mainly for testing; defaults point at the real
# packages): [version] overrides the version read from <Addon>Module.php;
# [source-path] overrides the addon folder; [dist-path] overrides dist/.
set -euo pipefail

root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"

python_bin="${PYTHON:-}"
if [ -z "$python_bin" ]; then
    if command -v python3 >/dev/null 2>&1; then
        python_bin=python3
    elif command -v python >/dev/null 2>&1; then
        python_bin=python
    else
        echo "Python 3 is required to run this script." >&2
        exit 1
    fi
fi

"$python_bin" - "$root" "${1:-}" "${2:-}" "${3:-}" "${4:-}" "${5:-}" <<'PY'
import os
import re
import sys
import zipfile

root, addon, base, version_arg, source_arg, dist_arg = sys.argv[1:7]
if not addon or not base:
    raise SystemExit("usage: package-addon.sh <addon-folder> <archive-base-name> [version] [source-path] [dist-path]")

source = os.path.abspath(source_arg) if source_arg else os.path.join(root, "modules", "Addons", addon)
dist = os.path.abspath(dist_arg) if dist_arg else os.path.join(root, "dist")
os.makedirs(dist, exist_ok=True)

if version_arg:
    version = version_arg
else:
    module_path = os.path.join(source, f"{addon}Module.php")
    with open(module_path, encoding="utf-8-sig") as fh:
        module_text = fh.read()
    match = re.search(r"getVersion\(\): string\s*\{\s*return '([^']+)'", module_text)
    if not match:
        raise SystemExit(f"Could not find getVersion() in {module_path}")
    version = match.group(1)

# Addon archives carry no leading "v"; accept a version given with it anyway.
version = re.sub(r"^[vV]", "", version)

skip = {".mimosa", ".git", "node_modules", ".phpunit.cache"}

def build(source, prefix, destination):
    try:
        archive = zipfile.ZipFile(destination, "x", zipfile.ZIP_DEFLATED, compresslevel=9)
    except FileExistsError:
        raise SystemExit(f"Refusing to overwrite an existing archive: {destination}") from None
    with archive as zf:
        for current, dirs, files in os.walk(source):
            dirs[:] = sorted(name for name in dirs if name not in skip)
            for name in sorted(files):
                path = os.path.join(current, name)
                relative = os.path.relpath(path, source).replace(os.sep, "/")
                zf.write(path, prefix + "/" + relative)
    print(f"Built {destination}")

build(
    source,
    addon,
    os.path.join(dist, f"{base}-{version}.zip"),
)
PY
