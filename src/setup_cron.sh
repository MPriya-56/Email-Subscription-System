#!/bin/bash

# Absolute path to PHP executable (you can adjust this for shared hosting)
PHP_PATH="/usr/bin/php"

# Absolute path to cron.php (you can dynamically get current dir)
CRON_SCRIPT_PATH="$(cd "$(dirname "$0")"; pwd)/cron.php"

# Write CRON entry to crontab
( crontab -l 2>/dev/null; echo "0 9 * * * $PHP_PATH $CRON_SCRIPT_PATH" ) | crontab -

echo "✅ CRON job scheduled to run daily at 9:00 AM"
