#!/usr/bin/env bash
# Builds the Linode server module ZIP.
#
#   bash tools/package-linode.sh [version] [source-path] [dist-path]
#
# Archives are named linode-server-module-v<version>.zip. Existing versioned
# archives are never overwritten. Entry names use forward slashes and are
# prefixed Linode/ so the archive extracts under modules/Servers/Linode.
#
# Optional arguments (mainly for testing; defaults point at the real
# package): [version] overrides the version read from pnlcs.json;
# [source-path] overrides the package folder; [dist-path] overrides dist/.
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

"$python_bin" - "$root" "${1:-}" "${2:-}" "${3:-}" <<'PY'
import json
import os
import re
import sys
import zipfile

root, version_arg, source_arg, dist_arg = sys.argv[1:5]
source = os.path.abspath(source_arg) if source_arg else os.path.join(root, "modules", "Servers", "Linode")
dist = os.path.abspath(dist_arg) if dist_arg else os.path.join(root, "dist")
os.makedirs(dist, exist_ok=True)

if version_arg:
    version = version_arg
else:
    with open(os.path.join(source, "pnlcs.json"), encoding="utf-8-sig") as fh:
        version = json.load(fh)["version"]

# Release archives carry one leading "v"; accept a version given with it too.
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
    "Linode",
    os.path.join(dist, f"linode-server-module-v{version}.zip"),
)
PY
