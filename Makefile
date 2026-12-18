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
