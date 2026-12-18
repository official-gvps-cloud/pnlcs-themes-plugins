#!/usr/bin/env bash
# Builds the Cloudzy theme and Cloudzy Studio addon ZIPs.
#
#   bash tools/package-cloudzy.sh [theme-version] [addon-version]
#
# Existing versioned archives are never overwritten. Entry names always use
# forward slashes so the archives extract correctly on Linux.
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

"$python_bin" - "$root" "${1:-}" "${2:-}" <<'PY'
import json
import os
import re
import sys
import zipfile

root, theme_arg, addon_arg = sys.argv[1:4]
dist = os.path.join(root, "dist")
os.makedirs(dist, exist_ok=True)

with open(os.path.join(root, "themes", "cloudzy", "theme.json"), encoding="utf-8-sig") as fh:
    theme_version = theme_arg or json.load(fh)["version"]

if addon_arg:
    addon_version = addon_arg
else:
    module_path = os.path.join(root, "modules", "Addons", "CloudzyStudio", "CloudzyStudioModule.php")
    with open(module_path, encoding="utf-8-sig") as fh:
        source = fh.read()
    match = re.search(r"getVersion\(\): string\s*\{\s*return '([^']+)'", source)
    addon_version = match.group(1) if match else "1.0.0"

skip = {".mimosa", ".git", "node_modules", ".phpunit.cache"}

def build(source, prefix, destination):
    if os.path.exists(destination):
        raise SystemExit(f"Refusing to overwrite an existing archive: {destination}")
    with zipfile.ZipFile(destination, "w", zipfile.ZIP_DEFLATED, compresslevel=9) as zf:
        for current, dirs, files in os.walk(source):
            dirs[:] = sorted(name for name in dirs if name not in skip)
            for name in sorted(files):
                path = os.path.join(current, name)
                relative = os.path.relpath(path, source).replace(os.sep, "/")
                zf.write(path, prefix + "/" + relative)
    print(f"Built {destination}")

build(
    os.path.join(root, "themes", "cloudzy"),
    "cloudzy",
    os.path.join(dist, f"cloudzy-theme-{theme_version}.zip"),
)
build(
    os.path.join(root, "modules", "Addons", "CloudzyStudio"),
    "CloudzyStudio",
    os.path.join(dist, f"cloudzy-studio-{addon_version}.zip"),
)
PY
