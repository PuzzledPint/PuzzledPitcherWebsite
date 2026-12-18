# Static Site Build and Deploy Design

Status: draft, 2026-12-17

## Summary

Puzzled Pitcher is a small site of information pages at https://puzzledpitcher.org. The first release has 4 pages: Home, FAQ, About, and Links. One git repository holds the Markdown pages, a custom Jekyll theme, the Dockerfile, and the deploy script. The theme takes its look from the WordPress theme that runs https://puzzledpint.org, with the Puzzled Pitcher logo in place of the pint-glass logo. One Docker image builds the site, serves a local preview, and uploads the result to an S3 bucket behind CloudFront. Credentials never enter the repository or the image. Work starts in a local repository. The project moves to GitHub just before the first deploy, and the intermediate local commits can be squashed first.

### Goals

- Write every page as a Markdown file under version control.
- Keep the custom theme in the same repository as the content.
- Match the look of the Puzzled Pint WordPress theme: dark and light color schemes, the gray header bar, the Mulish font, and the header menu.
- Produce the same output from the same commit on any machine that has Docker, with no local Ruby install.
- Give one command each to preview, build, and deploy.
- Serve the site from https://puzzledpitcher.org, and redirect puzzledpitcher.com, puzzlepitcher.org, and puzzlepitcher.com to it.
- Keep every secret out of git and out of the Docker image.

### Non-Goals

- A web-based editor or content management system. People edit the Markdown files in GitHub or in a local text editor.
- Blog posts, events, cities, locations, location puzzles, and puzzle archives.
- Content that changes on a schedule. The site changes only when someone deploys it.
- Server-side code, search, comments, or user accounts.
- Automatic deploys. A person runs `make deploy` by hand.

## Generator Choice

Use Jekyll 4.x. The Docker image removes the main cost of Jekyll, which is a local Ruby install, and Liquid templates are the easiest of the three options to read and change.

| Generator | Language | Templates | Strength | Cost |
| --- | --- | --- | --- | --- |
| Jekyll 4.x | Ruby | Liquid | Mature, large plugin set, plain templates | Slowest builds of the three, which matters only past a few thousand pages |
| Hugo | Go | Go templates | One binary, fastest builds | Go template syntax is harder to read and debug |
| Eleventy | Node.js | Nunjucks, Liquid, and others | Flexible template choice | Large npm dependency tree that changes often |

## Repository Layout

The repository root is the Jekyll source directory. Pages, theme, and tooling sit in separate directories, so a content commit and a theme commit do not touch the same files.

```
/
├── _config.yml          # site settings: title, URL, permalinks, excludes
├── Gemfile              # Jekyll and bigdecimal versions
├── Gemfile.lock         # exact resolved versions, committed
├── index.md             # Home page
├── about.md             # About page, served at /about/
├── 404.md               # not-found page that CloudFront serves
├── favicon.ico          # copy of assets/logo/favicon.ico for /favicon.ico requests
├── _data/
│   └── navigation.yml   # header menu items
├── _layouts/
│   ├── default.html     # page shell: head, header, footer
│   └── page.html        # title and content
├── _includes/
│   ├── head.html        # meta tags, CSS, favicons, color scheme script
│   ├── header.html      # logo, site title, menu
│   ├── footer.html      # light and dark switch
│   └── icons/           # inline SVG: menu bars, sun, moon
├── _sass/               # theme Sass partials
├── assets/
│   ├── css/main.scss    # Sass entry point
│   ├── js/
│   │   ├── mode.js      # light and dark switch
│   │   └── navigation.js  # mobile menu, from the WordPress theme
│   ├── fonts/           # Mulish Light and Bold (WOFF2) and OFL.txt
│   ├── logo/            # Puzzled Pitcher logo and favicons
│   └── images/          # images that pages reference
├── docker/
│   ├── Dockerfile
│   └── entrypoint.sh    # build, serve, and deploy commands
├── scripts/
│   └── deploy.sh        # upload step, run inside the container
├── infra/
│   ├── viewer-request.js   # CloudFront Function: redirects and index.html
│   └── deploy-policy.example.json  # IAM policy with placeholders
├── docs/
│   ├── design.md        # this document
│   └── puzzled-pint-wordpress-theme/  # reference copy, not built
├── LICENSE              # GPL v2 or later
├── Makefile             # host-side shortcuts: make serve, make deploy
├── dot.env              # example deploy settings: copy to .env (see Configuration Files)
├── .gitignore           # _site/, .jekyll-cache/, .env, infra/deploy-policy.json
├── .dockerignore        # .git/, _site/, .env
└── README.md
```

`_config.yml` sets these values:

```yaml
title: Puzzled Pitcher
url: https://puzzledpitcher.org
permalink: pretty        # about.md is served at /about/
exclude:
  - docker/
  - scripts/
  - infra/
  - docs/
  - Makefile
  - README.md
  - LICENSE
  - dot.env
  - assets/fonts/README.md
```

## Custom Theme

The Jekyll theme takes its look from the "Puzzled Pint" WordPress theme that runs https://puzzledpint.org. A copy of that theme is in `docs/puzzled-pint-wordpress-theme/` for reference only. Jekyll does not build from it.

The new theme lives directly in the site repository as plain `_layouts`, `_includes`, `_sass`, and `assets` files, not as a separate theme gem. A theme change then takes effect on the next preview reload, with no gem to publish or version.

### What to Take From the WordPress Theme

The WordPress theme is the Underscores (`_s`) starter theme with custom templates added. Most of its 1,762-line `style.css` is Underscores boilerplate: normalize, WordPress block classes, comments, widgets, and galleries. The part that gives the site its look is the CSS custom properties at the top of the file and about 500 lines at the end. Most of those 500 lines style events, cities, and location puzzles, which this site does not have. Copy only the rules for the parts in the table below.

