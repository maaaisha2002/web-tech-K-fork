#!/bin/bash
# Mac only. Starts MySQL (if XAMPP MySQL is off) and PHP, then opens the website.
set -e

PROJECT="$(cd "$(dirname "$0")" && pwd)"
XAMPP="/Applications/XAMPP/xamppfiles"
DATA="$HOME/.campusconnect_mysql"

if [ ! -x "$XAMPP/bin/php" ]; then
    echo "XAMPP is not installed. Please install it first."
    exit 1
fi

# 1. Start MySQL on port 3307 if XAMPP MySQL is not running
if [ ! -S "$XAMPP/var/mysql/mysql.sock" ] && ! lsof -i :3307 -sTCP:LISTEN >/dev/null 2>&1; then
    if [ ! -d "$DATA/mysql" ]; then
        mkdir -p "$DATA"
        "$XAMPP/bin/mysql_install_db" --no-defaults --basedir="$XAMPP" --datadir="$DATA" \
            --auth-root-authentication-method=normal --skip-test-db >/dev/null
    fi

    nohup "$XAMPP/sbin/mysqld" --no-defaults --basedir="$XAMPP" --datadir="$DATA" \
        --socket="$DATA/mysql.sock" --port=3307 --bind-address=127.0.0.1 >/dev/null 2>&1 &
    sleep 5
fi

# 2. Start PHP on port 8013
if ! lsof -i :8013 -sTCP:LISTEN >/dev/null 2>&1; then
    nohup "$XAMPP/bin/php" -S localhost:8013 -t "$PROJECT" >/dev/null 2>&1 &
    sleep 1
fi

open "http://localhost:8013"
