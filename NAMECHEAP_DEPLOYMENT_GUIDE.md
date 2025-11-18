# iAssess Deployment Guide - Namecheap VPS

Complete step-by-step guide for deploying iAssess on Namecheap VPS hosting.

---

## 📋 Prerequisites Checklist

Before starting, make sure you have:
- [ ] Namecheap account (or create one at https://www.namecheap.com/)
- [ ] Credit card or PayPal for payment
- [ ] Your iAssess files ready (`C:\xampp\htdocs\iassess\`)
- [ ] SSH client (PowerShell on Windows works, or use PuTTY)
- [ ] Basic command line knowledge (we'll guide you through everything)

---

## 🎯 Step 1: Purchase Namecheap VPS

### 1.1 Go to Namecheap VPS Page

1. Visit: **https://www.namecheap.com/hosting/vps/**
2. Click **"View Plans"** or **"Get Started"**

### 1.2 Choose Your VPS Plan

**Recommended Plan for iAssess:**
- **Pulsar Plan** ($6.88/month) - Minimum recommended
  - 2 CPU cores
  - 2GB RAM
  - 40GB SSD storage
  - ✅ Perfect for small to medium traffic

**If you expect higher traffic:**
- **Quasar Plan** ($12.88/month)
  - 4 CPU cores
  - 4GB RAM
  - 80GB SSD storage

### 1.3 Configure Your VPS

1. **Select Operating System:**
   - Choose **Ubuntu 22.04 LTS** (or Ubuntu 24.04 LTS)
   - ⚠️ **Important:** Do NOT choose Windows Server (more expensive and not needed)

2. **Select Data Center Location:**
   - Choose closest to your users
   - US East/West, UK, or Europe options available

3. **Complete Purchase:**
   - Add to cart
   - Complete checkout
   - You'll receive an email with server details

### 1.4 What You'll Receive

After purchase (usually within 5-15 minutes), you'll get an email with:
- ✅ **Server IP Address** (e.g., `192.0.2.1`)
- ✅ **Root Password** (save this securely!)
- ✅ **SSH Port** (usually 22)
- ✅ **VPS Control Panel URL**

**Save these details - you'll need them!**

---

## 🌐 Step 2: Purchase Domain Name (Optional but Recommended)

### 2.1 Buy Domain from Namecheap

1. Go to: **https://www.namecheap.com/domains/**
2. Search for your desired domain (e.g., `iassess.com`)
3. Add to cart and complete purchase
4. **Enable Privacy Protection** (usually free)
5. **Enable Auto-Renewal** (so you don't lose your domain)

**Domain Pricing:** $8-15/year for `.com` domains

### 2.2 Domain Tips

- Choose a short, memorable name
- `.com` is most trusted
- Avoid hyphens and numbers
- Check availability before purchasing VPS

**Note:** You can buy domain later and point it to your server. You can also use your server IP address directly for testing.

---

## 🔌 Step 3: Connect to Your Namecheap VPS

### 3.1 Using PowerShell (Windows - Recommended)

1. Open **PowerShell** (search "PowerShell" in Windows Start menu)
2. Run this command (replace with your server IP):

```powershell
ssh root@YOUR_SERVER_IP
```

3. When prompted:
   - Type `yes` to accept the fingerprint
   - Enter your root password (from email)
   - Password won't show as you type (this is normal)

**Example:**
```powershell
ssh root@192.0.2.1
```

### 3.2 Using PuTTY (Alternative)

1. Download PuTTY: https://www.putty.org/
2. Install and open PuTTY
3. Enter:
   - **Host Name:** `YOUR_SERVER_IP`
   - **Port:** `22`
   - **Connection Type:** SSH
4. Click **Open**
5. Login as: `root`
6. Enter password when prompted

### 3.3 Verify Connection

Once connected, you should see something like:
```
root@vps123456:~#
```

You're now connected to your server! 🎉

---

## 🛠️ Step 4: Initial Server Setup

### 4.1 Update System

```bash
# Update package list and upgrade system
sudo apt update && sudo apt upgrade -y
```

This may take a few minutes. Wait for it to complete.

### 4.2 Create Non-Root User (Optional but Recommended)

```bash
# Create new user
sudo adduser iassess

# Add user to sudo group
sudo usermod -aG sudo iassess

# Switch to new user (optional)
su - iassess
```

**Note:** You can continue as `root` if you prefer, but using a non-root user is more secure.

---

## 📦 Step 5: Install Required Software

### 5.1 Install PHP 8.1+

```bash
# Add PHP repository
sudo apt install -y software-properties-common
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update

# Install PHP and required extensions
sudo apt install -y php8.1 php8.1-cli php8.1-fpm php8.1-mysql php8.1-mbstring \
    php8.1-xml php8.1-curl php8.1-zip php8.1-gd php8.1-intl php8.1-bcmath

# Verify installation
php -v
```

You should see: `PHP 8.1.x` or higher

### 5.2 Install MySQL

```bash
# Install MySQL
sudo apt install -y mysql-server

# Secure MySQL installation
sudo mysql_secure_installation
```

**During MySQL secure installation:**
- Press Enter for password validation (or set a level)
- Type `Y` to set root password (or `N` if you want to skip)
- Type `Y` to remove anonymous users
- Type `Y` to disallow root login remotely
- Type `Y` to remove test database
- Type `Y` to reload privilege tables

### 5.3 Create Database and User

```bash
# Login to MySQL
sudo mysql -u root -p
```

Enter your MySQL root password, then run these SQL commands:

```sql
CREATE DATABASE iassess_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'iassess_user'@'localhost' IDENTIFIED BY 'YOUR_STRONG_PASSWORD_HERE';
GRANT ALL PRIVILEGES ON iassess_db.* TO 'iassess_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

**⚠️ Important:** Replace `YOUR_STRONG_PASSWORD_HERE` with a strong password. Save this password - you'll need it later!

### 5.4 Install Node.js 18+

```bash
# Install Node.js using NodeSource repository
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install -y nodejs

# Verify installation
node -v
npm -v
```

You should see: `v18.x.x` or higher for Node.js

### 5.5 Install Composer

```bash
# Download and install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
sudo chmod +x /usr/local/bin/composer

# Verify installation
composer --version
```

### 5.6 Install Web Server

**Choose ONE option:**

#### Option A: Apache (Easier, similar to XAMPP)

```bash
sudo apt install -y apache2
sudo a2enmod rewrite
sudo a2enmod headers
sudo systemctl restart apache2
sudo systemctl enable apache2
```

#### Option B: Nginx (Better performance, recommended)

```bash
sudo apt install -y nginx
sudo systemctl start nginx
sudo systemctl enable nginx
```

**We'll use Nginx in this guide, but Apache works too!**

---

## 📤 Step 6: Upload Your Application Files

### 6.1 Option A: Using SCP (From Windows PowerShell)

**Keep your PowerShell window open** (or open a new one on your Windows machine):

```powershell
# Navigate to your iassess folder
cd C:\xampp\htdocs

# Upload files to server (replace with your server IP)
scp -r iassess root@YOUR_SERVER_IP:/var/www/
```

This will take a few minutes depending on your internet speed.

### 6.2 Option B: Using Git (Recommended if you have a repository)

```bash
# On server
cd /var/www
sudo git clone YOUR_REPOSITORY_URL iassess
```

### 6.3 Option C: Using WinSCP (GUI Method)

1. Download WinSCP: https://winscp.net/
2. Install and open WinSCP
3. Connect to your server:
   - **Host name:** `YOUR_SERVER_IP`
   - **User name:** `root`
   - **Password:** Your root password
4. Navigate to `/var/www/` on server
5. Upload your `iassess` folder

### 6.4 Verify Files Uploaded

```bash
# Check if files are there
ls -la /var/www/iassess
```

You should see your application files.

---

## ⚙️ Step 7: Configure Your Application

### 7.1 Install Dependencies

```bash
cd /var/www/iassess

# Install PHP dependencies
composer install --no-dev --optimize-autoloader

# Install Node.js dependencies
npm install --production
```

### 7.2 Configure Environment File

```bash
# Copy environment file
cp env .env

# Edit environment file
nano .env
```

**Update these values in `.env`:**

```env
CI_ENVIRONMENT = production
app.baseURL = 'https://yourdomain.com/'
# OR if you don't have domain yet, use:
# app.baseURL = 'http://YOUR_SERVER_IP/'

database.default.hostname = localhost
database.default.database = iassess_db
database.default.username = iassess_user
database.default.password = YOUR_STRONG_PASSWORD_HERE
database.default.DBDriver = MySQLi

# WebSocket configuration
WS_PORT = 8082
DB_HOST = localhost
DB_USERNAME = iassess_user
DB_PASSWORD = YOUR_STRONG_PASSWORD_HERE
DB_DATABASE = iassess_db
```

**To save in nano:**
- Press `Ctrl + X`
- Press `Y` to confirm
- Press `Enter` to save

### 7.3 Set File Permissions

```bash
# Set proper ownership
sudo chown -R www-data:www-data /var/www/iassess

# Set proper permissions
sudo chmod -R 755 /var/www/iassess
sudo chmod -R 775 /var/www/iassess/writable
```

### 7.4 Import Database

```bash
# Import database (make sure iassess_db.sql is in /var/www/iassess/)
cd /var/www/iassess
mysql -u iassess_user -p iassess_db < iassess_db.sql
```

Enter your database password when prompted.

---

## 🌐 Step 8: Configure Web Server

### 8.1 For Nginx (Recommended)

#### Create Nginx Configuration

```bash
sudo nano /etc/nginx/sites-available/iassess
```

**Paste this configuration:**

```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    # OR if no domain yet, use: server_name YOUR_SERVER_IP;
    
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

**Save and exit:** `Ctrl + X`, then `Y`, then `Enter`

#### Enable Site

```bash
# Create symbolic link
sudo ln -s /etc/nginx/sites-available/iassess /etc/nginx/sites-enabled/

# Remove default site
sudo rm /etc/nginx/sites-enabled/default

# Test configuration
sudo nginx -t

# Reload Nginx
sudo systemctl reload nginx
```

### 8.2 For Apache (Alternative)

#### Create Apache Configuration

```bash
sudo nano /etc/apache2/sites-available/iassess.conf
```

**Paste this configuration:**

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

**Save and exit:** `Ctrl + X`, then `Y`, then `Enter`

#### Enable Site

```bash
# Enable site
sudo a2ensite iassess.conf

# Disable default site
sudo a2dissite 000-default.conf

# Reload Apache
sudo systemctl reload apache2
```

---

## 🔌 Step 9: Setup WebSocket Server

### 9.1 Create Systemd Service

```bash
sudo nano /etc/systemd/system/iassess-websocket.service
```

**Paste this configuration:**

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

**Save and exit:** `Ctrl + X`, then `Y`, then `Enter`

### 9.2 Start WebSocket Service

```bash
# Reload systemd
sudo systemctl daemon-reload

# Enable service (start on boot)
sudo systemctl enable iassess-websocket

# Start service
sudo systemctl start iassess-websocket

# Check status
sudo systemctl status iassess-websocket
```

You should see: `active (running)` in green.

---

## 🔥 Step 10: Configure Firewall

```bash
# Allow SSH (important - don't lock yourself out!)
sudo ufw allow 22/tcp

# Allow HTTP
sudo ufw allow 80/tcp

# Allow HTTPS
sudo ufw allow 443/tcp

# Allow WebSocket port
sudo ufw allow 8082/tcp

# Enable firewall
sudo ufw enable

# Check status
sudo ufw status
```

---

## ✅ Step 11: Test Your Application

### 11.1 Test via IP Address

Open your browser and visit:
```
http://YOUR_SERVER_IP
```

You should see your iAssess application!

### 11.2 Test WebSocket

Check if WebSocket is running:
```bash
sudo systemctl status iassess-websocket
```

---

## 🌍 Step 12: Point Domain to Your Server

### 12.1 Get Your Server IP

From Namecheap VPS dashboard or the email you received:
- Your server IP: `YOUR_SERVER_IP`

### 12.2 Configure DNS in Namecheap

1. **Log into Namecheap:** https://www.namecheap.com/
2. **Go to Domain List:** Click "Domain List" in left sidebar
3. **Click "Manage"** next to your domain
4. **Go to "Advanced DNS"** tab
5. **Add A Records:**

   **Record 1 - Root Domain:**
   - **Type:** `A Record`
   - **Host:** `@`
   - **Value:** `YOUR_SERVER_IP`
   - **TTL:** `Automatic` or `3600`
   - Click **Save**

   **Record 2 - WWW Subdomain:**
   - **Type:** `A Record`
   - **Host:** `www`
   - **Value:** `YOUR_SERVER_IP`
   - **TTL:** `Automatic` or `3600`
   - Click **Save**

6. **Wait for DNS Propagation:**
   - Usually takes 5 minutes to 48 hours
   - Check status: https://www.whatsmydns.net/
   - Enter your domain and check if it shows your server IP

### 12.3 Update Application Configuration

Once DNS propagates, update your `.env` file:

```bash
nano /var/www/iassess/.env
```

Change:
```env
app.baseURL = 'https://yourdomain.com/'
```

Also update your web server configuration to use the domain name instead of IP.

---

## 🔒 Step 13: Install SSL Certificate (HTTPS)

**⚠️ Important:** Wait until DNS fully propagates before installing SSL!

### 13.1 Install Certbot

**For Nginx:**
```bash
sudo apt install -y certbot python3-certbot-nginx
```

**For Apache:**
```bash
sudo apt install -y certbot python3-certbot-apache
```

### 13.2 Get SSL Certificate

**For Nginx:**
```bash
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```

**For Apache:**
```bash
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com
```

**Follow the prompts:**
- Enter your email address
- Agree to terms of service
- Choose whether to redirect HTTP to HTTPS (recommended: Yes)
- Certificate will be installed automatically!

### 13.3 Test Auto-Renewal

```bash
sudo certbot renew --dry-run
```

SSL certificates auto-renew every 90 days. This is set up automatically.

---

## 🎉 Step 14: Final Verification

### 14.1 Checklist

- [ ] Application accessible via domain: `https://yourdomain.com`
- [ ] Application accessible via www: `https://www.yourdomain.com`
- [ ] SSL certificate working (green padlock in browser)
- [ ] WebSocket server running: `sudo systemctl status iassess-websocket`
- [ ] Database connection working
- [ ] All features tested

### 14.2 Useful Commands

```bash
# Check WebSocket status
sudo systemctl status iassess-websocket

# Check Nginx/Apache status
sudo systemctl status nginx
# OR
sudo systemctl status apache2

# View application logs
sudo tail -f /var/www/iassess/writable/logs/log-*.log

# View WebSocket logs
sudo journalctl -u iassess-websocket -f

# Restart services
sudo systemctl restart iassess-websocket
sudo systemctl restart nginx  # or apache2
```

---

## 🆘 Troubleshooting

### Website Not Loading?

1. **Check web server:**
   ```bash
   sudo systemctl status nginx
   # OR
   sudo systemctl status apache2
   ```

2. **Check firewall:**
   ```bash
   sudo ufw status
   ```

3. **Check logs:**
   ```bash
   sudo tail -f /var/log/nginx/error.log
   # OR
   sudo tail -f /var/log/apache2/error.log
   ```

### WebSocket Not Working?

1. **Check service status:**
   ```bash
   sudo systemctl status iassess-websocket
   ```

2. **Check if port is open:**
   ```bash
   sudo ufw status
   sudo netstat -tulpn | grep 8082
   ```

3. **Check logs:**
   ```bash
   sudo journalctl -u iassess-websocket -n 50
   ```

### Database Connection Error?

1. **Test connection:**
   ```bash
   mysql -u iassess_user -p iassess_db
   ```

2. **Check credentials in `.env`:**
   ```bash
   nano /var/www/iassess/.env
   ```

3. **Check MySQL is running:**
   ```bash
   sudo systemctl status mysql
   ```

### Permission Errors?

```bash
sudo chown -R www-data:www-data /var/www/iassess
sudo chmod -R 755 /var/www/iassess
sudo chmod -R 775 /var/www/iassess/writable
```

---

## 📞 Getting Help

- **Namecheap Support:** https://www.namecheap.com/support/
- **Namecheap Knowledge Base:** https://www.namecheap.com/support/knowledgebase/
- **CodeIgniter 4 Docs:** https://codeigniter.com/user_guide/

---

## 💰 Cost Summary

- **VPS Hosting:** $6.88-19.88/month
- **Domain:** $8-15/year (~$0.67-1.25/month)
- **SSL Certificate:** Free (Let's Encrypt)
- **Total:** ~$7.50-21/month

---

## 🎯 Next Steps

1. ✅ Set up automated backups
2. ✅ Configure log rotation
3. ✅ Set up monitoring (optional)
4. ✅ Update application regularly
5. ✅ Keep server updated: `sudo apt update && sudo apt upgrade`

---

**Congratulations! Your iAssess application is now live! 🚀**

