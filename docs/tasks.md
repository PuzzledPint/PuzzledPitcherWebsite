# Puzzled Pitcher Site Tasks

This list follows `docs/design.md`. A section name in quotation marks, such as "Dockerfile", refers to that section of the design. Work the sections in order. Tasks inside a section can run in any order unless a task says otherwise.

## Inputs

These tasks block the AWS work. They do not block the implementation tasks.

- [ ] Get the AWS account ID that will hold the bucket and the CloudFront distribution.
- [ ] Choose the AWS region for the S3 bucket.
- [ ] Choose the S3 bucket name.
- [ ] Choose the name of the AWS profile that `make deploy` uses on a workstation.
- [ ] Determine whether the Route 53 hosted zones are in the same AWS account as the site. Alias records work across accounts, but the person who edits the records needs access to the hosted zones.

## Repository Setup

- [x] Run `git init -b main` in the project root to create the local repository. The GitHub repository comes later (see GitHub Repository).
- [x] Add `LICENSE` with the GPL v2 text from `docs/puzzled-pint-wordpress-theme/LICENSE`.
- [x] Add `.gitignore` with `_site/`, `.jekyll-cache/`, `.env`, and `infra/deploy-policy.json`.
- [x] Add `.dockerignore` with `.git/`, `_site/`, and `.env`.
- [x] Add `_config.yml` with `title`, `url`, `permalink: pretty`, and the `exclude` list from "Repository Layout".
- [x] Add `Gemfile` with Jekyll 4.x and a `~>` version constraint.
- [x] Commit the design (`docs/design.md`), this task list, the WordPress reference theme, and the logo source files in `docs/images/` as the first commit.
- [ ] Commit each later section as it is finished. These intermediate commits stay local until the GitHub Repository section.

## Build Container

- [x] Add `docker/Dockerfile` from "Dockerfile". The entry point runs `scripts/deploy.sh` from the mounted repository, so the Dockerfile does not copy it.
- [x] Find the current AWS CLI 2.x release and set `AWSCLI_VERSION` to it.
- [x] Add `docker/entrypoint.sh` from "Entry Point" and make it executable.
- [x] Add the `Makefile` from "Makefile", with `help` as the default target. It lists each target that has a `## description` comment.
- [x] Generate `Gemfile.lock` with the plain `ruby:3.3-slim-bookworm` image, because the project image copies `Gemfile.lock` and cannot build without it.
- [x] Run `bundle lock --add-platform x86_64-linux aarch64-linux`, remove the other platforms with `bundle lock --remove-platform`, and commit `Gemfile.lock`.
- [x] Add `bigdecimal` to the Gemfile to stop the Ruby 3.4 warning that Liquid causes.
- [x] Build the image for `linux/amd64` and verify that Jekyll and the AWS CLI run in it.
- [x] Run `make image` and verify that the image builds.
- [x] Run `make image` a second time and verify that Docker uses the cached layers.

## Theme Styles

- [x] Create `assets/css/main.scss` as the Sass entry point.
- [x] Copy the color variables from the WordPress `style.css` into `_sass/_variables.scss`. Move them from `body` to `:root`, and from `body.light` to `:root.light`.
- [x] Copy the header bar styles, with `--hf-background: #444444` for both color schemes.
- [x] Copy the `.content-width` and `.h-grid` layout styles.
- [x] Copy the navigation and mobile menu styles, with the 900 px breakpoint.
- [x] Copy the needed normalize and base typography rules. Leave out the Underscores boilerplate for comments, widgets, galleries, and WordPress blocks.
- [x] Leave out every rule for events, cities, location puzzles, ribbons, spoilers, and archives.
- [x] Change every copied rule that starts with `body.light` to start with `:root.light`.
- [x] Keep the Underscores copyright notice at the top of the copied CSS.
- [x] Add new header styles for the logo and the site title side by side (`.site-branding`, `.site-logo`, `.site-title`).
- [x] Set `sass: sourcemap: development` in `_config.yml`, so the production build writes no source map.

## Fonts

- [x] Download `@fontsource/mulish` 5.3.1 with the commands in "Font Files".
- [x] Copy `mulish-latin-300-normal.woff2` and `mulish-latin-700-normal.woff2` into `assets/fonts/`.
- [x] Copy the package `LICENSE` file to `assets/fonts/OFL.txt`.
- [x] Add `assets/fonts/README.md` that records the Fontsource package name, version, and SHA-256 sums, and exclude it from the build in `_config.yml`.
- [x] Add `_sass/_fonts.scss`, loaded last in `assets/css/main.scss` so its `b, strong` rule overrides normalize, from "CSS": the 2 `@font-face` rules, `body { font-weight: 300; }`, and `b, strong { font-weight: 700; }`.
- [x] Verify that no file outside `docs/` refers to Google Fonts or to Pirata One.

## Logo and Icons

