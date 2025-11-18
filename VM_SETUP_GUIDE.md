# Ubuntu Server VM Setup Guide for iAssess

Complete guide to set up Ubuntu Server VM on your Windows machine to host iAssess and connect it to Namecheap domain.

---

## 📋 Prerequisites

- [x] Ubuntu Server 22.04 LTS ISO downloaded
- [ ] VirtualBox or VMware Workstation installed
- [ ] At least 8GB RAM on your Windows machine (4GB for VM)
- [ ] 30GB+ free disk space
- [ ] Namecheap domain (optional, can set up later)

---

## 🖥️ Part 1: VM Configuration

### Step 1.1: Create New Virtual Machine

#### For VirtualBox:

1. **Open VirtualBox**
2. **Click "New"**
3. **Configure VM:**
   - **Name:** `iAssess Server`
   - **Type:** Linux
   - **Version:** Ubuntu (64-bit)
   - Click **Next**

4. **Memory (RAM):**
   - **Allocate:** 4096 MB (4GB) - or at least 2048 MB (2GB)
   - Click **Next**

5. **Hard Disk:**
   - Select **"Create a virtual hard disk now"**
   - Click **Create**
   - **File type:** VDI (VirtualBox Disk Image)
   - **Storage:** Dynamically allocated
   - **Size:** 30 GB (minimum) or 50 GB (recommended)
   - Click **Create**

#### For VMware Workstation:

1. **Open VMware Workstation**
2. **Click "Create a New Virtual Machine"**
3. **Select:** Typical configuration
4. **Select:** "I will install the operating system later"
5. **Guest OS:** Linux → Ubuntu 64-bit
6. **VM Name:** `iAssess Server`
7. **Disk Size:** 30 GB (minimum)
8. **Memory:** 4096 MB (4GB)

---

### Step 1.2: Configure Network (IMPORTANT!)

**⚠️ Critical:** You need **Bridged Adapter** to make your VM accessible from the internet!

#### For VirtualBox:

1. **Select your VM** → Click **Settings**
2. **Go to "Network"** tab
3. **Adapter 1:**
   - **Enable Network Adapter:** ✅ Checked
   - **Attached to:** **Bridged Adapter**
   - **Name:** Select your network adapter (usually your WiFi or Ethernet)
   - Click **OK**

#### For VMware:

1. **Select your VM** → Click **Edit virtual machine settings**
2. **Select "Network Adapter"**
3. **Network connection:** Select **"Bridged: Connected directly to the physical network"**
4. **Click OK**

**Why Bridged?** This gives your VM its own IP address on your network, making it accessible from the internet (with port forwarding).

---

### Step 1.3: Attach Ubuntu ISO

#### For VirtualBox:

1. **Select your VM** → Click **Settings**
2. **Go to "Storage"** tab
3. **Click on "Empty"** under Controller: IDE
4. **Click the CD icon** → **Choose a disk file**
5. **Select your Ubuntu Server 22.04 LTS ISO**
6. Click **OK**

#### For VMware:

1. **Select your VM** → Click **Edit virtual machine settings**
2. **Select "CD/DVD (SATA)"**
3. **Select:** "Use ISO image file"
4. **Browse** and select your Ubuntu Server ISO
5. Click **OK**

---

## 💿 Part 2: Install Ubuntu Server

### Step 2.1: Start VM and Install Ubuntu

1. **Start your VM** (click Start/Play)
2. **Ubuntu Installer will boot**
3. **Select:** "Ubuntu Server" (use arrow keys, Enter to select)

### Step 2.2: Installation Steps

Follow the Ubuntu installer prompts:

1. **Language:** English (or your preference)
2. **Keyboard Layout:** Your keyboard layout
3. **Network Connections:**
   - Should detect your network automatically
   - **Note the IP address** shown (e.g., `192.168.1.100`)
   - This is your VM's IP address - **save it!**
