source .env

# What this rebuilds is backend seed data, so DB_ENV gates it. NODE_ENV is
# honoured as a fallback for an un-migrated .env, matching db_env() in
# server/env.php. REACT_ENV is deliberately not consulted — the bundle's build
# mode has no bearing on whether the database should be rebuilt.
DB_ENV="${DB_ENV:-$NODE_ENV}"

if [ "$DB_ENV" != "production" ]; then
  echo "zdb.sh: DB_ENV is '${DB_ENV:-unset}', not 'production' — nothing was run."
  exit 1
fi

composer install

phinx rollback -t 0

phinx migrate

phinx seed:run

/Applications/MAMP/Library/bin/mysql80/bin/mysqldump --skip-add-locks -h 127.0.0.1 -P 8889 -u root -proot broker > "zdatabase-$(date +%Y-%m-%d).sql"