#!/bin/sh
set -e

# Check if $UID and $GID are set, else fallback to default (1000:1000)
USER_ID=${UID:-1000}
GROUP_ID=${GID:-1000}

# Fix file ownership and permissions using the passed UID and GID
echo "Fixing file permissions with UID=${USER_ID} and GID=${GROUP_ID}..."
chown -R ${USER_ID}:${GROUP_ID} /var/www/storage /var/www/bootstrap/cache 2>/dev/null || echo "Some files could not be changed"
chmod -R ug+rwx /var/www/storage /var/www/bootstrap/cache 2>/dev/null || true

# Run the default command (e.g., php-fpm or bash)
exec "$@"