| Element | WordPress source | Jekyll plan |
| --- | --- | --- |
| Color scheme | CSS custom properties on `body` and `body.light` in `style.css` | Copy the values into `_sass/_variables.scss`. Move them from `body` to `:root`, and from `body.light` to `:root.light` (see Light and Dark Switch). Dark is the default |
| Header bar | `--hf-background: #444444` on `.site-header` | Copy unchanged. `body.light` does not override `--hf-background`, so the header stays dark gray in both schemes |
| Logo | Pint-glass logo, set in the WordPress Customizer | Puzzled Pitcher logo (see Logo) |
| Header | Logo, site title, and horizontal menu in `header.php` | `_includes/header.html`. Menu items come from `_data/navigation.yml` |
| Mobile menu | `js/navigation.js` with a 900 px breakpoint. The first menu item is the close control, which the CSS hides at 900 px and wider | Copy the script. It has no WordPress dependency. `_includes/header.html` renders the close control as the first menu item |
| Layout grid | `.content-width` (1176 px) and `.h-grid` | Copy the CSS unchanged |
| Fonts | Mulish Light (300) from Google Fonts. Pirata One is loaded but commented out in the CSS | Self-host Mulish Light and Bold under `assets/fonts/` (see Fonts). Drop Pirata One |
| Icons | Font Awesome kit script `790a656a0a` | Inline SVG for the 3 icons the site needs: menu bars, sun, and moon. No Font Awesome kit |
| Light and dark switch | `#mode-switch` link in `footer.php`. The script that runs it is not in the theme folder | New code (see Light and Dark Switch) |

### Template Map

| WordPress template | Jekyll equivalent |
| --- | --- |
| `header.php`, `footer.php` | `_layouts/default.html`, `_includes/head.html`, `_includes/header.html`, `_includes/footer.html` |
| `page.php` | `_layouts/page.html` |
| `front-page.php` | `index.md` with `layout: page`. As on the WordPress front page, the `h1` stays for screen readers but is hidden on screen (`.text-assistive`), and the first paragraph is larger (`.with-lead`). The WordPress home page also adds an event card and a city list below the page text. This site has neither |
| `404.php` | `404.md`. Drop the search form, because the site has no search |
| All other templates and `inc/`, `js/customizer.js`, `languages/` | Not ported. They serve blog posts, events, cities, location puzzles, archives, search, comments, widgets, the WordPress admin, or translation |

### Pages

The first release has 4 pages. All use `layout: page`. The FAQ page is a "coming soon" placeholder.

| File | URL | Menu label |
| --- | --- | --- |
| `index.md` | `/` | Home |
| `faq.md` | `/faq/` | FAQ |
| `about.md` | `/about/` | About |
| `links.md` | `/links/` | Links |

`_data/navigation.yml` lists the menu items in order:

```yaml
- title: Home
  url: /
- title: FAQ
  url: /faq/
- title: About
  url: /about/
- title: Links
  url: /links/
```

`404.md` is a fifth page, but it is not in the menu.

### Logo

The site uses the Puzzled Pitcher logo, a black pitcher filled with white jigsaw-puzzle outlines, with a white outline around the pitcher. The logo files are in `assets/logo/`, and `assets/logo/README.md` gives the commands that create the favicons from the SVG:

| File | Format | Size | Use |
| --- | --- | --- | --- |
| `puzzled-pitcher.svg` | SVG, 512 x 512 view box. 2 black filled paths, 11 white 8.18 px puzzle strokes, and 1 white 10.2 px outline stroke around the pitcher | 25 KB | Header logo. Source file |
| `puzzled-pitcher.png` | PNG, 512 x 512 pixels, with a transparent background | 49 KB | Default `og:image` for link previews, because some sites that show link previews do not accept SVG. A page can name a different image with `image:` in its front matter. Source file |
| `favicon.ico` | ICO with 16, 32, and 48 px PNG images inside, transparent background | 15 KB | Favicon for browsers without SVG favicon support |
| `favicon.svg` | Copy of the logo SVG with a `prefers-color-scheme: dark` style | 25 KB | Favicon for browsers with SVG favicon support |
| `apple-touch-icon.png` | PNG, 180 x 180 pixels on a white background | 5.8 KB | iOS home screen icon. iOS does not show transparency in this icon |

The header bar is `#444444` in both color schemes. The black pitcher and its white outline stand out against it. One logo file therefore serves both schemes in the page.

A browser tab bar is a different case. In a browser with a dark color scheme, the black pitcher of a favicon nearly disappears and only the white lines show. The outline around the pitcher helps, but at 16 px it is less than 1 pixel wide. `favicon.svg` adds a style that draws the pitcher `#e8eaed` and the outlines `#222222` in that case. The style needs `!important` on the stroke color, because each outline path sets its stroke in an inline `style` attribute.

- Header--Show `puzzled-pitcher.svg` with an `<img>` tag. Start at 80 px tall, about the height of the pint-glass logo in the WordPress screenshot, and adjust after a preview.
- Site title--The logo has no words in it, unlike the pint-glass logo. The header shows "Puzzled Pitcher" as text next to the logo.
- Favicon links--Link `/favicon.ico` (a copy of `assets/logo/favicon.ico` at the site root, for browsers and crawlers that ask for it there) with `sizes="48x48"`, `favicon.svg` with `type="image/svg+xml"`, and `apple-touch-icon.png` with `rel="apple-touch-icon"`.

### Marketing Files

The save-the-date graphics come from the Puzzled Pitcher Graphics folder in Google Drive.

| File | Source | Size | Use |
| --- | --- | --- | --- |
| `assets/images/puzzled-pitcher-save-the-date.jpg` | `Puzzled Pitcher STD socials.png` (2000 x 2000 PNG, 6.3 MB), with the book changed to a right-hand page, resized to 1200 x 1200, and saved as JPEG at quality 82 | 324 KB | Home page `og:image` for link previews. It keeps the gray background, because link-preview sites show transparency in different ways |
| `assets/images/puzzled-pitcher-save-the-date.png` | The same image with the gray background around the book made transparent, resized to 1200 x 1200, and reduced to a 256-color palette with `pngquant` | 1.1 MB | Poster on the Home page, shown at 600 x 600. The transparency lets the book sit on the page background in both color schemes |
| `assets/files/puzzled-pitcher-save-the-date-flyer.pdf` | `Puzzled Pitcher STD flyer.pdf`, unchanged | 735 KB | Printable flyer, 2 copies to a page |

