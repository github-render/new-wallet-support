source .env
source .env.local

# zip -rq vendor.zip vendor

read -sp 'FTP Password: ' FTP_PASS

FTP_HOST="ftp.$DOMAIN"


lftp -u "$SSH_USER","$FTP_PASS" "$FTP_HOST" <<EOF

set ssl:verify-certificate no
set ftp:passive-mode true

# Connection stability
set net:timeout 60
set net:max-retries 10
set net:reconnect-interval-base 5
set net:reconnect-interval-max 60

# Ensure upload integrity
set xfer:clobber on
set xfer:verify yes
set xfer:verify-command none
set xfer:temp-file yes

# Disable aggressive parallelism for safety
set mirror:parallel-transfer-count 1
set mirror:use-pget-n 1

# Overwrite existing files safely
set mirror:overwrite yes
set mirror:skip-noaccess yes

# Optional: show progress and detailed errors
set cmd:fail-exit yes
set cmd:trace yes


# put .env

# put composer.json

# put composer.lock

# put vendor.zip

mirror -R --verbose server server

mirror -R --verbose public_html public_html

bye
EOF
