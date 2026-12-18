# Puzzled Pitcher Logo Files

`puzzled-pitcher.svg` and `puzzled-pitcher.png` are the source logo files.
The other files come from the SVG. To create them again after a logo
change, run these commands in this folder. They need `rsvg-convert` and
ImageMagick 7 (on macOS: `brew install librsvg imagemagick`).

| File | Use | How to create it |
| --- | --- | --- |
| `puzzled-pitcher.svg` | Header logo | Source file |
| `puzzled-pitcher.png` | `og:image` for link previews, 512 x 512 | Source file |
| `favicon.ico` | Favicon for browsers without SVG favicon support. 16, 32, and 48 px inside, transparent background. A copy sits at the repository root, so `/favicon.ico` also works for browsers and crawlers that ask for it there | See below |
| `favicon.svg` | Favicon for browsers with SVG favicon support. It turns the pitcher light in a browser with a dark color scheme | Copy of `puzzled-pitcher.svg` with a `<style>` element added after the `<svg>` tag |
| `apple-touch-icon.png` | iOS home screen icon, 180 x 180 on a white background, because iOS does not show transparency in this icon | See below |

```sh
tmp=$(mktemp -d)
for n in 16 32 48; do
  rsvg-convert -w "$n" -h "$n" puzzled-pitcher.svg -o "$tmp/fav-$n.png"
done
magick "$tmp/fav-16.png" "$tmp/fav-32.png" "$tmp/fav-48.png" favicon.ico
cp favicon.ico ../../favicon.ico
rsvg-convert -w 180 -h 180 -b white puzzled-pitcher.svg \
  | magick - -alpha off -strip apple-touch-icon.png
rm -r "$tmp"
```

The logo came first from the Puzzled Pitcher placeholder page at
https://puzzledpitcher.org. The current version adds a white outline
around the pitcher, so it shows on dark backgrounds. It is covered by
the repository `LICENSE`.