In the Drive PNG, the stack of page edges sits on the left of the page, so the page reads as a left-hand page. A poster that opens a book reads better as a right-hand page, because English books start on a right-hand page. `docs/tools/flip-poster-page.py` mirrors the book, so the page stack moves to the right. It then lays the original page interior, with its lettering unmirrored, back on top, shifted 135 px left to sit on the mirrored page.

To regenerate the JPEG from the Drive PNG:

```sh
python3 -m venv /tmp/poster-venv
/tmp/poster-venv/bin/pip install numpy opencv-python-headless
/tmp/poster-venv/bin/python docs/tools/flip-poster-page.py \
  "Puzzled Pitcher STD socials.png" flipped.png
magick flipped.png -resize 1200x1200 -background '#d9c39a' \
  -alpha remove -strip -quality 82 -sampling-factor 4:2:0 -interlace JPEG \
  assets/images/puzzled-pitcher-save-the-date.jpg
```

To regenerate the transparent PNG from `flipped.png`, with the same Python environment and `pngquant` (on macOS: `brew install pngquant`):

```sh
/tmp/poster-venv/bin/python docs/tools/cut-poster-background.py flipped.png cut.png
magick cut.png -resize 1200x1200 -strip PNG32:cut-1200.png
pngquant --force --strip --speed 1 256 --output \
  assets/images/puzzled-pitcher-save-the-date.png cut-1200.png
```

The site uses PNG for the transparent image, not WebP. A full-color PNG at this size is 2.4 MB. The 256-color version is 1.1 MB and looks the same at the displayed size (PSNR 45.7 dB against the full-color version).

### Icons

The site draws its 3 interface icons as inline SVG from `_includes/icons/`, with no Font Awesome kit. Each icon uses a 24 x 24 view box, `fill="currentColor"`, a default size of `1em`, and `aria-hidden="true"`, because the button text around it names the action.

| File | Class | Use |
| --- | --- | --- |
| `bars.svg` | `icon-bars` | Mobile menu button |
| `sun.svg` | `icon-sun` | Light and dark switch, dark scheme |
| `moon.svg` | `icon-moon` | Light and dark switch, light scheme |

### Fonts

The site uses Mulish in 2 weights, Light (300) and Bold (700), and serves both files itself. It makes no request to Google Fonts.

The WordPress site loads only Mulish Light. The browser shows body text in Light, and it creates a fake bold for headings by thickening the Light letters. Fake bold looks heavier and less sharp than a real bold font. This site adds the real Bold file, so headings change a little from the WordPress site. Body text stays Light.

Self-hosting has 3 effects:

- The site makes no request to a third-party server, so Google receives no visitor IP addresses.
- The browser loads the font from the same CloudFront distribution as the page, with no extra DNS lookup or connection.
- The font files never change unless someone commits new ones.

#### Font Files

Mulish uses the SIL Open Font License 1.1 (OFL), which allows anyone to copy and serve the font files. The license text must travel with the files.

| File | Contents |
| --- | --- |
| `assets/fonts/mulish-latin-300-normal.woff2` | Mulish Light, basic Latin characters, 13.1 KB |
| `assets/fonts/mulish-latin-700-normal.woff2` | Mulish Bold, basic Latin characters, 13.3 KB |
| `assets/fonts/OFL.txt` | The SIL Open Font License text, from the package `LICENSE` file |

Get the files once and commit them. The Fontsource project publishes Mulish as one WOFF2 file per weight and character subset, with the license, in the `@fontsource/mulish` npm package. Download the package archive and copy out the 2 files and the license. You do not need Node.js:

```sh
mkdir -p /tmp/mulish && cd /tmp/mulish
curl -fsSL https://registry.npmjs.org/@fontsource/mulish/-/mulish-5.3.1.tgz | tar -xz
cp package/files/mulish-latin-300-normal.woff2 package/files/mulish-latin-700-normal.woff2 \
  package/LICENSE "$OLDPWD/assets/fonts/"
mv "$OLDPWD/assets/fonts/LICENSE" "$OLDPWD/assets/fonts/OFL.txt"
```

These commands worked on 2026-12-17 with `@fontsource/mulish` 5.3.1. The URL names that version, so the commands get the same files every time. Record the version and the SHA-256 sum of each file in `assets/fonts/README.md` when you commit the files. `_config.yml` excludes that README from the build, and the build copies `OFL.txt` to the site next to the fonts.

The `latin` subset covers English and the basic punctuation. If a page needs accented letters outside that subset (such as `ő` or `ł`), add the `latin-ext` files for both weights, with a `unicode-range` in each `@font-face` rule.

#### CSS

Put these rules in `_sass/_fonts.scss`:

```scss
@font-face {
  font-family: "Mulish";
  src: url("/assets/fonts/mulish-latin-300-normal.woff2") format("woff2");
  font-weight: 300;
  font-style: normal;
  font-display: swap;   // show fallback text at once, then swap in Mulish
}

@font-face {
  font-family: "Mulish";
  src: url("/assets/fonts/mulish-latin-700-normal.woff2") format("woff2");
  font-weight: 700;
  font-style: normal;
  font-display: swap;
}

body {
  font-weight: 300;
}

// Normalize sets strong to "bolder". Relative to 300, "bolder" is 400,
// and the browser shows 400 as Light because no 400 file exists. Set 700
// so that strong text uses the Bold file.
b,
strong {
  font-weight: 700;
}
```

