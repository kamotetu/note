#!/bin/sh

if [ -n "${HOST_UID}" -a "${HOST_UID}" != "$(id -u apache)" ]; then
    usermod -u "${HOST_UID}" apache
fi

if [ -n "${HOST_GID}" -a "${HOST_GID}" != "$(id -g apache)" ]; then
    groupmod -g "${HOST_GID}" apache
fi

ini=$(cat << EOS
xdebug.client_host=${XDEBUG_CLIENT_HOST:-$(ip route | awk 'NR==1 {print $3}')}
xdebug.client_port=${XDEBUG_CLIENT_PORT}
xdebug.start_with_request=yes
xdebug.remote_cookie_expire_time=3600
xdebug.mode=debug
EOS
)
echo "${ini}" >> /etc/php.d/dev.ini

exec "$@"
