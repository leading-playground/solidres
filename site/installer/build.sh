#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT
export TZ=UTC LC_ALL=C
archive=staylab-1.1.0.zip
mkdir "$work/photos"
install -m 0644 files_staylab.xml script.php user.css README.md "$work/"
install -m 0644 photos/*.webp "$work/photos/"
touch -t 202601010000 "$work/"* "$work/photos/"*
(cd "$work" && zip -q -X "$archive" files_staylab.xml script.php user.css README.md photos/*.webp)
mv "$work/$archive" .
sha256sum "$archive"