4. **Proxy:** Leave blank (unless you use a proxy)
5. **Ubuntu Archive Mirror:** Use default
6. **Storage:** Use entire disk (or manual if you prefer)
7. **Profile Setup:**
   - **Your name:** `iassess` (or your name)
   - **Server name:** `iassess-server` (or your choice)
   - **Username:** `iassess` (or your choice)
   - **Password:** **Choose a strong password** (save it!)
8. **SSH Setup:** 
   - **✅ Install OpenSSH server** (IMPORTANT - check this box!)
9. **Snaps:** Select what you want (or skip)
10. **Wait for installation** (10-20 minutes)
11. **Reboot** when prompted

### Step 2.3: First Login

After reboot:
1. **Login** with your username and password
2. You should see a command prompt: `iassess@iassess-server:~$`

**🎉 Ubuntu Server is installed!**

---

## 🌐 Part 3: Network Configuration & Finding Your VM IP

### Step 3.1: Find Your VM's IP Address

```bash
# Check IP address
ip addr show

# OR
hostname -I
```

**Look for:** `inet 192.168.x.x` or `inet 10.0.x.x`

**Example output:**
```
inet 192.168.1.100/24
```

**Save this IP address!** This is your VM's local IP.

### Step 3.2: Test Internet Connection

```bash
# Test internet
ping -c 4 google.com
```

If you get responses, internet is working! ✅

### Step 3.3: Enable SSH (if not enabled during install)

```bash
# Install SSH if needed
sudo apt update
sudo apt install -y openssh-server

# Enable SSH
sudo systemctl enable ssh
sudo systemctl start ssh

# Check status
sudo systemctl status ssh
```

---

## 🔧 Part 4: Install Required Software

### Step 4.1: Update System

```bash
# Update package list
sudo apt update

# Upgrade system
sudo apt upgrade -y
```

### Step 4.2: Install PHP 8.1+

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

### Step 4.3: Install MySQL

```bash
# Install MySQL
sudo apt install -y mysql-server

# Secure MySQL
sudo mysql_secure_installation
```

**During setup:**
- Set root password: `Y` (choose a strong password)
- Remove anonymous users: `Y`
- Disallow root login remotely: `Y`
- Remove test database: `Y`
- Reload privileges: `Y`

### Step 4.4: Create Database

```bash
# Login to MySQL
sudo mysql -u root -p
```

Enter your MySQL root password, then:

```sql
CREATE DATABASE iassess_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'iassess_user'@'localhost' IDENTIFIED BY 'YOUR_STRONG_PASSWORD';
GRANT ALL PRIVILEGES ON iassess_db.* TO 'iassess_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

**⚠️ Save the database password!**

### Step 4.5: Install Node.js

```bash
# Install Node.js 18
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install -y nodejs

# Verify
node -v
npm -v
```

### Step 4.6: Install Composer

```bash
# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
sudo chmod +x /usr/local/bin/composer

# Verify
composer --version
```

### Step 4.7: Install Web Server

**Choose ONE:**

#### Option A: Nginx (Recommended)

```bash
sudo apt install -y nginx
sudo systemctl start nginx
sudo systemctl enable nginx
```

#### Option B: Apache

```bash
sudo apt install -y apache2
sudo a2enmod rewrite
sudo a2enmod headers
sudo systemctl restart apache2
sudo systemctl enable apache2
```

---

## 📤 Part 5: Transfer iAssess Files to VM

### Step 5.1: Option A - Using SCP (From Windows PowerShell)

**On your Windows machine (PowerShell):**

```powershell
# Navigate to iassess folder
cd C:\xampp\htdocs

