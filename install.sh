#!/bin/bash

GREEN="\033[1;32m"
RED="\033[1;31m"
NC="\033[0m"

echo -e "${GREEN}======================================${NC}"
echo -e "${GREEN}     TRENZYCH VPN PANEL INSTALLER     ${NC}"
echo -e "${GREEN}======================================${NC}"

apt update
apt install -y apache2 php php-sqlite3 sqlite3 git unzip curl

mkdir -p database
chmod 777 database

echo
echo -e "${GREEN}Installation Completed.${NC}"
echo -e "Open: https://trenzych.us.ci"