The `--body-font` and `--title-font` variables from the WordPress theme stay `'Mulish', sans-serif`. `--title-font-weight` stays `700`, which now selects the real Bold file.

Add a preload link for the Light file to `_includes/head.html`, so the browser starts the download before it reads the CSS:

```html
<link rel="preload" href="/assets/fonts/mulish-latin-300-normal.woff2" as="font" type="font/woff2" crossorigin>
```

The `crossorigin` attribute is required even on the same domain. Without it, the browser downloads the font twice.

#### Caching and Content Type

`deploy.sh` uploads the font files with the 1-day cache setting for assets and an explicit `font/woff2` content type (see Deployment).

### Light and Dark Switch

The site starts in the dark scheme. A button in the footer switches between dark and light. A cookie named `color-scheme` stores the choice, so it lasts across browser sessions.

The WordPress theme puts the `light` class on `<body>`. This design puts it on `<html>` instead, because a script in `<head>` can set a class on `<html>` before the browser draws the page. Without that, a visitor who chose light sees the page flash dark on every load. CSS rules from the WordPress theme that start with `.light` still match, because `.light` is now an ancestor of every element. Change the rules that start with `body.light` to `:root.light`.

#### The Cookie

| Attribute | Value | Reason |
| --- | --- | --- |
| Name and value | `color-scheme=light` or `color-scheme=dark` | The only data the cookie holds. It has no visitor identifier |
| `Max-Age` | 31536000 (1 year) | Keeps the choice across sessions |
| `Path` | `/` | Every page reads the same cookie |
| `SameSite` | `Lax` | The browser does not send the cookie with requests from other sites |
| `Secure` | Set on HTTPS only | The browser sends the cookie only over HTTPS. Some browsers refuse a `Secure` cookie on `http://localhost`, so the script leaves the attribute off during local preview |

Safari limits a cookie that a script sets to 7 days, whatever `Max-Age` says. To keep the choice for a visitor who returns within 7 days, the script writes the cookie again on every page load, which starts a new 7-day period. A Safari visitor who stays away more than 7 days sees the dark scheme again. Only a `Set-Cookie` header from the server avoids this limit, and a static site has no server code to send one.

The browser sends the cookie with every request to CloudFront. Keep the CloudFront cache policy at `CachingOptimized`, which leaves cookies out of the cache key and does not forward them to S3. Otherwise CloudFront stores a separate copy of each page per cookie value.

#### Code

Step 1. Add this script to `_includes/head.html`, before the stylesheet link. It runs before the page draws:

```html
<script>
  // Apply a saved light choice before the first paint, so the page does
  // not flash dark first.
  if (/(?:^|;\s*)color-scheme=light(?:;|$)/.test(document.cookie)) {
    document.documentElement.classList.add("light");
  }
</script>
```

Step 2. Add the button to `_includes/footer.html`. It starts hidden, so a visitor with JavaScript turned off does not see a button that does nothing. The `<svg>` element in `icons/sun.svg` carries `class="icon-sun"`, and the one in `icons/moon.svg` carries `class="icon-moon"`:

```html
<footer id="colophon" class="site-footer">
  <div class="content-width">
    <button type="button" id="mode-switch" class="mode-switch" hidden>
      {% include icons/sun.svg %}{% include icons/moon.svg %}
      <span class="mode-switch-label">switch to light mode</span>
    </button>
  </div>
</footer>
```

`_layouts/default.html` loads `assets/js/mode.js` with `defer`, next to `assets/js/navigation.js`.

Step 3. Create `assets/js/mode.js`:

```js
// Light and dark switch. The inline script in _includes/head.html applies
// the saved choice on page load. This file runs the footer button and keeps
// the cookie alive. See docs/design.md, Light and Dark Switch.
(function () {
  var COOKIE_NAME = "color-scheme";
  var ONE_YEAR_IN_SECONDS = 60 * 60 * 24 * 365;

  var root = document.documentElement;
  var button = document.getElementById("mode-switch");
  if (!button) {
    return;
  }
  var label = button.querySelector(".mode-switch-label");

  function readChoice() {
    var match = document.cookie.match(/(?:^|;\s*)color-scheme=(light|dark)(?:;|$)/);
    return match ? match[1] : null;
  }

  function saveChoice(scheme) {
    var cookie = COOKIE_NAME + "=" + scheme +
      "; Max-Age=" + ONE_YEAR_IN_SECONDS +
      "; Path=/; SameSite=Lax";
    // Leave Secure off on http://localhost, where some browsers refuse it.
    if (location.protocol === "https:") {
      cookie += "; Secure";
    }
    document.cookie = cookie;
  }

  function showState() {
    var isLight = root.classList.contains("light");
    label.textContent = isLight ? "switch to dark mode" : "switch to light mode";
  }

  button.addEventListener("click", function () {
    var isLight = root.classList.toggle("light");
    saveChoice(isLight ? "light" : "dark");
    showState();
  });

  // Write a saved choice again, so Safari's 7-day limit on cookies that a
  // script sets starts over on each visit.
  var saved = readChoice();
  if (saved) {
    saveChoice(saved);
  }

  showState();
  button.hidden = false;
})();
```

Step 4. Add the button styles to `_sass/_footer.scss`. The button looks like the WordPress link it replaces: the footer text color (`--hf-foreground`), with a dotted underline only on hover or focus, as for other footer links. It shows the sun icon in the dark scheme and the moon icon in the light scheme:

```scss
// Light and dark switch button (new). It looks like the WordPress
// "switch to light mode" link it replaces: footer text color, no
// underline until hover or focus. It shows the sun icon in the dark scheme
// and the moon icon in the light scheme.
.mode-switch {
	background: none;
	border: 0;
	border-radius: 0;
	padding: 0;
	font: inherit;
	line-height: inherit;
	color: var(--hf-foreground);
	cursor: pointer;

	svg {
		width: 1em;
		height: 1em;
		vertical-align: -0.125em;
		margin-right: 0.25em;
		fill: currentColor;
	}

	.icon-moon {
		display: none;
	}
}

.mode-switch:hover .mode-switch-label,
.mode-switch:focus .mode-switch-label {
	text-decoration: underline dotted var(--hf-foreground) 1px;
	text-underline-offset: 3px;
}

:root.light .mode-switch {
	.icon-sun {
		display: none;
	}

	.icon-moon {
		display: inline;
	}
}
```