- [x] Move `docs/images/PuzzledPitcher.svg` to `assets/logo/puzzled-pitcher.svg`.
- [x] Move `docs/images/PuzzledPitcher.png` to `assets/logo/puzzled-pitcher.png`.
- [x] Create `assets/logo/favicon.ico` with 16, 32, and 48 px sizes inside.
- [x] Create `assets/logo/apple-touch-icon.png` at 180 x 180 px on a white background.
- [x] Create `assets/logo/favicon.svg`, which draws the pitcher light in a browser with a dark color scheme.
- [x] Add `assets/logo/README.md` with the commands that create the favicons, and exclude it from the build.
- [x] Create `_includes/icons/bars.svg` for the mobile menu button.
- [x] Create `_includes/icons/sun.svg` with `class="icon-sun"` on the `<svg>` element.
- [x] Create `_includes/icons/moon.svg` with `class="icon-moon"` on the `<svg>` element.
- [x] Verify that no file outside `docs/` refers to Font Awesome or uses an `fa-` class.

## Layouts and Includes

- [x] Create `_includes/head.html` with the meta tags, the stylesheet link, the font preload link, the favicon links (`favicon.ico`, `favicon.svg`, and `apple-touch-icon.png`), and the `og:image` tag for the PNG logo.
- [x] Create `_includes/header.html` with the logo at 80 px tall, the "Puzzled Pitcher" site title text, and the menu from `_data/navigation.yml`. Render the mobile menu close control as the first menu item, because `_sass/_navigation.scss` hides `#primary-menu li:first-of-type` at 900 px and wider.
- [x] Copy `js/navigation.js` from the WordPress theme to `assets/js/navigation.js` and load it from the layout.
- [x] Create `_includes/footer.html` from "Light and Dark Switch", step 2.
- [x] Create `_layouts/default.html` with the page shell: head, header, main content, and footer.
- [x] Create `_layouts/page.html` with the page title and content.
- [x] Add the front page styles from the WordPress theme: a hidden `h1` (`.text-assistive`) and a larger first paragraph (`.with-lead`) on the Home page.
- [x] Copy `assets/logo/favicon.ico` to `favicon.ico` at the repository root.
- [x] Preview the logo height in the header and adjust it if needed. 80 px looks right at desktop and phone widths.
- [x] Verify the mobile menu at 390 px: the menu button shows, and the open menu shows the close control, Home, and About.

## Light and Dark Switch

- [x] Add the inline cookie script to `_includes/head.html`, before the stylesheet link ("Light and Dark Switch", step 1).
- [x] Create `assets/js/mode.js` ("Light and Dark Switch", step 3), and load it from `_layouts/default.html` with `defer`.
- [x] Add the button styles to `_sass/_footer.scss` ("Light and Dark Switch", step 4).
- [x] Verify that a first visit shows the dark scheme.
- [x] Verify that the button switches the scheme and changes its label and icon.
- [x] Verify that the choice survives a page reload and a browser restart.
- [x] Verify that a light page does not flash dark on load. The head script runs before the stylesheet link and sets the class on `<html>` before the first paint. Confirm this by eye in Safari, Chrome, and Firefox during Local Verification.
- [x] Verify that the button stays hidden when JavaScript is turned off.
- [x] Verify that the keyboard can reach and press the button.

## Content

- [x] Create `index.md` (Home) with `layout: page` and placeholder text.
- [x] Create `about.md` (About) with `layout: page` and placeholder text.
- [x] Create `404.md` with `permalink: /404.html` and a link back to the Home page.
- [x] Create `_data/navigation.yml` with the Home and About items from "Pages".
- [x] Write the first Home page text from the puzzledpint.org Puzzled Pitcher page and the save-the-date graphics: the April 24, 2027 date, the Around the World in 80 Days theme, and the poster.
- [x] Write the first About page text: what Puzzled Pitcher and Puzzled Pint are, and where to find updates.
- [x] Add the Links page (`links.md`) and its menu item: Puzzled Pint, Puzzling Basics, Code Sheet, and Puzzle Hunt Calendar.
- [x] Add the FAQ page (`faq.md`) as a "coming soon" placeholder, between Home and About in the menu.
- [ ] Write the FAQ answers.
- [ ] Replace the save-the-date content with event details (locations, times, registration) when the organizers announce them.

## Local Verification

- [x] Run `make serve` and verify the Home, About, and 404 pages at `http://localhost:4000`.
- [x] Verify each page in the dark and the light scheme.
- [x] Verify the mobile menu at a width under 900 px.
- [x] Verify that bold text and headings use the Mulish Bold file, not a fake bold.
- [x] Verify in the browser developer tools that the page makes no request to Google Fonts or Font Awesome.
- [x] Run `make build` and verify that `_site/` holds `index.html`, `about/index.html`, `404.html`, and no files from `docker/`, `scripts/`, `infra/`, or `docs/`.
- [x] Verify the pages in Chrome and Firefox.
- [ ] Verify the pages in Safari. Headless Safari is not available, so a person does this check.
- [ ] Switch to light, reload, and watch for a dark flash in Safari, Chrome, and Firefox.

## Deploy Tooling

