clear

source .env
source .env.local

INFO_USER=info@${NODE_DOMAIN#https://}



echo "

** SmartsUpp Chat Login **

Step 1 - Download SmartsUpp App

Step 2 - Login With The Following Details

email = $INFO_USER 

password = $CHAT_PASS




** Website Link **

$NODE_DOMAIN


** Website Control Panel **

$NODE_DOMAIN/cp

email $INFO_USER

password $ADMIN_PASS


Always confirm your payment info / wallets from user dashboard before expected deposits

"

if [[ "$MAIL_HOST" == "smtp.hostinger.com" ]]; then
echo "
    
** Mail Login **

https://mail.hostinger.com

Email = $INFO_USER

Password = $INFO_PASS

    
"

elif [[ "$MAIL_HOST" == "wh-mercury.node.regery.net" ]]; then
echo "
    
** Mail Login **

https://wh-mercury.node.regery.net/roundcube/

Email = $INFO_USER

Password = $INFO_PASS

    
"

elif [[ "$MAIL_HOST" == "smtp.titan.email" ]]; then
echo "
    
** Titan Mail Login **

Step 1 - Download Titan App

Step 2 - Login With The Following Details

Email = $INFO_USER

Password = $INFO_PASS
    
"

elif [[ "$MAIL_HOST" == "smtp.resend.com" ]]; then
echo "
    
** Titan Mail Login **

Step 1 - Download Titan App

Step 2 - Login With The Following Details

Email = $INFO_USER

Password = $INFO_PASS
    
"

else 

echo "

** Email Login (Web) **

$NODE_DOMAIN:2096

Email = $INFO_USER

Password = $INFO_PASS




** Email Login (App) **

Open Gmail App > Add Account > Other (IMAP)

Incoming server settings

Username => $INFO_USER

Password => $INFO_PASS

IMAP Server => $MAIL_HOST


Outgoing server settings

Username => $INFO_USER

Password => $INFO_PASS

IMAP Server => $MAIL_HOST




GMAIL IPHONE $NODE_DOMAIN/pages/how-to-login-your-website-email-on-gmail-iphone

GMAIL ANDROID $NODE_DOMAIN/pages/how-to-login-your-website-email-on-gmail-android

MAIL APP $NODE_DOMAIN/pages/how-to-login-your-website-email-on-iphone-mail-app

"

fi


echo "

**How to Add Wallet**
Control Panel > Payments > Wallets > Plus Button

**How to Add Deposit**
Control Panel > Users > Name > Deposit > Plus Button

**How to Add Profit Trading**
Control Panel > Users > Name > Open Trades > Plus Button > Select 1 Asset > Set Positive Number As Profit > Click Place Trade

**How to Add Loss Trading**
Control Panel > Users > Name > Open Trades > Plus Button > Select 1 Asset > Set Negative Number As Profit > Click Place Trade



$NODE_DOMAIN/cp/signup

_smartsupp.offsetY = 70;

"