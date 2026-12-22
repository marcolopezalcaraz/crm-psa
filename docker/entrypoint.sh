#!/usr/bin/env sh
set -eu

mkdir -p \
    /var/www/html/logs \
    /var/www/html/storage/private \
    /var/www/html/storage/media/tutoriales \
    /var/lib/php/sessions

chown -R www-data:www-data \
    /var/www/html/logs \
    /var/www/html/storage/private \
    /var/www/html/storage/media/tutoriales \
    /var/lib/php/sessions

if [ "${1:-}" = "cron" ]; then
    zone="${APP_TIMEZONE:-America/Asuncion}"
    test -f "/usr/share/zoneinfo/$zone"
    ln -snf "/usr/share/zoneinfo/$zone" /etc/localtime
    export TZ="$zone"
    umask 077
    : > /etc/default/crm-env
    for name in \
        APP_ENV APP_DEBUG APP_TIMEZONE CRM_PUBLIC_URL TRUST_PROXY_HEADERS \
        SESSION_IDLE_TIMEOUT APP_SOURCE_URL APP_SOURCE_ACCESS_URL \
        DB_HOST DB_PORT DB_NAME DB_USER DB_PASS \
        SASYF_ENABLED SASYF_EVALUATION_MODE SASYF_ON_REQUEST_MODE SASYF_DSN SASYF_USER SASYF_PASS \
        SQLANY17 LD_LIBRARY_PATH ODBCINI \
        SMTP_HOST SMTP_PORT SMTP_SECURE SMTP_USERNAME SMTP_PASSWORD \
        SMTP_FROM_EMAIL SMTP_FROM_NAME SMTP_REPLY_TO SMTP_TIMEOUT
    do
        eval "value=\${$name-}"
        escaped=$(printf "%s" "$value" | sed "s/'/'\\\\''/g")
        printf "export %s='%s'\n" "$name" "$escaped" >> /etc/default/crm-env
    done
    chown root:www-data /etc/default/crm-env
    chmod 0640 /etc/default/crm-env
fi

exec "$@"
