#!/usr/bin/env bash
# Isolated PostgreSQL service only. Always create a new destination.
set -euo pipefail
: "$PGHOST" "$PGPORT" "$PGUSER" "$PGDATABASE"
[[ "$PGHOST" == 127.0.0.1 && "$PGDATABASE" == moodle ]]
umask 077
mkdir restore-test
cd restore-test
pg_dump -Fc --no-owner -t 'public.mpit_*' -f site.dump
createdb mp_restore
pg_restore --exit-on-error --single-transaction --no-owner -d mp_restore site.dump

snapshot() {
  psql -X -qAt -v ON_ERROR_STOP=1 -d "$1" <<'SQL'
SELECT format('SELECT %L, count(*), md5(coalesce(string_agg(to_jsonb(t)::text, chr(10) ORDER BY to_jsonb(t)::text), '''')) FROM public.%I t', tablename, tablename)
FROM pg_tables WHERE schemaname='public' AND left(tablename,5)='mpit_' ORDER BY tablename
\gexec
SELECT format('SELECT %L, last_value, is_called FROM public.%I', sequencename, sequencename)
FROM pg_sequences WHERE schemaname='public' AND left(sequencename,5)='mpit_' ORDER BY sequencename
\gexec
SQL
}
snapshot moodle > before
snapshot mp_restore > after
grep -q '^mpit_enrol_mercadopagocpro_txn|[1-9]' before
cmp before after
echo "PASS restore: $(wc -l < before) matching tables and sequences"
