#!/bin/bash
# Rebuild the favicons and og:image in public/ from the sources in this folder.
# Needs Google Chrome (headless) and python3. Run from anywhere: bash resources/brand/build.sh
set -euo pipefail
HERE="$(cd "$(dirname "$0")" && pwd)"
PUB="$(cd "$HERE/../../public" && pwd)"
CHROME="${CHROME:-/Applications/Google Chrome.app/Contents/MacOS/Google Chrome}"
TMP="$(mktemp -d)"; trap 'rm -rf "$TMP"' EXIT

shot() { # shot SOURCE.html OUT.png WIDTH HEIGHT
    "$CHROME" --headless=new --disable-gpu --hide-scrollbars --force-device-scale-factor=1 \
        --default-background-color=00000000 --virtual-time-budget=8000 \
        --window-size="$3,$4" --screenshot="$2" "file://$1" >/dev/null 2>&1
}
icon() { # icon SOURCE.svg OUT.png SIZE
    printf '<html><body style="margin:0"><img src="file://%s" width="%s" height="%s" style="display:block"></body></html>' "$1" "$3" "$3" > "$TMP/i.html"
    shot "$TMP/i.html" "$2" "$3" "$3"
}

icon "$HERE/favicon.svg" "$TMP/16.png" 16
icon "$HERE/favicon.svg" "$TMP/32.png" 32
icon "$HERE/favicon.svg" "$TMP/48.png" 48
icon "$HERE/icon-square.svg" "$PUB/apple-touch-icon.png" 180
icon "$HERE/icon-square.svg" "$PUB/icon-192.png" 192
icon "$HERE/icon-square.svg" "$PUB/icon-512.png" 512
cp "$HERE/favicon.svg" "$PUB/favicon.svg"

# favicon.ico with 16, 32 and 48 px PNG frames.
python3 - "$PUB/favicon.ico" "$TMP/16.png" "$TMP/32.png" "$TMP/48.png" <<'PY'
import struct, sys
out, frames = sys.argv[1], sys.argv[2:]
data = [open(f, 'rb').read() for f in frames]
sizes = [struct.unpack('>II', d[16:24]) for d in data]
offset = 6 + 16 * len(data)
head = struct.pack('<HHH', 0, 1, len(data))
for (w, h), d in zip(sizes, data):
    head += struct.pack('<BBBBHHII', w % 256, h % 256, 0, 0, 1, 32, len(d), offset)
    offset += len(d)
open(out, 'wb').write(head + b''.join(data))
PY

sed "s#{{LOGO}}#file://$PUB/assets/cucikarpet-logo.png#" "$HERE/og-image.html" > "$TMP/og.html"
shot "$TMP/og.html" "$PUB/og-image.png" 1200 630

ls -l "$PUB"/favicon.ico "$PUB"/favicon.svg "$PUB"/apple-touch-icon.png "$PUB"/icon-*.png "$PUB"/og-image.png
