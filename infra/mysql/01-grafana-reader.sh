#!/bin/sh
set -eu

# Permite somente identificadores simples e senha hexadecimal/alphanumérica,
# evitando injeção ao interpolar valores privados do ambiente no SQL.
case "${MYSQL_DATABASE:-}" in
    ''|*[!A-Za-z0-9_]*) echo "MYSQL_DATABASE inválido para o usuário de observabilidade." >&2; exit 1 ;;
esac
case "${GRAFANA_DB_PASSWORD:-}" in
    ''|*[!A-Za-z0-9_-]*) echo "GRAFANA_DB_PASSWORD ausente ou inválida." >&2; exit 1 ;;
esac

mysql --protocol=socket -uroot -p"${MYSQL_ROOT_PASSWORD}" <<SQL
CREATE USER IF NOT EXISTS 'grafana_ro'@'%' IDENTIFIED BY '${GRAFANA_DB_PASSWORD}';
GRANT SELECT ON \`${MYSQL_DATABASE}\`.* TO 'grafana_ro'@'%';
SQL
