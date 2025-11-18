# Complete Ubuntu Server Deployment Guide for iAssess

This guide will help you deploy iAssess to the internet from Ubuntu Server.

---

## 📋 Prerequisites

- [x] Ubuntu Server 22.04 LTS or 24.04 LTS installed
- [ ] Root or sudo access
- [ ] Internet connection
- [ ] Domain name (optional, can use IP address initially)
- [ ] Your iAssess files ready

---

## 🚀 Step 1: Initial Server Setup

### 1.1 Update System Packages

```bash
# Update package list
sudo apt update

# Upgrade existing packages
sudo apt upgrade -y

# Install essential tools
sudo apt install -y curl wget git unzip software-properties-common
```

### 1.2 Set Up Firewall (UFW)

```bash
# Enable firewall
sudo ufw enable

# Allow SSH (important - do this first!)
sudo ufw allow OpenSSH

# Allow HTTP and HTTPS
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp

# Check firewall status
sudo ufw status
```

---

## 🐘 Step 2: Install PHP 8.1+

### 2.1 Add PHP Repository

```bash
# Add PHP repository
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
```

### 2.2 Install PHP and Extensions

```bash
# Install PHP 8.1 and required extensions
sudo apt install -y php8.1 php8.1-cli php8.1-fpm php8.1-common php8.1-mysql \
    php8.1-zip php8.1-gd php8.1-mbstring php8.1-curl php8.1-xml php8.1-bcmath \
    php8.1-intl php8.1-soap php8.1-json

# Verify PHP installation
php -v
```

---

## 🗄️ Step 3: Install MySQL/MariaDB

### 3.1 Install MySQL

```bash
# Install MySQL Server
sudo apt install -y mysql-server

# Secure MySQL installation
sudo mysql_secure_installation
```

**During MySQL secure installation, answer:**

- Set root password? **Yes** (choose a strong password)
- Remove anonymous users? **Yes**
- Disallow root login remotely? **Yes** (unless you need remote access)
- Remove test database? **Yes**
- Reload privilege tables? **Yes**

### 3.2 Create Database and User

```bash
# Login to MySQL
sudo mysql -u root -p
```

**In MySQL prompt, run:**

```sql
-- Create database
CREATE DATABASE iassess_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Create user (replace 'your_password' with a strong password)
CREATE USER 'iassess_user'@'localhost' IDENTIFIED BY 'your_password';

-- Grant privileges
GRANT ALL PRIVILEGES ON iassess_db.* TO 'iassess_user'@'localhost';

-- Flush privileges
FLUSH PRIVILEGES;

-- Exit MySQL
EXIT;
```

---

## 🌐 Step 4: Install Apache Web Server

### 4.1 Install Apache

```bash
# Install Apache
sudo apt install -y apache2

# Enable Apache modules
sudo a2enmod rewrite
sudo a2enmod headers
sudo a2enmod ssl

# Start and enable Apache
sudo systemctl start apache2
sudo systemctl enable apache2

# Check Apache status
sudo systemctl status apache2
```

### 4.2 Configure Apache for CodeIgniter 4

```bash
# Edit Apache configuration
sudo nano /etc/apache2/sites-available/000-default.conf
```

**Replace the content with:**

```apache
<VirtualHost *:80>
    ServerAdmin admin@yourdomain.com
    DocumentRoot /var/www/iassess/public

    <Directory /var/www/iassess/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/iassess_error.log
    CustomLog ${APACHE_LOG_DIR}/iassess_access.log combined
</VirtualHost>
```

**Save and exit (Ctrl+X, then Y, then Enter)**

```bash
# Enable the site
sudo a2ensite 000-default.conf

# Test Apache configuration
sudo apache2ctl configtest

# Restart Apache
sudo systemctl restart apache2
```

---

## 📦 Step 5: Install Node.js and npm

### 5.1 Install Node.js 18.x

```bash
# Install Node.js 18.x
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install -y nodejs

# Verify installation
node -v
npm -v
```

---

## 🎼 Step 6: Install Composer

