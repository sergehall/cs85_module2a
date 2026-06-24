#!/usr/bin/env bash

set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
HOST="${HOST:-127.0.0.1}"
PORT="${PORT:-8085}"

cd "$ROOT_DIR"

echo "Starting CS85 Module 2A PHP server..."
echo "Project: $ROOT_DIR"
echo "Home:    http://$HOST:$PORT/"
echo "Part A:  http://$HOST:$PORT/module2a/price_engine.php"
echo "Part B:  http://$HOST:$PORT/module2a/price_engine_refactored.php"
echo
echo "Press Ctrl+C to stop the server."
echo

php -S "$HOST:$PORT"