The WordPress theme uses a link (`<a href="#">`). A `<button>` is the correct element for an action that does not go to another page. Screen readers announce it as a button, and the keyboard reaches it without a fake `href`.

### Licensing

The Puzzled Pitcher site comes from the same group as Puzzled Pint and uses the same license, GPL v2 or later. The repository `LICENSE` file holds the GPL v2 text, as in the WordPress theme. CSS and JavaScript copied from the WordPress theme keep their Underscores copyright notice.

## Build Container

The image holds Ruby, the gems from `Gemfile.lock`, and the AWS CLI. It does not hold the site content. The Makefile mounts the repository into the container at `/site` on every run, so a content edit never requires an image rebuild. Only a change to `Gemfile.lock` or the Dockerfile requires one.

### Dockerfile

```dockerfile
# Build image for the Puzzled Pitcher site. It holds Ruby, the gems from
# Gemfile.lock, and the AWS CLI. It holds no site content and no secrets:
# the Makefile mounts the repository at /site on every run.
# See docs/design.md, Build Container.

# Pin the Ruby minor version and the Debian release.
FROM ruby:3.3-slim-bookworm

# Pin the AWS CLI version. Change it on purpose.
ARG AWSCLI_VERSION=2.44.3

# build-essential compiles native gem extensions.
# curl and unzip download and unpack the AWS CLI.
RUN apt-get update \
 && apt-get install -y --no-install-recommends build-essential curl unzip ca-certificates \
 && rm -rf /var/lib/apt/lists/*

# AWS publishes one AWS CLI package per CPU type. uname -m prints x86_64 on
# Intel and aarch64 on Apple Silicon, which match the package names.
RUN curl -fsSL "https://awscli.amazonaws.com/awscli-exe-linux-$(uname -m)-${AWSCLI_VERSION}.zip" -o /tmp/awscli.zip \
 && unzip -q /tmp/awscli.zip -d /tmp \
 && /tmp/aws/install \
 && rm -rf /tmp/aws /tmp/awscli.zip

# Fail the build if Gemfile and Gemfile.lock disagree.
ENV BUNDLE_FROZEN=true

WORKDIR /site
COPY Gemfile Gemfile.lock ./
RUN bundle install --jobs 4

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

ENTRYPOINT ["entrypoint.sh"]
CMD ["build"]
```

The `ruby` image installs gems into `/usr/local/bundle`, outside `/site`. The repository mount at `/site` therefore does not hide the installed gems.

The image holds the entry point but not `scripts/deploy.sh`. The entry point runs the deploy script from the mounted repository, so a change to the deploy script needs no image rebuild.

### Entry Point

```sh
#!/bin/sh
# Container entry point. The Makefile mounts the repository at /site, which
# is the working directory. See docs/design.md, Entry Point.
set -eu

case "${1:-build}" in
  build)
    JEKYLL_ENV=production exec bundle exec jekyll build
    ;;
  serve)
    exec bundle exec jekyll serve --host 0.0.0.0 --livereload
    ;;
  deploy)
    JEKYLL_ENV=production bundle exec jekyll build
    # Run the deploy script from the mounted repository, so a change to it
    # needs no image rebuild.
    exec sh scripts/deploy.sh
    ;;
  *)
    # Any other command runs as given, for example: bundle lock --update
    exec "$@"
    ;;
esac
```

### Pinned Dependencies

- Ruby--The image tag pins Ruby 3.3 and Debian 12 (bookworm).
- Gems--`Gemfile` names Jekyll with a `~>` version constraint (Jekyll 4.4.1 on 2026-12-17), and `bigdecimal`. Liquid needs `bigdecimal`, which Ruby 3.4 removes from the default gems. Ruby 3.3 prints a warning on each run until the Gemfile names it. `Gemfile.lock` records the exact versions and is committed.
- Platforms--`Gemfile.lock` lists both `x86_64-linux` and `aarch64-linux`. An Apple Silicon Mac builds an `aarch64` image, and GitHub Actions builds an `x86_64` image. Some gems, such as `sass-embedded`, ship a different native package per platform. Run `bundle lock --add-platform x86_64-linux aarch64-linux` once when you create the lock file. Bundler 2.5 also adds platforms such as `arm64-darwin` and `aarch64-linux-android` to a new lock file. Remove them with `bundle lock --remove-platform`, so the lock file lists only `aarch64-linux`, `aarch64-linux-gnu`, `x86_64-linux`, and `x86_64-linux-gnu`.
- AWS CLI--The `AWSCLI_VERSION` build argument pins the version (2.44.3 on 2026-12-17).
- Updates--`make update-gems` runs `bundle lock --update` inside the container with `BUNDLE_FROZEN=false`, then rebuilds the image. Review the `Gemfile.lock` diff before you commit it.

## Hosting

The site lives in a private S3 bucket. A CloudFront distribution serves it over HTTPS at https://puzzledpitcher.org and at each spelling variant. Only CloudFront can read the bucket, through an origin access control (OAC).

### Domains

https://puzzledpitcher.org is the one canonical address. The other 7 names redirect to it with HTTP status 301, which tells browsers and search engines that the move is permanent:

| Name | Role |
| --- | --- |
| `puzzledpitcher.org` | Canonical address |
| `www.puzzledpitcher.org` | Redirect |
| `puzzledpitcher.com` | Redirect |
| `www.puzzledpitcher.com` | Redirect |
| `puzzlepitcher.org` | Redirect |
| `www.puzzlepitcher.org` | Redirect |
| `puzzlepitcher.com` | Redirect |
| `www.puzzlepitcher.com` | Redirect |

