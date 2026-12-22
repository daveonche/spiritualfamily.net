# NOTE: no `# syntax=` directive on purpose. The bundled BuildKit frontend
# (Engine 23+) supports the heredoc below, and a directive would make every
# build resolve docker/dockerfile:1 from the registry — which fails behind
# a Windows-only credential helper when built from inside the AI-assistant
# container (docker-credential-desktop.exe cannot execute there).  

# App image for the legacy Elgg 2.3.17 baseline (Story S1.1):
# upstream PHP webserver + Composer 2, so composer.json /
# composer.lock work can run inside the orchestration.
#
# Parameterized (Story S1.2): the PHP runtime version enters as the
# PHP_VERSION build arg — Compose supplies the pinned value (compose.yml
# build.args); the default records the version pinned for the current
# journey stage in docs/baseline/baseline.md.
#
# Persistent mount targets (Story S1.3 Step 2): the base image
# pre-creates /var/www/{dataroot,cacheroot,assetroot} owned by
# www-data (33:33) — the web SAPI user — so first-use named-volume
# initialization (Docker copies the image mount point's ownership
# into an empty named volume) inherits the correct ownership. Do not
# add mkdir/chown here; a base-image change must preserve this.
#
# Base-image digest pins (composer stage 2026-10-14; runtime base
# re-resolved 2026-11-30 — both with `docker buildx imagetools inspect
# <name:tag>`; also recorded in
# docs/baseline/baseline.md, Base-Image Digest Pins):
# - composer:2 is pinned inline below (tag@sha256:<digest>). The digest
#   addresses an OCI image index; Docker resolves the runner platform's
#   manifest from it at pull time. This stage only contributes the
#   Composer phar and is version-agnostic, so a hard pin is safe here.
# - The runtime base stays tag-pinned (FROM ...:${PHP_VERSION}): in a
#   `name:tag@digest` reference the digest wins over the tag, so a
#   hard-coded 7.4 digest would silently pin every PHP_VERSION override
#   to 7.4 content — breaking the version-pair-agnostic build (S1.2).
#   The per-step pinned tag (recorded in docs/baseline/baseline.md) is
#   the runtime pin; CI's image-build job additionally verifies the tag
#   resolves to the recorded digest
#   sha256:81219c4055a577f76058fc3ac33c5e7592c7e06973db8d5845a310de7e311008
#   and fails the pipeline on upstream tag movement. Re-resolve after an
#   intentional base refresh with:
#   docker buildx imagetools inspect coldtrick/elgg_webserver:<tag>

ARG PHP_VERSION=8.5.13
ARG COOKIE_SECURE=On

FROM composer:2@sha256:af98f42dfff7c68ba8d53c2164fd9fde1087b7d449514baa38c418b1f6bc4bac AS composer

FROM coldtrick/elgg_webserver:${PHP_VERSION}

ARG COOKIE_SECURE

# Layer the Composer 2 phar onto the PHP 8.5 webserver image, plus a
# `composer` wrapper: the base image's php.ini restricts open_basedir to
# the web root, dataroot, /tmp and the cache/asset roots, so the phar at
# /usr/local/bin cannot run directly, and it disables putenv(), which
# Composer requires. The wrapper runs PHP with both restrictions cleared
# for the composer CLI only; the web SAPI's restrictions stay untouched.
# It also pins max_execution_time back to 0 for composer runs only: the
# repo's limits.ini (Story S1.11 Step 9) caps both SAPIs at 120s, and
# dependency updates legitimately run longer.
COPY --from=composer /usr/bin/composer /usr/local/bin/composer.phar

RUN <<EOF
printf '%s\n' \
    '#!/bin/sh' \
    'exec php -d open_basedir= -d disable_functions= -d max_execution_time=0 /usr/local/bin/composer.phar "$@"' \
    > /usr/local/bin/composer
chmod 0755 /usr/local/bin/composer
composer --version
EOF

# bcmath extension (Story S1.17): hypepayments' Amount class constructs
# Money\Money, and moneyphp/money requires ext-bcmath. The base image
# ships without it, so composer refuses to install the library and the
# campaign card fatals with "Class Money\Money not found". bcmath is a
# bundled PHP extension, so docker-php-ext-install builds it from the
# image's own PHP source — no package manager involved.
RUN docker-php-ext-install bcmath

# Outgoing-mail relay (Story S1.4 Step 3 duty check): the base image's
# stock /usr/sbin/sendmail cannot deliver from inside the container, so
# PHP mail() fails silently and uservalidationbyemail never reaches the
# dev MailHog extension. Install msmtp; the repo's docker/app/php/mail.ini
# points sendmail_path at the msmtp-sendmail wrapper (copied below),
# which assembles the msmtp invocation from the environment: host/port
# always, authentication/TLS when MAIL_SMTP_AUTH=on (compose.yml
# app.environment defaults; .env.example documents all).
# The base image's package manager is not pinned knowledge, so both
# common families are handled — exactly one branch runs.
RUN <<EOF
if command -v apk >/dev/null 2>&1; then
    apk add --no-cache msmtp