```bash
# Download Composer installer
cd ~
curl -sS https://getcomposer.org/installer | php

# Move to global location
sudo mv composer.phar /usr/local/bin/composer

# Make executable
sudo chmod +x /usr/local/bin/composer

# Verify installation
composer --version
```

---

## 📤 Step 7: Upload iAssess Files

### 7.1 Create Application Directory

```bash
# Create directory
sudo mkdir -p /var/www/iassess

# Set ownership (replace 'your_username' with your Ubuntu username)
sudo chown -R $USER:$USER /var/www/iassess
```

### 7.2 Upload Files (Choose one method)

#### Method A: VirtualBox Shared Folders (Easiest for VirtualBox VM)

**Step 1: Install VirtualBox Guest Additions in Ubuntu VM**

```bash
# In Ubuntu VM, install required packages
sudo apt update
sudo apt install -y build-essential dkms linux-headers-$(uname -r)

# In VirtualBox menu: Devices → Insert Guest Additions CD Image
# Then mount and install:
sudo mount /dev/cdrom /mnt
cd /mnt
sudo ./VBoxLinuxAdditions.run
sudo reboot
```

**Step 2: Set up Shared Folder in VirtualBox**

1. **In VirtualBox Manager:**

   - Right-click your Ubuntu VM → **Settings**
   - Go to **Shared Folders** tab
   - Click **Add Shared Folder** (folder icon with +)
   - **Folder Path:** `C:\xampp\htdocs` (your Windows folder)
   - **Folder Name:** `iassess_host` (or any name)
   - Check **Auto-mount** and **Make Permanent**
   - Click **OK**

2. **In Ubuntu VM, after reboot:**

```bash
# Add your user to vboxsf group
sudo usermod -aG vboxsf $USER

# Logout and login again (or reboot) for group change to take effect
# Then shared folder will be at: /media/sf_iassess_host

# Copy files to web directory
sudo cp -r /media/sf_iassess_host/iassess /var/www/
```

#### Method B: Using SCP (from Windows)

**On your Windows machine, open PowerShell or Command Prompt:**

**First, enable SSH in Ubuntu VM:**

```bash
# In Ubuntu VM
sudo apt install -y openssh-server
sudo systemctl start ssh
sudo systemctl enable ssh

# Find VM's IP address
ip addr show
```

**Then from Windows PowerShell:**

```powershell
# Navigate to your iassess directory
cd C:\xampp\htdocs

# Upload files to VM (replace with VM's IP and username)
# You'll need to configure network in VirtualBox (NAT or Bridged)
scp -r iassess username@vm-ip-address:/var/www/
```

#### Method C: Using SFTP Client (WinSCP, FileZilla)

1. Download **WinSCP** or **FileZilla** (SFTP client)
2. Connect to your server:
   - **Host:** your-server-ip
   - **Username:** your-username
   - **Password:** your-password
   - **Port:** 22
3. Navigate to `/var/www/` on server
4. Upload the `iassess` folder

#### Method C: Using Git (if you have a repository)

```bash
cd /var/www
sudo git clone your-repository-url iassess
sudo chown -R $USER:$USER iassess
```

### 7.3 Set Proper Permissions

```bash
# Set ownership
sudo chown -R www-data:www-data /var/www/iassess

# Set directory permissions
sudo find /var/www/iassess -type d -exec chmod 755 {} \;

# Set file permissions
sudo find /var/www/iassess -type f -exec chmod 644 {} \;

# Make writable directories
sudo chmod -R 775 /var/www/iassess/writable
sudo chown -R www-data:www-data /var/www/iassess/writable
```

---

## ⚙️ Step 8: Configure iAssess

### 8.1 Install PHP Dependencies

```bash
cd /var/www/iassess
composer install --no-dev --optimize-autoloader
```

### 8.2 Configure Environment File

```bash
# Copy environment file
cp env .env

# Edit environment file
nano .env
```

**Update these important settings:**