All 8 names point at the same CloudFront distribution. One ACM certificate covers all 8. CloudFront accepts only certificates from the `us-east-1` region, so create the certificate there, whatever region holds the bucket. Route 53 already hosts DNS for all 4 domains. Today every name points at the Apache server that runs the placeholder page. Route 53 alias records can point an apex name such as `puzzlepitcher.com` at CloudFront, which a plain CNAME record cannot do. An alias record to CloudFront also works if the hosted zones and the distribution are in different AWS accounts.

### CloudFront Function

One CloudFront Function runs on every viewer request. It does two jobs:

1. It redirects every host name other than `puzzledpitcher.org` to the canonical address, and keeps the path.
2. It maps a folder address to its `index.html` file. Jekyll writes `about.md` to `about/index.html` (from `permalink: pretty`). CloudFront applies its default root object (`index.html`) only to `/`, so without this step `/about/` returns 404.

```js
// CloudFront Function for the viewer request event. Runtime:
// cloudfront-js-2.0. See docs/design.md, CloudFront Function.
//
// 1. Redirect every host name other than the canonical one (www names and
//    the spelling variants) to https://puzzledpitcher.org, keeping the path.
// 2. Map a folder address to its index.html. Jekyll writes about.md to
//    about/index.html, and CloudFront applies its default root object only
//    to "/", so without this step /about/ returns 404.
var CANONICAL_HOST = "puzzledpitcher.org";

function handler(event) {
  var request = event.request;
  var host = request.headers.host ? request.headers.host.value : "";

  // Send www and spelling-variant domains to the canonical address. The
  // redirect drops any query string. The site has no pages that use one.
  if (host !== CANONICAL_HOST) {
    return {
      statusCode: 301,
      statusDescription: "Moved Permanently",
      headers: {
        location: { value: "https://" + CANONICAL_HOST + request.uri }
      }
    };
  }

  // Map /about/ and /about to /about/index.html. A path whose last part has
  // a dot (main.css, favicon.svg) is a file and passes through unchanged.
  var uri = request.uri;
  var lastPart = uri.substring(uri.lastIndexOf("/") + 1);
  if (uri.endsWith("/")) {
    request.uri = uri + "index.html";
  } else if (lastPart.indexOf(".") === -1) {
    request.uri = uri + "/index.html";
  }
  return request;
}
```

The redirect drops any query string. The site has no pages that use one.

### Not-Found Page

CloudFront serves `404.md` for a missing page. Its front matter sets `permalink: /404.html`, because `permalink: pretty` would otherwise build it as `/404/index.html`. Set 2 custom error responses on the distribution:

| HTTP error code | Response page path | Response code |
| --- | --- | --- |
| 403 | `/404.html` | 404 |
| 404 | `/404.html` | 404 |

The 403 row is needed because S3 returns 403, not 404, for a missing object when the reader of the bucket (CloudFront) has no permission to list the bucket.

### One-Time AWS Configuration

Do these steps once, in the AWS console or with the AWS CLI. They are not part of the deploy.

1. Create the S3 bucket. Keep "Block all public access" turned on.
2. In `us-east-1`, request an ACM certificate for all 8 names in Domains, with DNS validation. In the ACM console, choose "Create records in Route 53" to add the validation records. If a hosted zone has a CAA record, ensure that it allows `amazon.com`, or ACM cannot issue the certificate.
3. Create the CloudFront Function from `infra/viewer-request.js` with the `cloudfront-js-2.0` runtime, and publish it.
4. Create the CloudFront distribution:
    - Origin--The S3 bucket, with a new origin access control.
    - Alternate domain names--Every name in Domains.
    - Certificate--The ACM certificate from step 2.
    - Viewer protocol policy--Redirect HTTP to HTTPS.
    - IPv6--On, so that the AAAA alias records work.
    - Default root object--`index.html`.
    - Viewer request function--The function from step 3.
    - Custom error responses--The 2 rows in Not-Found Page.
5. Add the bucket policy that the CloudFront console offers, which lets the distribution read the bucket.
6. Copy `infra/deploy-policy.example.json` to `infra/deploy-policy.json`, replace the placeholders (see Configuration Files), and create the IAM policy from it. Attach the policy to the deploy user or role.

### Cutover From the Placeholder Site

The new site replaces the placeholder page on the Apache server. Visitors keep seeing the placeholder until the Route 53 records change, so the CloudFront site can be built, deployed, and tested first.

Step 1. One day before the cutover, write down each current Route 53 record for the 8 names: type, value, and TTL. These are the rollback values. Then lower the TTL of each record to 60 seconds, so that the change in step 4 reaches visitors within about a minute instead of after the old TTL.

Step 2. Deploy the site with `make deploy`.

Step 3. Test the CloudFront site before any DNS change. `curl --resolve` sends a request to a CloudFront address while it uses the real host name, so the certificate and the CloudFront Function see the same request that a visitor's browser will send:

```sh
CF_DOMAIN=REPLACE_WITH_CLOUDFRONT_DOMAIN   # for example d111111abcdef8.cloudfront.net
CF_IP=$(dig +short "$CF_DOMAIN" | head -1)

# Expect 200 for the Home, FAQ, About, and Links pages.
curl -sI --resolve "puzzledpitcher.org:443:$CF_IP" https://puzzledpitcher.org/
curl -sI --resolve "puzzledpitcher.org:443:$CF_IP" https://puzzledpitcher.org/faq/
curl -sI --resolve "puzzledpitcher.org:443:$CF_IP" https://puzzledpitcher.org/about/
curl -sI --resolve "puzzledpitcher.org:443:$CF_IP" https://puzzledpitcher.org/links/

# Expect 404 for a missing page.
curl -sI --resolve "puzzledpitcher.org:443:$CF_IP" https://puzzledpitcher.org/no-such-page/

# Expect 301 to https://puzzledpitcher.org/ for each of the 7 other names.
for name in www.puzzledpitcher.org puzzledpitcher.com www.puzzledpitcher.com \
            puzzlepitcher.org www.puzzlepitcher.org puzzlepitcher.com www.puzzlepitcher.com; do
  curl -sI --resolve "$name:443:$CF_IP" "https://$name/" | grep -iE '^(HTTP|location)'
done
```

