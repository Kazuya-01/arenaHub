#!/bin/bash
DIR="/home/syarif/htdocs/arenaHub"
LOG="$DIR/storage/logs/arenahub.log"

while true; do
    php "$DIR/artisan" serve --port=8000 --no-reload >> "$LOG" 2>&1 &
    SERVE_PID=$!
    wait $SERVE_PID 2>/dev/null
    sleep 2
done