# Transfer files (replace VM_IP with your VM's IP)
scp -r iassess iassess@VM_IP:/home/iassess/
```

**Example:**
```powershell
scp -r iassess iassess@192.168.1.100:/home/iassess/
```

Enter your VM password when prompted.

### Step 5.2: Option B - Using WinSCP (GUI Method)

1. **Download WinSCP:** https://winscp.net/
2. **Install and open WinSCP**
3. **Connect:**
   - **Host name:** `VM_IP` (e.g., `192.168.1.100`)
   - **User name:** `iassess` (your VM username)
   - **Password:** Your VM password
   - Click **Login**

4. **Transfer files:**
   - Left side: Your Windows files (`C:\xampp\htdocs\iassess`)
   - Right side: VM files (`/home/iassess/`)
   - Drag `iassess` folder from left to right
   - Wait for transfer to complete

### Step 5.3: Move Files to Web Directory

**On your VM:**

```bash
# Move files to web directory
sudo mv /home/iassess/iassess /var/www/

# Set ownership
sudo chown -R www-data:www-data /var/www/iassess

# Set permissions
sudo chmod -R 755 /var/www/iassess
sudo chmod -R 775 /var/www/iassess/writable
```

---

## ⚙️ Part 6: Configure iAssess

### Step 6.1: Install Dependencies

```bash
cd /var/www/iassess

# Install PHP dependencies
composer install --no-dev --optimize-autoloader

# Install Node.js dependencies
npm install --production
```

### Step 6.2: Configure Environment

```bash
# Copy environment file
cp env .env

# Edit environment file
nano .env
```

**Update these values:**

```env
CI_ENVIRONMENT = production
app.baseURL = 'http://VM_IP/'
# Later change to: app.baseURL = 'https://yourdomain.com/'

database.default.hostname = localhost
database.default.database = iassess_db
database.default.username = iassess_user
database.default.password = YOUR_DATABASE_PASSWORD
database.default.DBDriver = MySQLi