```ini
#--------------------------------------------------------------------
# ENVIRONMENT
#--------------------------------------------------------------------
CI_ENVIRONMENT = production

#--------------------------------------------------------------------
# APP
#--------------------------------------------------------------------
app.baseURL = 'http://your-server-ip/'
# Or if you have domain:
# app.baseURL = 'https://yourdomain.com/'

#--------------------------------------------------------------------
# DATABASE
#--------------------------------------------------------------------
database.default.hostname = localhost
database.default.database = iassess_db
database.default.username = iassess_user
database.default.password = your_password
database.default.DBDriver = MySQLi
database.default.port = 3306

#--------------------------------------------------------------------
# SECURITY
#--------------------------------------------------------------------
encryption.key = 'your-32-character-encryption-key-here'
```

**Generate encryption key:**

```bash
php spark key:generate
```

**Save and exit (Ctrl+X, then Y, then Enter)**

### 8.3 Import Database (if you have SQL file)

```bash
# If you have a database dump file
mysql -u iassess_user -p iassess_db < /path/to/your/database.sql
```

**Or run migrations:**

```bash
cd /var/www/iassess
php spark migrate
```

---

## 🔧 Step 9: Configure WebSocket Server

### 9.1 Install PM2 (Process Manager)

```bash
# Install PM2 globally
sudo npm install -g pm2

# Start WebSocket server
cd /var/www/iassess
pm2 start websocket-server.js --name iassess-websocket

# Save PM2 configuration
pm2 save

# Setup PM2 to start on boot
pm2 startup
# Follow the instructions shown
```

### 9.2 Configure WebSocket Port

```bash
# Allow WebSocket port (default 8080)
sudo ufw allow 8080/tcp
```

---

## 🔒 Step 10: Setup SSL Certificate (Let's Encrypt)

### 10.1 Install Certbot

```bash
# Install Certbot
sudo apt install -y certbot python3-certbot-apache
```

### 10.2 Get SSL Certificate

**If you have a domain:**

```bash
# Get SSL certificate (replace with your domain)
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com

# Follow the prompts:
# - Enter email address
# - Agree to terms
# - Choose to redirect HTTP to HTTPS (recommended: 2)
```

**If you don't have a domain yet:**

- You can skip this step and use HTTP initially
- Add SSL later when you get a domain

### 10.3 Auto-renewal

```bash
# Test auto-renewal
sudo certbot renew --dry-run
```

---

## 🌍 Step 11: Configure Domain (Optional)

### 11.1 Update DNS Records

**In your domain registrar (Namecheap, GoDaddy, etc.):**

1. Go to DNS Management
2. Add/Edit A Record:

   - **Type:** A
   - **Host:** @ (or leave blank)
   - **Value:** Your server IP address
   - **TTL:** Automatic (or 3600)

3. Add/Edit A Record for www:
   - **Type:** A
   - **Host:** www
   - **Value:** Your server IP address
   - **TTL:** Automatic (or 3600)

### 11.2 Update Apache Virtual Host

```bash
# Edit Apache configuration
sudo nano /etc/apache2/sites-available/000-default.conf
```

**Update ServerName:**

```apache
ServerName yourdomain.com
ServerAlias www.yourdomain.com
```

**Restart Apache:**

```bash
sudo systemctl restart apache2
```

### 11.3 Update .env File

```bash
nano /var/www/iassess/.env
```

**Update baseURL:**

```ini
app.baseURL = 'https://yourdomain.com/'
```

---

## ✅ Step 12: Final Configuration

### 12.1 Test Application

1. **Open browser and visit:**

   - `http://your-server-ip` or
   - `https://yourdomain.com`

2. **Check if application loads**

3. **Test WebSocket:**
   - Check if WebSocket server is running: `pm2 status`
   - Check logs: `pm2 logs iassess-websocket`

### 12.2 Set Up Log Rotation

```bash
# Configure log rotation for application logs
sudo nano /etc/logrotate.d/iassess
```

**Add:**

```
/var/www/iassess/writable/logs/*.log {
    daily
    missingok
    rotate 14
    compress
    delaycompress
    notifempty
    create 0640 www-data www-data
    sharedscripts
}
```

