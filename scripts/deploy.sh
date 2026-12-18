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
