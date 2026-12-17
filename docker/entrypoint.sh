#!/bin/bash
set -e

mkdir -p /run/mysqld
chown mysql:mysql /run/mysqld

if [ ! -d /var/lib/mysql/mysql ]; then
    echo "[init] Membuat data directory MariaDB..."
    mariadb-install-db --user=mysql --datadir=/var/lib/mysql
fi

echo "[init] Menyalakan MariaDB sementara untuk menyiapkan database..."
mariadbd --user=mysql --datadir=/var/lib/mysql --socket=/run/mysqld/mysqld.sock \
    --pid-file=/run/mysqld/mysqld.pid --bind-address=127.0.0.1 &
DB_PID=$!

until mariadb-admin --socket=/run/mysqld/mysqld.sock ping --silent; do
    sleep 1
done

mariadb --socket=/run/mysqld/mysqld.sock <<'SQL'
CREATE DATABASE IF NOT EXISTS portfolio_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'portfolio_user'@'127.0.0.1' IDENTIFIED BY 'portfolio_pass';
GRANT SELECT, INSERT ON portfolio_db.* TO 'portfolio_user'@'127.0.0.1';
FLUSH PRIVILEGES;
SQL

if ! mariadb --socket=/run/mysqld/mysqld.sock portfolio_db -e "SHOW TABLES LIKE 'messages';" | grep -q messages; then
    mariadb --socket=/run/mysqld/mysqld.sock portfolio_db < /docker-entrypoint-initdb.d/init.sql
fi
mariadb-admin --socket=/run/mysqld/mysqld.sock shutdown
wait "$DB_PID" || true
echo "[start] Menjalankan MariaDB dan Apache melalui Supervisor..."
exec /usr/bin/supervisord -n -c /etc/supervisor/supervisord.conf
