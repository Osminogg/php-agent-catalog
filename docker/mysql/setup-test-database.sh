#!/bin/sh

set -eu

escape_identifier() {
    printf '%s' "$1" | sed 's/`/``/g'
}

escape_sql_string() {
    printf '%s' "$1" | sed -e 's/\\/\\\\/g' -e "s/'/''/g"
}

test_database=$(escape_identifier "$MYSQL_TEST_DATABASE")
test_username=$(escape_sql_string "$MYSQL_TEST_USERNAME")
test_password=$(escape_sql_string "$MYSQL_TEST_PASSWORD")

MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql --protocol=socket --user=root <<SQL
CREATE DATABASE IF NOT EXISTS \`$test_database\` CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
CREATE USER IF NOT EXISTS '$test_username'@'%' IDENTIFIED BY '$test_password';
ALTER USER '$test_username'@'%' IDENTIFIED BY '$test_password';
GRANT ALL PRIVILEGES ON \`$test_database\`.* TO '$test_username'@'%';
FLUSH PRIVILEGES;
SQL
