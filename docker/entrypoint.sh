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
