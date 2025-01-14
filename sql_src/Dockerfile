FROM mysql:8.0-debian
COPY sql_src/init.sql /docker-entrypoint-initdb.d

COPY sql_src/mysql.cnf /etc/mysql/conf.d/mysql.cnf