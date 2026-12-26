sudo certbot certonly --manual -d projectvertual.net -d www.projectvertual.net 

# Certificate
sudo cat /etc/letsencrypt/live/projectvertual.net/cert.pem

# Private Key
sudo cat /etc/letsencrypt/live/projectvertual.net/privkey.pem

# Ca Authority Bundle
sudo cat /etc/letsencrypt/live/projectvertual.net/chain.pem

# echo | openssl s_client -connect projectvertual.net:443 -servername projectvertual.net 2>/dev/null | openssl x509 -noout -enddate
