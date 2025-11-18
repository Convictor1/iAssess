#!/bin/bash

# iAssess Ubuntu Server Setup Script
# This script automates the installation of required software for iAssess

set -e  # Exit on error

echo "=========================================="
echo "iAssess Ubuntu Server Setup Script"
echo "=========================================="
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check if running as root
if [ "$EUID" -ne 0 ]; then 
    echo -e "${RED}Please run as root or with sudo${NC}"
    exit 1
fi

echo -e "${GREEN}Step 1: Updating system packages...${NC}"
apt update
apt upgrade -y
apt install -y curl wget git unzip software-properties-common

echo -e "${GREEN}Step 2: Setting up firewall...${NC}"
ufw --force enable
ufw allow OpenSSH
ufw allow 80/tcp
ufw allow 443/tcp
ufw allow 8080/tcp
echo -e "${YELLOW}Firewall configured. Current status:${NC}"
ufw status

echo -e "${GREEN}Step 3: Installing PHP 8.1...${NC}"
add-apt-repository ppa:ondrej/php -y
apt update
apt install -y php8.1 php8.1-cli php8.1-fpm php8.1-common php8.1-mysql \
    php8.1-zip php8.1-gd php8.1-mbstring php8.1-curl php8.1-xml php8.1-bcmath \
    php8.1-intl php8.1-soap php8.1-json

echo -e "${GREEN}PHP version:${NC}"
php -v

echo -e "${GREEN}Step 4: Installing MySQL...${NC}"
apt install -y mysql-server
echo -e "${YELLOW}MySQL installed. Please run 'sudo mysql_secure_installation' manually.${NC}"

echo -e "${GREEN}Step 5: Installing Apache...${NC}"
apt install -y apache2
a2enmod rewrite
a2enmod headers
a2enmod ssl
systemctl start apache2
systemctl enable apache2

echo -e "${GREEN}Step 6: Installing Node.js 18.x...${NC}"
curl -fsSL https://deb.nodesource.com/setup_18.x | bash -
apt install -y nodejs
echo -e "${GREEN}Node.js version:${NC}"
node -v
echo -e "${GREEN}npm version:${NC}"
npm -v

echo -e "${GREEN}Step 7: Installing Composer...${NC}"
cd /tmp
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer
chmod +x /usr/local/bin/composer
echo -e "${GREEN}Composer version:${NC}"
composer --version

echo -e "${GREEN}Step 8: Installing PM2...${NC}"
npm install -g pm2

echo -e "${GREEN}Step 9: Installing Certbot (for SSL)...${NC}"
apt install -y certbot python3-certbot-apache

echo ""
echo -e "${GREEN}=========================================="
echo "Installation Complete!"
echo "==========================================${NC}"
echo ""
echo -e "${YELLOW}Next steps:${NC}"
echo "1. Run: sudo mysql_secure_installation"
echo "2. Create database and user (see deployment guide)"
echo "3. Upload iAssess files to /var/www/iassess"
echo "4. Configure .env file"
echo "5. Set proper permissions"
echo "6. Configure Apache virtual host"
echo "7. Start WebSocket server with PM2"
echo ""
echo -e "${YELLOW}For detailed instructions, see: UBUNTU_DEPLOYMENT_GUIDE.md${NC}"
echo ""