# WebSocket configuration
WS_PORT = 8082
DB_HOST = localhost
DB_USERNAME = iassess_user
DB_PASSWORD = YOUR_DATABASE_PASSWORD
DB_DATABASE = iassess_db
```

**Save:** `Ctrl + X`, then `Y`, then `Enter`

### Step 6.3: Configure WebSocket Environment

```bash
# Edit websocket.env
nano websocket.env
```

**Add/update:**

```env
WS_PORT=8082
DB_HOST=localhost
DB_USERNAME=iassess_user
DB_PASSWORD=YOUR_DATABASE_PASSWORD
DB_DATABASE=iassess_db
```

**Save:** `Ctrl + X`, then `Y`, then `Enter`

### Step 6.4: Import Database

```bash
# Make sure iassess_db.sql is in /var/www/iassess/
cd /var/www/iassess
mysql -u iassess_user -p iassess_db < iassess_db.sql
```

Enter your database password when prompted.

---

## 🌐 Part 7: Configure Web Server

### Step 7.1: For Nginx

```bash
# Create configuration
sudo nano /etc/nginx/sites-available/iassess
```

**Paste this (replace VM_IP with your VM's IP):**

```nginx
server {
    listen 80;
    server_name VM_IP;
    # Later add: server_name yourdomain.com www.yourdomain.com;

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

**Save and enable:**

```bash
# Create symlink
sudo ln -s /etc/nginx/sites-available/iassess /etc/nginx/sites-enabled/

# Remove default
sudo rm /etc/nginx/sites-enabled/default

# Test configuration
sudo nginx -t

# Reload
sudo systemctl reload nginx
```

### Step 7.2: For Apache

```bash
# Create configuration
sudo nano /etc/apache2/sites-available/iassess.conf
```

**Paste this:**

```apache
<VirtualHost *:80>
    ServerName VM_IP
    # Later add: ServerAlias yourdomain.com www.yourdomain.com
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

**Save and enable:**

```bash
# Enable site
sudo a2ensite iassess.conf

# Disable default
sudo a2dissite 000-default.conf

# Reload
sudo systemctl reload apache2
```

---

## 🔌 Part 8: Setup WebSocket Server

### Step 8.1: Create Systemd Service

```bash
sudo nano /etc/systemd/system/iassess-websocket.service
```

**Paste this:**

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

**Save and start:**

```bash
# Reload systemd
sudo systemctl daemon-reload

# Enable service
sudo systemctl enable iassess-websocket

# Start service
sudo systemctl start iassess-websocket

# Check status
sudo systemctl status iassess-websocket
```

---

## 🔥 Part 9: Configure Firewall

```bash
# Install UFW if not installed
sudo apt install -y ufw

# Allow SSH (IMPORTANT - don't lock yourself out!)
sudo ufw allow 22/tcp

# Allow HTTP
sudo ufw allow 80/tcp

# Allow HTTPS
sudo ufw allow 443/tcp

# Allow WebSocket
sudo ufw allow 8082/tcp

# Enable firewall
sudo ufw enable

# Check status
sudo ufw status
```

---

## ✅ Part 10: Test Locally

### Step 10.1: Test from VM

```bash
# Test web server
curl http://localhost

# Test WebSocket
sudo systemctl status iassess-websocket
```

### Step 10.2: Test from Windows Browser

**Open browser on Windows:**
```
http://VM_IP
```

**Example:**
```
http://192.168.1.100
```

You should see your iAssess application! 🎉

---

## 🌍 Part 11: Make VM Accessible from Internet

**⚠️ Important:** To use your Namecheap domain, your VM must be accessible from the internet.

### Option A: Port Forwarding (For Real Domain)

**This makes your VM accessible via your Namecheap domain.**

#### Step 11.1: Configure Router Port Forwarding

1. **Find your router's IP:**
   - On Windows: Open Command Prompt
   - Run: `ipconfig`
   - Look for "Default Gateway" (e.g., `192.168.1.1`)

2. **Access router admin:**
   - Open browser: `http://192.168.1.1` (or your gateway IP)
   - Login with admin credentials (check router label)

3. **Configure Port Forwarding:**
   - Find "Port Forwarding" or "Virtual Server" section
   - Add these rules:

   **Rule 1 - HTTP:**
   - **External Port:** 80
   - **Internal IP:** `VM_IP` (e.g., `192.168.1.100`)
   - **Internal Port:** 80
   - **Protocol:** TCP

   **Rule 2 - HTTPS:**
   - **External Port:** 443
   - **Internal IP:** `VM_IP`
   - **Internal Port:** 443
   - **Protocol:** TCP

   **Rule 3 - WebSocket:**
   - **External Port:** 8082
   - **Internal IP:** `VM_IP`
   - **Internal Port:** 8082
   - **Protocol:** TCP

4. **Save and apply**

#### Step 11.2: Find Your Public IP

```bash
# On VM, check your public IP
curl ifconfig.me
```

**Or visit:** https://whatismyipaddress.com/

**Save this IP!** This is what you'll use for DNS.

#### Step 11.3: Configure Namecheap DNS

1. **Login to Namecheap:** https://www.namecheap.com/
2. **Domain List** → Click **"Manage"** next to your domain
3. **Advanced DNS** tab
4. **Add A Records:**

   **Record 1:**
   - **Type:** A Record
   - **Host:** `@`
   - **Value:** `YOUR_PUBLIC_IP` (from Step 11.2)
   - **TTL:** Automatic

   **Record 2:**
   - **Type:** A Record
   - **Host:** `www`
   - **Value:** `YOUR_PUBLIC_IP`
   - **TTL:** Automatic

5. **Save changes**
6. **Wait for DNS propagation** (5 minutes to 48 hours)

#### Step 11.4: Update Application Configuration

Once DNS propagates:

```bash
# Update .env
nano /var/www/iassess/.env
```

Change:
```env
app.baseURL = 'https://yourdomain.com/'
```

Update web server config to use domain name instead of IP.

### Option B: Using ngrok (For Quick Testing)

**This is easier for testing but not for production.**

You already have ngrok in your project! Use it for quick testing:

#### Step 11.5: Setup ngrok

**On Windows (where ngrok is):**

```powershell
cd C:\xampp\htdocs\iassess\ngrok-v3-stable-windows-amd64

# Start ngrok tunnel
.\ngrok.exe http VM_IP:80
```

**Example:**
```powershell
.\ngrok.exe http 192.168.1.100:80
```

You'll get a URL like: `https://abc123.ngrok.io`

**⚠️ Note:** ngrok URLs change each time you restart. For production, use Option A (Port Forwarding).

---

## 🔒 Part 12: Install SSL Certificate

**⚠️ Only do this after DNS is configured and domain points to your server!**

### Step 12.1: Install Certbot

**For Nginx:**
```bash
sudo apt install -y certbot python3-certbot-nginx
```

**For Apache:**
```bash
sudo apt install -y certbot python3-certbot-apache
```

### Step 12.2: Get SSL Certificate

**For Nginx:**
```bash
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```

**For Apache:**
```bash
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com
```

Follow prompts:
- Enter email
- Agree to terms
- Redirect HTTP to HTTPS: **Yes**

SSL will be installed automatically! ✅

---

## 🎯 Part 13: Final Checklist

- [ ] VM is running Ubuntu Server 22.04 LTS
- [ ] Network is set to Bridged Adapter
- [ ] All software installed (PHP, MySQL, Node.js, Composer, Web Server)
- [ ] iAssess files transferred to `/var/www/iassess`
- [ ] Database created and imported
- [ ] Environment files configured (`.env` and `websocket.env`)
- [ ] Web server configured and running
- [ ] WebSocket server running as service
- [ ] Firewall configured
- [ ] Application accessible via VM IP
- [ ] Port forwarding configured (if using real domain)
- [ ] Namecheap DNS configured (if using domain)
- [ ] SSL certificate installed (if using domain)

---

## 🆘 Troubleshooting

### Can't Access VM from Windows?

1. **Check VM IP:**
   ```bash
   hostname -I
   ```

2. **Check firewall on VM:**
   ```bash
   sudo ufw status
   ```

3. **Check web server:**
   ```bash
   sudo systemctl status nginx
   # OR
   sudo systemctl status apache2
   ```

4. **Ping from Windows:**
   ```powershell
   ping VM_IP
   ```

### WebSocket Not Working?

```bash
# Check service
sudo systemctl status iassess-websocket

# Check logs
sudo journalctl -u iassess-websocket -n 50

# Check port
sudo netstat -tulpn | grep 8082
```

### Database Connection Error?

```bash
# Test connection
mysql -u iassess_user -p iassess_db

# Check MySQL is running
sudo systemctl status mysql
```

### Port Forwarding Not Working?

1. **Check router firewall** - may need to allow ports
2. **Check ISP** - some ISPs block port 80/443
3. **Use different ports** - forward 8080 instead of 80 (not recommended for production)
4. **Check VM firewall:**
   ```bash
   sudo ufw status
   ```

---

## 📝 Quick Reference Commands

```bash
# Check VM IP
hostname -I

# Check services
sudo systemctl status nginx
sudo systemctl status mysql
sudo systemctl status iassess-websocket

# Restart services
sudo systemctl restart nginx
sudo systemctl restart iassess-websocket

# View logs
sudo tail -f /var/www/iassess/writable/logs/log-*.log
sudo journalctl -u iassess-websocket -f

# Update system
sudo apt update && sudo apt upgrade -y
```

---

## 🎉 Success!

Your iAssess application should now be running on your Ubuntu Server VM!

**Access it:**
- **Local:** `http://VM_IP`
- **With domain:** `https://yourdomain.com` (after DNS and SSL setup)

**Next Steps:**
1. Test all features
2. Set up automated backups
3. Configure monitoring
4. Keep system updated

---

**Need Help?** Check the main `DEPLOYMENT_GUIDE.md` or `NAMECHEAP_DEPLOYMENT_GUIDE.md` for more details!