### 12.3 Configure Automatic Backups (Optional but Recommended)

```bash
# Create backup script
sudo nano /usr/local/bin/backup-iassess.sh
```

**Add:**

```bash
#!/bin/bash
BACKUP_DIR="/var/backups/iassess"
DATE=$(date +%Y%m%d_%H%M%S)

# Create backup directory
mkdir -p $BACKUP_DIR

# Backup database
mysqldump -u iassess_user -p'your_password' iassess_db > $BACKUP_DIR/db_$DATE.sql

# Backup files
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/iassess

# Keep only last 7 days
find $BACKUP_DIR -type f -mtime +7 -delete
```

**Make executable:**

```bash
sudo chmod +x /usr/local/bin/backup-iassess.sh
```

**Add to crontab (daily at 2 AM):**

```bash
sudo crontab -e
```

**Add line:**

```
0 2 * * * /usr/local/bin/backup-iassess.sh
```

---

## 🔍 Troubleshooting

### Application Not Loading

```bash
# Check Apache error logs
sudo tail -f /var/log/apache2/error.log

# Check application logs
tail -f /var/www/iassess/writable/logs/log-*.log

# Check Apache status
sudo systemctl status apache2

# Check PHP-FPM status
sudo systemctl status php8.1-fpm
```

### Permission Issues

```bash
# Fix permissions
sudo chown -R www-data:www-data /var/www/iassess
sudo chmod -R 755 /var/www/iassess
sudo chmod -R 775 /var/www/iassess/writable
```

### Database Connection Issues

```bash
# Test database connection
mysql -u iassess_user -p iassess_db

# Check MySQL status
sudo systemctl status mysql
```

### WebSocket Not Working

```bash
# Check PM2 status
pm2 status

# Check WebSocket logs
pm2 logs iassess-websocket

# Restart WebSocket
pm2 restart iassess-websocket
```

---

## 📊 Useful Commands

### Service Management

```bash
# Apache
sudo systemctl start apache2
sudo systemctl stop apache2
sudo systemctl restart apache2
sudo systemctl status apache2

# MySQL
sudo systemctl start mysql
sudo systemctl stop mysql
sudo systemctl restart mysql
sudo systemctl status mysql

# PHP-FPM
sudo systemctl start php8.1-fpm
sudo systemctl restart php8.1-fpm

# PM2 (WebSocket)
pm2 start websocket-server.js
pm2 stop iassess-websocket
pm2 restart iassess-websocket
pm2 logs iassess-websocket
pm2 status
```

### View Logs

```bash
# Apache access log
sudo tail -f /var/log/apache2/access.log

# Apache error log
sudo tail -f /var/log/apache2/error.log

# Application log
tail -f /var/www/iassess/writable/logs/log-*.log

# PHP-FPM log
sudo tail -f /var/log/php8.1-fpm.log
```

---

## 🎉 Success Checklist

- [ ] Server is accessible via IP or domain
- [ ] Application loads correctly
- [ ] Database connection works
- [ ] WebSocket server is running
- [ ] SSL certificate is installed (if using domain)
- [ ] Firewall is configured
- [ ] Backups are set up
- [ ] Logs are being written

---

## 🔐 Security Recommendations

1. **Change default SSH port** (optional but recommended)
2. **Disable root login via SSH**
3. **Use SSH keys instead of passwords**
4. **Keep system updated:** `sudo apt update && sudo apt upgrade`
5. **Regular backups** (automated)
6. **Monitor logs** regularly
7. **Use strong passwords** for database and admin accounts
8. **Enable fail2ban** for additional security:

```bash
sudo apt install fail2ban
sudo systemctl enable fail2ban
sudo systemctl start fail2ban
```

---

## 📞 Need Help?

If you encounter issues:

1. Check the logs (see Troubleshooting section)
2. Verify all services are running
3. Check firewall rules
4. Verify file permissions
5. Check database connection

---

**Congratulations! Your iAssess application should now be live on the internet! 🚀**