A browser cannot do this test through the `cloudfront.net` name, because the CloudFront Function redirects that name to https://puzzledpitcher.org, which is still the placeholder.

Step 4. In each of the 4 hosted zones, replace the records for the apex name and the `www` name with 2 alias records each: an `A` record and an `AAAA` record, both with the CloudFront distribution as the target. A `www` name that is a CNAME record now must lose that record first, because Route 53 does not allow a CNAME record and an alias record with the same name.

Step 5. Verify the site in a browser at all 8 names. Keep the Apache placeholder server running until the site works at every name.

To roll back, change the records back to the values from step 1.

## Deployment

`scripts/deploy.sh` runs inside the container after `jekyll build`. It copies `_site/` to the bucket, then clears the CloudFront cache so that visitors see the change.

```sh
#!/bin/sh
# Upload the built site (_site/) to S3 and clear the CloudFront cache.
# The container entry point runs this after jekyll build (make deploy).
# See docs/design.md, Deployment.
set -eu

: "${S3_BUCKET:?set S3_BUCKET in .env (copy dot.env to .env first)}"
: "${CLOUDFRONT_DISTRIBUTION_ID:?set CLOUDFRONT_DISTRIBUTION_ID in .env (copy dot.env to .env first)}"

# Stop before any AWS call if .env still holds a placeholder from dot.env.
for name in S3_BUCKET CLOUDFRONT_DISTRIBUTION_ID; do
  eval "value=\$$name"
  case "$value" in
    REPLACE_WITH_*)
      echo "deploy.sh: $name in .env is still the placeholder $value. Replace it with the real value, then run make deploy again." >&2
      exit 1
      ;;
  esac
done

if [ ! -f _site/index.html ]; then
  echo "deploy.sh: _site/index.html is missing. The Jekyll build did not run or failed." >&2
  exit 1
fi

# Assets (CSS, JavaScript, images): browsers keep them for 1 day. The
# font files go up separately below, so leave them out here.
aws s3 sync _site/assets "s3://${S3_BUCKET}/assets" \
  --delete --exclude "fonts/*.woff2" \
  --cache-control "public, max-age=86400"

# Fonts: set the content type explicitly, because the AWS CLI guesses
# content types from its own table, which can lack .woff2. 2 files of
# about 13 KB each go up on every deploy.
aws s3 cp _site/assets/fonts "s3://${S3_BUCKET}/assets/fonts" \
  --recursive --exclude "*" --include "*.woff2" \
  --content-type "font/woff2" --cache-control "public, max-age=86400"

# Pages and root files: browsers check for a new version after 5 minutes.
# Excluding assets/ also keeps --delete away from what the steps above
# uploaded.
aws s3 sync _site "s3://${S3_BUCKET}" \
  --delete --exclude "assets/*" \
  --cache-control "public, max-age=300"

# Clear the CloudFront cache. "/*" counts as 1 invalidation path, and AWS
# does not charge for the first 1,000 paths each month.
aws cloudfront create-invalidation \
  --distribution-id "${CLOUDFRONT_DISTRIBUTION_ID}" --paths "/*"

echo "deploy.sh: upload finished and CloudFront invalidation requested."
```

`--delete` removes files from the bucket that the new build no longer contains. The last sync excludes `assets/`, so it does not delete what the earlier steps uploaded.

The AWS CLI guesses each file's `Content-Type` from its own table of file extensions. That table could not be examined in the build image, so the script uploads the `.woff2` font files with an explicit `font/woff2` type instead of relying on the guess. After the first deploy, verify the content types of the other file types with `aws s3api head-object`.

## Credentials

No secret enters git or the image. The container receives credentials only at run time. The AWS account details are not known yet, so the repository holds example files with placeholders.

### Configuration Files

Each file that needs AWS account details has a committed example copy with placeholders. To configure a workstation, copy the example to the real file name and replace every value that starts with `REPLACE_WITH_`. Git ignores the real files.

The example for `.env` is named `dot.env`, not `.env.example`, so that it shows in a plain `ls` and in file browsers that hide dot files. `_config.yml` excludes it from the site build, because Jekyll copies files whose names do not start with a dot.

| Committed example | Real file (ignored by git) | Used by |
| --- | --- | --- |
| `dot.env` | `.env` | `make deploy` and `make shell` |
| `infra/deploy-policy.example.json` | `infra/deploy-policy.json` | One-Time AWS Configuration, step 7 |

`dot.env`:

```sh
# Example deploy settings for Puzzled Pitcher.
#
# Copy this file to .env in the repository root, then replace every value
# that starts with REPLACE_WITH_:
#
#   cp dot.env .env
#
# make deploy and make shell read .env and pass its values to the build
# container. Git ignores .env, so the real values never enter source
# control. Do not put real values in this file: git tracks it.
#
# scripts/deploy.sh stops with an error if S3_BUCKET or
# CLOUDFRONT_DISTRIBUTION_ID still starts with REPLACE_WITH_.
# See docs/design.md, Configuration Files.

# Profile name in ~/.aws/config that holds the deploy credentials. The
# Makefile mounts ~/.aws into the container, and the AWS CLI reads this
# profile from there.
AWS_PROFILE=REPLACE_WITH_AWS_PROFILE_NAME

# Region of the S3 bucket, for example us-west-2.
AWS_REGION=REPLACE_WITH_BUCKET_REGION

# Name of the S3 bucket that holds the site.
S3_BUCKET=REPLACE_WITH_BUCKET_NAME

# ID of the CloudFront distribution, for example E1A2B3C4D5E6F7. The
# CloudFront console shows it in the distribution list.
CLOUDFRONT_DISTRIBUTION_ID=REPLACE_WITH_DISTRIBUTION_ID
```

