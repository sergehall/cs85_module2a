#!/usr/bin/env bash

set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
HOST="${HOST:-127.0.0.1}"
START_PORT="${PORT:-8085}"
MAX_PORT="${MAX_PORT:-8110}"

is_port_available() {
    php -r '
        $host = $argv[1];
        $port = (int) $argv[2];
        $server = @stream_socket_server("tcp://{$host}:{$port}", $errorCode, $errorMessage);

        if ($server === false) {
            exit(1);
        }

        fclose($server);
        exit(0);
    ' "$HOST" "$1"
}

PORT="$START_PORT"

while ! is_port_available "$PORT"; do
    echo "Port $PORT is already in use. Trying the next port..."
    PORT=$((PORT + 1))

    if [ "$PORT" -gt "$MAX_PORT" ]; then
        echo "Could not find an available port between $START_PORT and $MAX_PORT."
        echo "Stop another server or run with a custom port, for example:"
        echo "PORT=8090 ./scripts/start-server.sh"
        exit 1
    fi
done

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
