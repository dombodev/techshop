#!/usr/bin/env bash
# Local quality gate, run inside the app container. Stops at the first failing step.
set -euo pipefail

cd "$(dirname "${BASH_SOURCE[0]}")/.."

service=techshop_php_apache

run() {
    local name=$1
    shift
    echo "==> ${name}"
    if ! docker compose exec -T "$service" "$@"; then
        echo "gate: FAILED at ${name}" >&2
        exit 1
    fi
}

run phpcs vendor/bin/phpcs
run phpstan vendor/bin/phpstan analyse
run phpunit vendor/bin/phpunit tests

echo "gate: passed"