`deploy.sh` stops with an error if `S3_BUCKET` or `CLOUDFRONT_DISTRIBUTION_ID` still starts with `REPLACE_WITH_`.

`infra/deploy-policy.example.json` allows only what `deploy.sh` does:

```json
{
  "Version": "2012-10-17",
  "Statement": [
    {
      "Sid": "ListSiteBucket",
      "Effect": "Allow",
      "Action": "s3:ListBucket",
      "Resource": "arn:aws:s3:::REPLACE_WITH_BUCKET_NAME"
    },
    {
      "Sid": "WriteSiteObjects",
      "Effect": "Allow",
      "Action": ["s3:PutObject", "s3:DeleteObject"],
      "Resource": "arn:aws:s3:::REPLACE_WITH_BUCKET_NAME/*"
    },
    {
      "Sid": "InvalidateSiteCache",
      "Effect": "Allow",
      "Action": "cloudfront:CreateInvalidation",
      "Resource": "arn:aws:cloudfront::REPLACE_WITH_ACCOUNT_ID:distribution/REPLACE_WITH_DISTRIBUTION_ID"
    }
  ]
}
```

### Secret Handling

- AWS credentials--The Makefile mounts `~/.aws` into the container, and `AWS_PROFILE` selects the profile. If the profile uses IAM Identity Center (SSO), run `aws sso login` on the host first, or run it in the container with `make shell`. The mount is not read-only, because the AWS CLI writes its token cache there.
- Build context--`.dockerignore` excludes `.env`, `.git/`, and `_site/`, so `docker build` never sends a secret to the image.

Because the image holds no secrets, you can push it to a public registry without leaking anything.

## Workflows

### Makefile

```make
# Host-side shortcuts. Each target runs the build image with the repository
# mounted at /site. See docs/design.md, Makefile.
#
# Run make with no target to list the targets. The help target prints every
# target that has a "## description" comment on its line.

IMAGE := site-builder
RUN   := docker run --rm -v "$(CURDIR)":/site

.DEFAULT_GOAL := help
.PHONY: help image serve build deploy shell update-gems

help: ## List the targets (the default target)
	@echo "Usage: make <target>"
	@echo
	@awk 'BEGIN { FS = ":.*## " } /^[a-zA-Z0-9_-]+:.*## / { printf "  %-12s %s\n", $$1, $$2 }' $(MAKEFILE_LIST)

image: ## Build the Docker image (the other targets run this first)
	docker build -f docker/Dockerfile -t $(IMAGE) .

serve: image ## Preview the site at http://localhost:4000, reloading on each save
	$(RUN) -it -p 4000:4000 -p 35729:35729 $(IMAGE) serve

build: image ## Build the production site into _site/
	$(RUN) $(IMAGE) build

deploy: image ## Build the site, upload it to S3, and clear the CloudFront cache (needs .env)
	$(RUN) --env-file .env -v "$(HOME)/.aws":/root/.aws $(IMAGE) deploy

shell: image ## Open a shell in the build container with .env and ~/.aws loaded
	$(RUN) -it --env-file .env -v "$(HOME)/.aws":/root/.aws $(IMAGE) sh

update-gems: image ## Update Gemfile.lock to the newest allowed gem versions, then rebuild the image
	$(RUN) -e BUNDLE_FROZEN=false $(IMAGE) bundle lock --update
	$(MAKE) image
```

`help` is the default target. It prints each target that has a `## description` comment on its target line, so a new target appears in the list when it gets that comment.

Docker caches each image layer, so `make image` takes about one second when `Gemfile.lock` and the Dockerfile have not changed.

### Add or Change a Page

1. Create or edit a Markdown file, such as `about.md`, with front matter (`title`, `layout: page`).
2. To show the page in the header menu, add it to `_data/navigation.yml`.
3. Run `make serve` and open `http://localhost:4000`. The page reloads on each save.
4. Commit and push to `main`.
5. Run `make deploy` from an up-to-date copy of `main`.

### Change the Theme

1. Run `make serve`.
2. Edit files under `_layouts/`, `_includes/`, `_sass/`, or `assets/`.
3. Verify the change in the browser in both the dark and the light scheme, and at a width under 900 px for the mobile menu.
4. Commit, push, and deploy.

### Later: Automatic Deploys

The site deploys by hand. A GitHub Actions workflow can later build each pull request and deploy `main`, with the same Dockerfile. It would get short-lived AWS credentials from an IAM role through OpenID Connect (OIDC), so no long-lived access key would exist to leak.

## Open Questions

- AWS account details (account ID, region, bucket name, distribution ID, deploy profile) come later. Until then, the example files hold placeholders (see Configuration Files).

## Next Steps

1. Get the AWS account details.
2. Create the local git repository with the layout above, `Gemfile`, and the Dockerfile.
3. Generate `Gemfile.lock` with both Linux platforms.
4. Copy the color variables, header, layout grid, and mobile menu CSS from the WordPress `style.css` into `_sass/`. Leave out the Underscores boilerplate and the event, city, and location puzzle rules.
5. Download the Mulish Light and Bold files and the license into `assets/fonts/`, and add `_sass/_fonts.scss`.
6. Move the logo to `assets/logo/`, create the favicons, and create the 3 interface icons.
7. Build the `default` and `page` layouts and the light and dark switch, then verify `make serve` and `make build` with `index.md`, `about.md`, and `404.md`.
8. Create the GitHub repository and push the local repository to it. Squash the intermediate commits first, if wanted.
9. Do the One-Time AWS Configuration.
10. Add the deploy script, and copy `dot.env` to `.env` with the real values.
11. Do the Cutover From the Placeholder Site.
12. Verify that the light choice survives a browser restart.
