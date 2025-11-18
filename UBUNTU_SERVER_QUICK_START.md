# Ubuntu Server Quick Start Guide for iAssess

## 🎯 Your Deployment Path

You're deploying iAssess on **Ubuntu Server** - the best choice for production!

---

## Step 1: Get Your Ubuntu Server

### Option A: Namecheap VPS (Recommended if using Namecheap)
- Go to: https://www.namecheap.com/hosting/vps/
- Choose: **Pulsar** plan ($6.88/month) or higher
- Select: **Ubuntu 22.04 LTS**
- Complete purchase
- **You'll receive:** Server IP, root password, SSH access details

### Option B: DigitalOcean (Popular Choice)
- Go to: https://www.digitalocean.com/
- Create Droplet
- Choose: **Ubuntu 22.04 LTS**
- Plan: **Basic** - $6/month (1GB RAM) or $12/month (2GB RAM recommended)
- **You'll receive:** Server IP, root password

### Option C: Other Providers
- Vultr, Linode, Hetzner - all work the same way
- Just choose Ubuntu 22.04 LTS

---

## Step 2: Connect to Your Server

### On Windows:

**Option A: Using PowerShell (Built-in)**
```powershell
ssh root@your-server-ip
# Enter password when prompted
```

**Option B: Using PuTTY (Download if needed)**
1. Download PuTTY from: https://www.putty.org/
2. Enter server IP
3. Port: 22
4. Click "Open"
5. Login with: `root` and your password

---

## Step 3: Initial Server Setup

Once connected, run these commands:

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Create a non-root user (optional but recommended)
sudo adduser iassess
sudo usermod -aG sudo iassess
```

---

## Step 4: Install Required Software

### Install PHP 8.1+

```bash
# Add PHP repository
sudo apt install -y software-properties-common
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update

# Install PHP and extensions
sudo apt install -y php8.1 php8.1-cli php8.1-fpm php8.1-mysql php8.1-mbstring \
    php8.1-xml php8.1-curl php8.1-zip php8.1-gd php8.1-intl php8.1-bcmath

# Verify
php -v
```

### Install MySQL

```bash
# Install MySQL
sudo apt install -y mysql-server

# Secure MySQL (follow prompts)
sudo mysql_secure_installation

# Create database
sudo mysql -u root -p
```

In MySQL prompt:
```sql
CREATE DATABASE iassess_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'iassess_user'@'localhost' IDENTIFIED BY 'your_strong_password';
GRANT ALL PRIVILEGES ON iassess_db.* TO 'iassess_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### Install Node.js

```bash
# Install Node.js 18.x
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install -y nodejs

# Verify
node -v
npm -v
```

### Install Composer

```bash
# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
sudo chmod +x /usr/local/bin/composer

# Verify
composer --version
```

### Install Web Server (Choose One)

**Option A: Apache (Easier)**
```bash
sudo apt install -y apache2
sudo a2enmod rewrite
sudo a2enmod headers
sudo systemctl restart apache2
```

**Option B: Nginx (Better Performance)**
```bash
sudo apt install -y nginx
sudo systemctl start nginx
sudo systemctl enable nginx
```

---

## Step 5: Upload Your Application

### Option A: Using SCP (From Windows)

Open PowerShell on your Windows machine:

```powershell
# Upload entire iassess folder
scp -r C:\xampp\htdocs\iassess root@your-server-ip:/var/www/
```

### Option B: Using Git (Recommended)

On your server:
```bash
cd /var/www
sudo git clone your-repository-url iassess
# OR if you don't have Git repo, use SCP method above
```

### Option C: Using WinSCP (GUI Tool)

1. Download WinSCP: https://winscp.net/
2. Connect to your server
3. Drag and drop `iassess` folder to `/var/www/`

---

## Step 6: Install Dependencies

```bash
cd /var/www/iassess

# Install PHP dependencies
composer install --no-dev --optimize-autoloader

# Install Node.js dependencies
npm install --production
```

---

## Step 7: Configure Environment

```bash
# Copy environment file
cp env .env

# Edit .env file
nano .env
```

Update these values:
```env
CI_ENVIRONMENT = production
app.baseURL = 'https://yourdomain.com/'  # Or http://your-server-ip/ if no domain

database.default.hostname = localhost
database.default.database = iassess_db
database.default.username = iassess_user
database.default.password = your_strong_password
database.default.DBDriver = MySQLi

WS_PORT = 8082
DB_HOST = localhost
DB_USERNAME = iassess_user
DB_PASSWORD = your_strong_password
DB_DATABASE = iassess_db
```

Save: `Ctrl+X`, then `Y`, then `Enter`

---

## Step 8: Set Permissions

