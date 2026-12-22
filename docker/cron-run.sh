#!/bin/sh
set -eu

if [ -r /etc/default/crm-env ]; then
  . /etc/default/crm-env
fi

cd /var/www/html
exec "$@"