elif command -v apt-get >/dev/null 2>&1; then
    # Pin apt to a snapshot.debian.org timestamp — the same pattern the
    # CI composer-install job uses. The base image is never rebuilt
    # upstream, so its apt state is frozen while the live mirrors keep
    # moving: superseded .deb versions 404 from the CDN pool even while
    # a freshly fetched index still advertises them (observed 2026-11-30:
    # gsasl 1.10.0-4+deb11u3 on the PHP 7.4.27/bullseye build). A pinned
    # snapshot freezes index and pool together, so they can never
    # disagree. Known gap (observed 2026-11-30): this snapshot timestamp
    # itself 404s for bullseye-security/gsasl — its ingestion captured
    # the live archive's transient broken state (stale index + already-
    # removed pool file). Proven for trixie (CI composer-install green);
    # a future bullseye-era rebuild must pick an older timestamp and
    # verify its InRelease URLs first (the CI composer-install step
    # comment documents the procedure). The suite name comes from the
    # base image's own
    # VERSION_CODENAME, so one block serves every PHP_VERSION (bullseye
    # for 7.4, the 8.5 base's suite for 8.5). Check-Valid-Until=false:
    # frozen snapshots are "expired" by design; GPG verification is
    # unaffected. Acquire::Retries absorbs snapshot.debian.org's
    # per-request 503 rate limiting; the outer loop retries the whole
    # update+install on top of it.
    codename="$(. /etc/os-release && printf '%s' "$VERSION_CODENAME")"
    if [ -z "$codename" ]; then
        echo "cannot determine the Debian suite (VERSION_CODENAME empty)" >&2
        exit 1
    fi
    snapshot='20261130T000000Z'
    printf '%s\n' \
        "deb https://snapshot.debian.org/archive/debian/${snapshot}/ ${codename} main" \
        "deb https://snapshot.debian.org/archive/debian/${snapshot}/ ${codename}-updates main" \
        "deb https://snapshot.debian.org/archive/debian-security/${snapshot}/ ${codename}-security main" \
        > /etc/apt/sources.list
    apt_opts="-o Acquire::Retries=8 -o Acquire::Check-Valid-Until=false"
    installed=0
    attempt=1
    while [ "$attempt" -le 5 ]; do
        if apt-get $apt_opts update \
            && apt-get $apt_opts install -y --no-install-recommends msmtp; then
            installed=1
            break
        fi
        echo "apt attempt ${attempt}/5 failed against the pinned snapshot" >&2
        attempt=$((attempt + 1))
        sleep 10
    done
    if [ "$installed" -ne 1 ]; then
        echo "apt failed after 5 attempts against snapshot.debian.org@${snapshot}" >&2
        exit 1
    fi
    rm -rf /var/lib/apt/lists/*
else
    echo "unknown base image: no apk or apt-get found" >&2
    exit 1
fi
msmtp --version
EOF

# Authenticated submission (Story S1.6 Step 5): the sendmail wrapper that
# docker/app/php/mail.ini points at. It assembles the msmtp invocation from the
# environment — host/port always, auth/TLS only when MAIL_SMTP_AUTH=on —
# so the production credentials stay in the platform settings and never
# enter the image.
COPY docker/app/msmtp-sendmail.sh /usr/local/bin/msmtp-sendmail
RUN chmod 0755 /usr/local/bin/msmtp-sendmail

# Application source (Story S1.6): the production definition carries no
# repo bind mounts (Coolify v4.4.6 runs `up` without the cloned
# repository present, so repo-relative bind sources resolve to empty
# directories), so the image itself carries the web root: the committed
# src/ tree — composer.json, composer.lock, the tracked pinned vendor/
# (fresh_checkout.md: a fresh clone runs without composer install), and
# elgg-config — plus the docker/app/php/ ini overrides (mail.ini → msmtp). Build
# context is the repository root (compose.yml build.context), so these
# paths are repo-relative. No composer step here: the tracked tree is
# the pin; dependency changes land as committed vendor/ updates.
COPY src/ /var/www/html/
COPY docker/app/php/ /usr/local/etc/php/conf.d/

# Session cookie security (Story S1.17 regression fix): the base image's
# hardening.ini forces session.cookie_secure=On, so a browser drops the
# session cookie when the site is browsed over plain http (local dev) and
# login silently fails. Write the value from the COOKIE_SECURE build arg
# into a conf.d file that sorts after hardening.ini (z > h): local dev
# builds with Off, the https production deployment keeps the safe
# default On.
RUN printf 'session.cookie_secure = %s\n' "${COOKIE_SECURE}" > /usr/local/etc/php/conf.d/zz-session.ini

# The base image ships conf.d/sendmail.ini (sendmail_path pointing at the
# stock sendmail). PHP loads conf.d alphabetically and the last value wins,
# so that file shadows the repo's mail.ini (m < s) and mail() keeps handing
# messages to the stock sendmail — accepted into a local queue nothing
# drains (observed in production 2026-10-20: mail() returns true, messages
# vanish). Remove it so the msmtp relay config is the only sendmail_path.
RUN rm -f /usr/local/etc/php/conf.d/sendmail.ini
