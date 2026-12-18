# Puzzled Pitcher Site

This repository holds the Puzzled Pitcher website, https://puzzledpitcher.org. Jekyll builds the site from Markdown pages and a custom theme. The theme takes its look from the Puzzled Pint WordPress theme. A Docker image holds every build and deploy tool, so a workstation needs only Docker and `make`. The site deploys to an S3 bucket behind CloudFront.

The design is in `docs/design.md`, and the task list is in `docs/tasks.md`.

## Requirements

- Docker
- `make`
- For deploys only: an AWS profile in `~/.aws/config` that can write to the site bucket and invalidate the CloudFront cache (see `infra/deploy-policy.example.json`)

## Commands

| Command | What it does |
| --- | --- |
| `make` or `make help` | List the targets with a one-line description of each |
| `make serve` | Build the site and serve it at http://localhost:4000. The page reloads after each saved change |
| `make build` | Build the production site into `_site/` |
| `make deploy` | Build the production site and upload it to S3, then clear the CloudFront cache. Needs `.env` |
| `make shell` | Open a shell in the build container, with `.env` and `~/.aws` loaded |
| `make image` | Build the Docker image. The other commands run this first |
| `make update-gems` | Update `Gemfile.lock` to the newest gem versions that the `Gemfile` allows, then rebuild the image |

## Add or Change a Page

1. Create or edit a Markdown file in the repository root, such as `about.md`. Give it front matter with `title` and `layout: page`.
2. To show the page in the header menu, add it to `_data/navigation.yml`.
3. Run `make serve` and verify the page at http://localhost:4000.
4. Commit the change.
5. Run `make deploy`.

To center an image on a page, add `{: .aligncenter}` right after the image in the Markdown.

## Configure Deploys

`make deploy` reads its settings from `.env`. Git ignores `.env`, so the real values never enter source control. `dot.env` is the committed example with placeholders.

1. Copy the example: `cp dot.env .env`.
2. In `.env`, replace every value that starts with `REPLACE_WITH_`.
3. If the AWS profile uses IAM Identity Center (SSO), run `aws sso login --profile <profile>` on the host, or run it inside `make shell`.

`scripts/deploy.sh` stops with an error, before any AWS call, if `S3_BUCKET` or `CLOUDFRONT_DISTRIBUTION_ID` still holds a placeholder.

## Repository Layout

| Path | Contents |
| --- | --- |
| `index.md`, `about.md`, `404.md` | Pages |
| `_data/navigation.yml` | Header menu items |
| `_layouts/`, `_includes/`, `_sass/`, `assets/` | Theme |
| `assets/fonts/`, `assets/logo/` | Self-hosted Mulish font and the logo files. Each folder has a README that says where its files come from |
| `docker/` | Build image and its entry point |
| `scripts/deploy.sh` | Upload step that runs inside the container |
| `infra/` | CloudFront Function and the example IAM policy |
| `docs/` | Design, task list, and the reference copy of the WordPress theme |

## License

GPL v2 or later, as for the Puzzled Pint WordPress theme (see `LICENSE`). The Mulish font uses the SIL Open Font License 1.1 (see `assets/fonts/OFL.txt`).
