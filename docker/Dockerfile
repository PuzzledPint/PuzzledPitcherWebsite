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
