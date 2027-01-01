#!/usr/bin/env bash
#
# Renders the drawings of a magazine, media-src/*.html and media-src/shop/*.html,
# to its media/ folder with headless Chrome, at twice the size. The pictures of the
# soccer stories are finished files and have no source.
# An image is 900 by 600 unless its viewport tag gives another width and height.
#
# Usage: demo/render-media.sh magazine [name ...]
#
# The magazine is a folder next to this script, such as away. A name can be
# shop/print-fog. Without one, renders every image. Set CHROME to the browser
# binary when it is not found, and QUALITY to change the WebP quality (0 to 1).

set -euo pipefail

here="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
quality="${QUALITY:-0.8}"
magazine="$here/${1:-}"
chrome="${CHROME:-}"

if [ "$#" -eq 0 ] || [ ! -d "$magazine/media-src" ]; then
	echo "Usage: demo/render-media.sh magazine [name ...]" >&2
	exit 1
fi
shift

if [ -z "$chrome" ]; then
	for candidate in "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" google-chrome google-chrome-stable chromium chromium-browser; do
		if command -v "$candidate" > /dev/null 2>&1; then
			chrome="$candidate"
			break
		fi
	done
fi
if [ -z "$chrome" ]; then
	echo "Chrome not found. Set CHROME to its path." >&2
	exit 1
fi

work="$(mktemp -d)"
trap 'rm -rf "$work"' EXIT

run_chrome() {
	"$chrome" --headless=new --disable-gpu --hide-scrollbars --no-first-run \
		--allow-file-access-from-files --user-data-dir="$work/profile" \
		--run-all-compositor-stages-before-draw --virtual-time-budget=3000 "$@" 2> /dev/null
}

if [ "$#" -eq 0 ]; then
	for source in "$magazine"/media-src/*.html "$magazine"/media-src/shop/*.html; do
		[ -f "$source" ] || continue
		name="${source#"$magazine"/media-src/}"
		set -- "$@" "${name%.html}"
	done
fi

for name in "$@"; do
	source="$magazine/media-src/$name.html"
	if [ ! -f "$source" ]; then
		echo "No such image: $name" >&2
		exit 1
	fi

	size="$(sed -n 's/.*name="viewport" content="width=\([0-9]*\), height=\([0-9]*\)".*/\1,\2/p' "$source")"
	run_chrome --force-device-scale-factor=2 --window-size="${size:-900,600}" \
		--screenshot="$work/shot.png" "file://$source"

	cat > "$work/encode.html" <<- HTML
		<img src="shot.png"><pre></pre><script>
		onload = () => {
			const image = document.querySelector( 'img' );
			const canvas = document.createElement( 'canvas' );
			canvas.width = image.naturalWidth;
			canvas.height = image.naturalHeight;
			canvas.getContext( '2d' ).drawImage( image, 0, 0 );
			document.querySelector( 'pre' ).textContent = canvas.toDataURL( 'image/webp', $quality );
		};
		</script>
	HTML
	run_chrome --dump-dom "file://$work/encode.html" \
		| sed -n 's/.*<pre>data:image\/webp;base64,\([^<]*\)<\/pre>.*/\1/p' \
		| base64 --decode > "$work/image.webp"

	if [ ! -s "$work/image.webp" ]; then
		echo "Could not render $name" >&2
		exit 1
	fi
	mkdir -p "$(dirname "$magazine/media/$name")"
	mv "$work/image.webp" "$magazine/media/$name.webp"
	rm "$work/shot.png"
	echo "$(basename "$magazine")/media/$name.webp"
done
