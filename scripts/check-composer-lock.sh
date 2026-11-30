#!/usr/bin/env bash

set -euo pipefail

lock="${1:-composer.lock}"

if [[ ! -f "$lock" ]]; then
    echo "Missing $lock"
    exit 1
fi

if grep -n -E '"type"[[:space:]]*:[[:space:]]*"path"' "$lock"; then
    echo
    echo "composer.lock records a local path package."
    echo "Refresh the published lock before committing:"
    echo "  COMPOSER_HOME=\"\$HOME/.composer\" composer update sleak/support sleak/query sleak/gutenberg sleak/parity"
    exit 1
fi
