source .env

# Provisioning is a backend concern, so DB_ENV gates it. NODE_ENV is honoured
# as a fallback for an un-migrated .env, matching db_env() in server/env.php.
DB_ENV="${DB_ENV:-$NODE_ENV}"

if [ "$DB_ENV" != "production" ]; then
  echo "DB_ENV is not 'production' — nothing was run."
  exit 1
fi

HOST=bacloud

SSH_USER=jrvqbrrp

NAME="OnChainAssistDesk"

DOMAIN=onchainassistdesk.com

TOKEN=J1B0RAKJKUGCFB2GY7K57PJOB7IRYX77




# MAIL_HOST=$DOMAIN

# MAIL_HOST=smtp.resend.com

# bacloud
# MAIL_HOST=mail.$DOMAIN

# namsesilo 
MAIL_HOST=smtp.titan.email

# hostinger
# MAIL_HOST=smtp.hostinger.com



# MAIL_USER=resend

MAIL_USER="noreply@${DOMAIN}"



MAIL_FROM="noreply@${DOMAIN}"

# MAIL_FROM="noreply@mail.${DOMAIN}"



INFO_PASS="mail!$(openssl rand -base64 12 | tr -dc 'a-zA-Z0-9')"

NOREPLY_PASS="@$(openssl rand -base64 24 | tr -dc 'a-zA-Z0-9' | head -c 32)"

if [[ "$NODE_NAME" != "$NAME" ]]; then



    sed -i '' "s/^NODE_HOST=.*/NODE_HOST=${HOST}/" .env

    sed -i '' "s/^NODE_NAME=.*/NODE_NAME='${NAME}'/" .env

    sed -i '' "s/^NODE_DOMAIN=.*/NODE_DOMAIN=https:\/\/${DOMAIN}/" .env

    sed -i '' "s/^DB_NAME=.*/DB_NAME=${SSH_USER}_db/" .env

    sed -i '' "s/^DB_USER=.*/DB_USER=${SSH_USER}_db/" .env

    sed -i '' "s/^SSH_USER=.*/SSH_USER=${SSH_USER}/" .env.local

    sed -i '' "s/^INFO_PASS=.*/INFO_PASS=$INFO_PASS/" .env.local

    sed -i '' "s/^CPANEL_TOKEN=.*/CPANEL_TOKEN=${TOKEN}/" .env.local

    sed -i '' "s/^MAIL_USER=.*/MAIL_USER=${MAIL_USER}/" .env.local

    sed -i '' "s/^MAIL_FROM=.*/MAIL_FROM=${MAIL_FROM}/" .env.local

    sed -i '' "s/^MAIL_PASS=.*/MAIL_PASS=$NOREPLY_PASS/" .env.local

    sed -i '' "s/^MAIL_HOST=.*/MAIL_HOST=${MAIL_HOST}/" .env.local

    RANDOM_PASSWORD="chat$(openssl rand -base64 12 | tr -dc 'a-zA-Z0-9')"
    sed -i '' "s/^CHAT_PASS=.*/CHAT_PASS=$RANDOM_PASSWORD/" .env.local

    RANDOM_PASSWORD="admin$(openssl rand -base64 12 | tr -dc 'a-zA-Z0-9')"
    sed -i '' "s/^ADMIN_PASS=.*/ADMIN_PASS=$RANDOM_PASSWORD/" .env.local

    RANDOM_PASSWORD=@1!$(openssl rand -base64 12 | tr -dc 'a-zA-Z0-9!@$%^&*()_-')
    sed -i '' "s/^DB_PASS=.*/DB_PASS=$RANDOM_PASSWORD/" .env

fi

    composer install

    phinx rollback -t 0

    phinx migrate

    phinx seed:run

    echo "export table"

    /Applications/MAMP/Library/bin/mysql80/bin/mysqldump --skip-add-locks -h 127.0.0.1 -P 8889 -u root -proot support > "zdatabase-$(date +%Y-%m-%d).sql"