- [x] Add `scripts/deploy.sh` from "Deployment" and make it executable. It uploads the `.woff2` files with an explicit `font/woff2` content type.
- [x] Add `dot.env`, the example `.env` file with placeholders and copy instructions, from "Configuration Files". Exclude it from the site build.
- [x] Add `infra/deploy-policy.example.json` from "Configuration Files".
- [x] Add `infra/viewer-request.js` from "CloudFront Function", and verify it with Node.js for `/`, `/about/`, `/about`, file paths, and all 7 redirect names.
- [x] Run the deploy with `dot.env` and with `.env` (distribution ID not set yet), and verify that `deploy.sh` stops with the placeholder error before any AWS call.
- [x] Add `README.md` with the commands to preview, build, and deploy, and the steps to create `.env` from `dot.env`.

## GitHub Repository

These tasks upload the local repository to GitHub. Do them after Deploy Tooling and before the first deploy.

- [x] Run `git ls-files` and verify that no `.env`, `infra/deploy-policy.json`, or `_site/` file is in the repository.
- [x] Run `git log --all --name-only` and verify that no earlier commit holds one of those files.
- [x] Decide whether to squash the intermediate commits into 1 commit. Squash them if any earlier commit holds a file that must not be public, because a push uploads every commit in the history.
- [x] To squash, run `git reset --soft "$(git rev-list --max-parents=0 HEAD)"`, then `git commit --amend`, and write one commit message for the whole project.
- [x] Create the GitHub repository without a README, license, or `.gitignore`, so that the first push does not conflict with local files.
- [x] Choose whether the GitHub repository is public or private. It is public: PuzzledPint/PuzzledPitcherWebsite.
- [x] Run `git remote add origin <repository URL>`.
- [ ] Run `git push -u origin main`.
- [ ] Verify on GitHub that the files and the commit history match the local repository.

## One-Time AWS Configuration

These tasks need the values from Inputs.

- [ ] Create the S3 bucket with "Block all public access" turned on.
- [ ] Verify that no CAA record in the 4 hosted zones blocks `amazon.com`.
- [ ] In `us-east-1`, request an ACM certificate for all 8 names, with DNS validation.
- [ ] Add the validation records with "Create records in Route 53" and wait until ACM issues the certificate.
- [ ] Create the CloudFront Function from `infra/viewer-request.js` with the `cloudfront-js-2.0` runtime, and publish it.
- [ ] Test the CloudFront Function in the console with a request for each of `/`, `/about/`, `/about`, and a request with host `puzzlepitcher.com`.
- [ ] Create the CloudFront distribution with the settings in "One-Time AWS Configuration", step 4, including IPv6.
- [ ] Verify that the distribution uses the `CachingOptimized` cache policy, which leaves cookies out of the cache key.
- [ ] Add the custom error responses for 403 and 404 from "Not-Found Page".
- [ ] Add the bucket policy that lets the distribution read the bucket.
- [ ] Copy `infra/deploy-policy.example.json` to `infra/deploy-policy.json` and replace the placeholders.
- [ ] Create the IAM deploy policy and attach it to the deploy user or role.
- [ ] Configure the deploy profile in `~/.aws/config` on the workstation that deploys.
- [ ] Copy `dot.env` to `.env` and replace the placeholders. (`.env` exists with the profile, region, and bucket. The distribution ID waits for the CloudFront distribution.)

## Deployment and Cutover

These tasks follow "Cutover From the Placeholder Site". Do them in order.

- [ ] One day before the cutover, record the type, value, and TTL of each current Route 53 record for the 8 names.
- [ ] Lower the TTL of each of those records to 60 seconds.
- [ ] Run `make deploy` and verify that the S3 sync and the CloudFront invalidation succeed.
- [ ] Run `aws s3api head-object` on one file of each type (`.html`, `.css`, `.js`, `.svg`, `.png`, `.ico`, `.woff2`, `.txt`) and verify its `ContentType` and `CacheControl`.
- [ ] Run the `curl --resolve` tests and verify 200 for `/` and `/about/`.
- [ ] Verify 404 for a missing page with the `curl --resolve` test.
- [ ] Verify a 301 to `https://puzzledpitcher.org/` for each of the 7 other names with the `curl --resolve` test.
- [ ] In each hosted zone, remove any CNAME record for the `www` name.
- [ ] In each hosted zone, create `A` and `AAAA` alias records to the distribution for the apex name and the `www` name.
- [ ] Verify the site in a browser at all 8 names.
- [ ] Verify that `http://puzzledpitcher.org/` redirects to `https://puzzledpitcher.org/`.
- [ ] Keep the Apache placeholder server running until every name works.

## After Launch

- [ ] Verify that the light choice survives a browser restart on the live site.
- [ ] Verify that a change to a page reaches the live site within a few minutes after `make deploy`.
- [ ] Shut down the Apache placeholder server, if nothing else uses it.

## Later

These tasks are outside the first release.

- [ ] Add a GitHub Actions workflow that builds each pull request ("Later: Automatic Deploys").
- [ ] Add automatic deploys from `main` with short-lived AWS credentials through OIDC.
- [ ] Add the `latin-ext` Mulish files if a page needs accented letters outside basic Latin.
