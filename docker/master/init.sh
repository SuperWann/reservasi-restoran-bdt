#!/bin/bash
set -e

psql -v ON_ERROR_STOP=1 --username "$POSTGRES_USER" --dbname "$POSTGRES_DB" <<-EOSQL
    CREATE ROLE replicator WITH REPLICATION LOGIN PASSWORD 'replpass';
EOSQL

cat >> /var/lib/postgresql/data/postgresql.conf <<EOF
wal_level = replica
max_wal_senders = 10
wal_keep_size = 256MB
listen_addresses = '*'
EOF

cat >> /var/lib/postgresql/data/pg_hba.conf <<EOF
host replication replicator all md5
EOF

pg_ctl reload -D /var/lib/postgresql/data