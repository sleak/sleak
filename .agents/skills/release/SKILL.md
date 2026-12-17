---
name: release
description: >-
  Cuts a Sleak theme release: style.css, changelog, Composer lock, an
  annotated tag with no v prefix, and a GitHub release. Use when releasing,
  tagging, publishing, or bumping the theme, or when the user mentions a
  version, changelog, Packagist, or style.css.
---

# Release Sleak

The theme version is `Version` in `style.css` and the git tag. `composer.json` has no version field. Do not add one. The package name stays `sleak/sleak`.

Tags have no `v` prefix. `3.5.0` matches `style.css` and the existing tags. A `v3.5.0` tag would not match them.

`.github/workflows/release.yml` runs on a tag with no `v` prefix. It repeats the CI checks, then opens the GitHub release. Do not create that release with `gh release create`.

## Before the commit

1. Release from `main`. The tree is clean apart from the release edits. A lock linked to `~/Packages` for local development is not clean: restore it with `git checkout composer.lock && composer install` first (see "Local package development" in `AGENTS.md`).
2. Set `Version` in `style.css` to the new version.
3. In `CHANGELOG.md`, add `## x.y.z - YYYY-MM-DD` and keep Added and Changed. There is no Unreleased heading today; do not invent a second style.
4. When a package constraint no longer covers the tags being installed, raise `sleak/support`, `sleak/query`, `sleak/gutenberg`, or `sleak/parity` in `composer.json`.
5. Refresh `composer.lock` only for those packages, with a Composer home that has no path repositories: `COMPOSER_HOME="$HOME/.composer" composer update sleak/support sleak/query sleak/gutenberg sleak/parity` without `--with-dependencies`. A plain `composer update` inside the Valet site rewrites the lock to local paths.
6. The lock must record GitHub source and dist URLs (`github.com/sleak/...` and `api.github.com` zipballs). Run `scripts/check-composer-lock.sh` before the commit. It rejects a path lock, and CI runs it. Do not commit a path lock.
7. Do not run `npm run build`. Its `prebuild` hook rewrites the parity manifest. When theme assets changed, run `npx vite build`.

Use the version the user named. Otherwise pick the next semantic version: patch for fixes, minor for compatible additions, major for breaks.

Publish packages before the theme when they ship together: Support, Query, Gutenberg, Parity, then the theme. The theme lock can only point at tags that already exist.

## Tag

Annotated tag, no `v` prefix, same number as `style.css`.

```bash
git tag -a X.Y.Z -m "Release Sleak X.Y.Z."
git push origin HEAD
git push origin X.Y.Z
```

Push the commit, then the tag. Do not move, delete, or force-push a tag that is already on origin.

## After the tag

`.github/workflows/release.yml` runs on the tag. It repeats the CI checks, then opens the GitHub release. The body is the changelog section for that version. Do not create that release with `gh release create`. Do not attach a zip. Packagist, when the theme is submitted, reads the tag.

Watch the Release workflow. Fix a failed run with a new commit and a new tag.

## Back to local packages

To keep developing against the local packages, link them again with `composer update sleak/support sleak/query sleak/gutenberg sleak/parity` inside the Valet site. The site Composer home maps them to `~/Packages` with a `1.x-dev` version alias. That rewrites the lock to path packages again; leave it uncommitted.
