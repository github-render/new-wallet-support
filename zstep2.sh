source .env
source .env.local

INFO_USER=info@${NODE_DOMAIN#https://}

# CREATE DB 1
echo " "
echo "creating $DB_NAME"
URL="$NODE_DOMAIN:2083/execute/Mysql/create_database?name=$DB_NAME"
curl -H "Authorization: cpanel $SSH_USER:$CPANEL_TOKEN" $URL

URL="$NODE_DOMAIN:2083/execute/Mysql/create_user?name=$DB_NAME&password=$DB_PASS"
curl -H "Authorization: cpanel $SSH_USER:$CPANEL_TOKEN" $URL

URL="$NODE_DOMAIN:2083/execute/Mysql/set_privileges_on_database?user=$DB_NAME&database=$DB_NAME&privileges=CREATE,DELETE,INSERT,SELECT,UPDATE,ALTER"
curl -H "Authorization: cpanel $SSH_USER:$CPANEL_TOKEN" $URL

# CREATE NOREPLY MAIL
echo " "
echo "creating $MAIL_FROM"
URL="$NODE_DOMAIN:2083/execute/Email/add_pop?email=$MAIL_FROM&password=$MAIL_PASS"
curl -H "Authorization: cpanel $SSH_USER:$CPANEL_TOKEN" $URL

# CREATE INFO MAIL
echo " "
echo "creating $INFO_USER"
URL="$NODE_DOMAIN:2083/execute/Email/add_pop?email=$INFO_USER&password=$INFO_PASS"
curl -H "Authorization: cpanel $SSH_USER:$CPANEL_TOKEN" $URL