```bash
# Set ownership and permissions
sudo chown -R www-data:www-data /var/www/iassess
sudo chmod -R 755 /var/www/iassess
sudo chmod -R 775 /var/www/iassess/writable
```

---

## Step 9: Import Database

```bash
# Import database
mysql -u iassess_user -p iassess_db < iassess_db.sql
# Enter password when prompted
```

---

## Step 10: Configure Web Server

### For Apache:

```bash
# Create virtual host
sudo nano /etc/apache2/sites-available/iassess.conf
```

Paste this (replace `yourdomain.com` with your domain or server IP):
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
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

Save and enable:
```bash
sudo a2ensite iassess.conf
sudo a2dissite 000-default.conf
sudo systemctl reload apache2
```

### For Nginx:

```bash
# Create site configuration
sudo nano /etc/nginx/sites-available/iassess
```

Paste this:
```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/iassess/public;
    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\. {
        deny all;
    }
}
```

Save and enable:
```bash
sudo ln -s /etc/nginx/sites-available/iassess /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

---

## Step 11: Setup WebSocket Server

```bash
# Create systemd service
sudo nano /etc/systemd/system/iassess-websocket.service
```

Paste this:
```ini
[Unit]
Description=iAssess WebSocket Server
After=network.target mysql.service

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/iassess
Environment=NODE_ENV=production
ExecStart=/usr/bin/node /var/www/iassess/websocket-server.js
Restart=always
RestartSec=10

[Install]
WantedBy=multi-user.target
```

Save and start:
```bash
sudo systemctl daemon-reload
sudo systemctl enable iassess-websocket
sudo systemctl start iassess-websocket
sudo systemctl status iassess-websocket
```

---

## Step 12: Configure Firewall

```bash
# Allow HTTP, HTTPS, and WebSocket
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw allow 8082/tcp
sudo ufw enable
```

---

## Step 13: Setup SSL Certificate (Optional but Recommended)

```bash
# Install Certbot
sudo apt install -y certbot python3-certbot-nginx  # For Nginx
# OR
sudo apt install -y certbot python3-certbot-apache  # For Apache

# Get certificate (replace with your domain)
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
# OR
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com
```

---

## Step 14: Test Your Application

1. **Test Website:**
   - Visit: `http://your-server-ip` or `https://yourdomain.com`
   - Should see your iAssess application

2. **Test WebSocket:**
   - Check service status: `sudo systemctl status iassess-websocket`
   - Should show "active (running)"

3. **Check Logs:**
   ```bash
   # Application logs
   tail -f /var/www/iassess/writable/logs/log-*.log
   
   # WebSocket logs
   sudo journalctl -u iassess-websocket -f
   ```

---

## ✅ Deployment Checklist

- [ ] Server purchased and Ubuntu 22.04 LTS installed
- [ ] SSH access working
- [ ] PHP 8.1+ installed and verified
- [ ] MySQL installed, database and user created
- [ ] Node.js installed and verified
- [ ] Composer installed and verified
- [ ] Web server (Apache/Nginx) installed and running
- [ ] Application files uploaded to `/var/www/iassess`
- [ ] Dependencies installed (composer install, npm install)
- [ ] `.env` file configured
- [ ] File permissions set correctly
- [ ] Database imported
- [ ] Web server configured (virtual host)
- [ ] WebSocket service running
- [ ] Firewall configured
- [ ] SSL certificate installed (if using domain)
- [ ] Website accessible
- [ ] WebSocket connection working

---

## 🆘 Troubleshooting

### Can't connect via SSH?
- Check if port 22 is open
- Verify IP address is correct
- Check firewall settings on server

### Website not loading?
- Check web server status: `sudo systemctl status apache2` or `sudo systemctl status nginx`
- Check logs: `sudo tail -f /var/log/apache2/error.log` or `sudo tail -f /var/log/nginx/error.log`
- Verify file permissions

### Database connection error?
- Check MySQL is running: `sudo systemctl status mysql`
- Verify credentials in `.env` file
- Test connection: `mysql -u iassess_user -p iassess_db`

### WebSocket not working?
- Check service: `sudo systemctl status iassess-websocket`
- Check port 8082 is open: `sudo ufw status`
- Check logs: `sudo journalctl -u iassess-websocket -n 50`

---

## 📚 Need More Details?

See the full **DEPLOYMENT_GUIDE.md** for:
- Detailed explanations
- Alternative configurations
- Advanced settings
- Security recommendations

---

## 🎉 You're Done!

Your iAssess application should now be live on Ubuntu Server!

**Next Steps:**
1. Point your domain to server IP (if you have a domain)
2. Test all features
3. Setup automated backups
4. Monitor logs regularly

Good luck! 🚀


