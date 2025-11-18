# iAssess Deployment Guide

## 🚀 Quick Start: Ubuntu Server Deployment

**You've chosen Ubuntu Server - Great choice!** This is the recommended option for production hosting.

### Prerequisites Checklist

Before you start, make sure you have:

- [ ] Ubuntu Server 22.04 LTS or 24.04 LTS (VPS or dedicated server)
- [ ] SSH access to your server (IP address, username, password/SSH key)
- [ ] Domain name (optional but recommended)
- [ ] Your iAssess files ready (`C:\xampp\htdocs\iassess\`)

### Quick Deployment Steps

1. **Get Your Server**

   - Purchase VPS from: Namecheap, DigitalOcean, Vultr, etc.
   - Choose Ubuntu 22.04 LTS
   - Get server IP and root password

2. **Connect to Server**

   ```bash
   ssh root@your-server-ip
   # Or: ssh username@your-server-ip
   ```

3. **Follow Setup Guide**

   - Jump to: **"Step-by-Step Server Setup (Ubuntu Server)"** section below
   - Complete all 9 steps in order

4. **Deploy Application**

   - Follow: **"Deploying Your Application"** section
   - Upload files, configure, and test

5. **Configure Domain** (if you have one)
   - Follow: **"Domain Registration and Configuration"** section
   - Point domain to your server IP

**Estimated Time:** 1-2 hours for complete setup

---

## Server Requirements

### Minimum Specifications

- **CPU**: 2 cores
- **RAM**: 4GB (8GB recommended)
- **Storage**: 20GB SSD
- **OS**: Ubuntu Server 22.04 LTS or 24.04 LTS

### Software Stack

- PHP 8.1 or higher
- MySQL 8.0+ or MariaDB 10.6+
- Node.js 16+ and npm
- Apache 2.4+ or Nginx
- Composer (PHP dependency manager)

---

## Option 1: Cloud Hosting (Recommended for Production)

### Recommended Providers:

1. **DigitalOcean** - $6-12/month (Droplet)
2. **Linode** - $5-10/month
3. **AWS EC2** - Pay as you go
4. **Vultr** - $6-12/month
5. **Hetzner** - €4-8/month (Europe)

### Advantages:

- Managed backups
- Easy scaling
- Better security
- 99.9% uptime SLA
- No need for VM setup

---

## Option 1B: Namecheap Hosting

### Namecheap Hosting Options

Namecheap offers several hosting solutions. Here's what works best for iAssess:

#### 1. **Namecheap Shared Hosting** (cPanel)

**Pricing:** $1.98-$4.88/month (first year, then higher)

**⚠️ Limitations:**

- ❌ **WebSocket server may NOT work** (shared hosting restrictions)
- ❌ Limited Node.js support (may not be available)
- ❌ Limited control over server configuration
- ✅ Easy cPanel interface
- ✅ Good for basic PHP/MySQL apps
- ✅ Includes SSL certificate

**Verdict:** **NOT recommended** for iAssess due to WebSocket requirement

#### 2. **Namecheap VPS Hosting** (Recommended)

**Pricing:** $6.88-$19.88/month

**Specifications:**

- 2-4 CPU cores
- 2-4GB RAM
- 40-80GB SSD storage
- Full root access
- Ubuntu/CentOS options

**✅ Advantages:**

- Full control over server
- Can install Node.js and run WebSocket server
- Better performance than shared hosting
- Root access for custom configurations
- Can follow Ubuntu Server setup guide below

**Verdict:** **Recommended** - Use this option for iAssess

#### 3. **Namecheap Dedicated Server**

**Pricing:** $48.88+/month

- Overkill for most applications
- Only needed for very high traffic

---

### Deploying to Namecheap VPS

If you choose Namecheap VPS, follow these steps:

#### Step 1: Purchase and Setup VPS

1. Go to https://www.namecheap.com/hosting/vps/
2. Choose a VPS plan (2GB RAM minimum recommended)
3. Select **Ubuntu 22.04 LTS** as OS
4. Complete purchase and wait for server setup email

#### Step 2: Access Your Server

You'll receive:

- Server IP address
- Root password
- SSH access details

**Connect via SSH (Windows):**

Using PowerShell or PuTTY:

```powershell
ssh root@your-server-ip
# Enter password when prompted
```

#### Step 3: Follow Ubuntu Server Setup Guide

Once connected, follow the **"Step-by-Step Server Setup (Ubuntu Server)"** section below in this guide. The setup is identical to any Ubuntu VPS.

#### Step 4: Point Your Domain to Namecheap VPS

If you have a domain (even if not from Namecheap):

1. **Get your server IP** from Namecheap VPS dashboard
2. **Update DNS A Record:**

   - Go to your domain's DNS settings
   - Add/Edit A record:
     - **Host:** `@` (or leave blank)
     - **Value:** Your VPS IP address
     - **TTL:** 3600 (or Auto)
   - Add another A record for `www`:
     - **Host:** `www`
     - **Value:** Your VPS IP address

3. **Wait for DNS propagation** (5 minutes to 48 hours)

#### Step 5: Configure SSL Certificate

After DNS propagates, follow the SSL setup in the Ubuntu guide using Let's Encrypt.

---

### Namecheap Shared Hosting (If You Must Use It)

⚠️ **Warning:** WebSocket functionality will likely NOT work on shared hosting.

If you still want to try shared hosting:

#### Step 1: Access cPanel

1. Log into Namecheap account
2. Go to Hosting List → Manage
3. Access cPanel

#### Step 2: Create Database

1. In cPanel, find **MySQL Databases**
2. Create new database: `iassess_db`
3. Create database user with password
4. Add user to database with ALL PRIVILEGES

#### Step 3: Upload Files

**Option A: Using cPanel File Manager**

1. Go to **File Manager** in cPanel
2. Navigate to `public_html` folder
3. Upload your iAssess files (zip and extract, or use FTP)

**Option B: Using FTP (Recommended)**

1. Get FTP credentials from cPanel
2. Use FileZilla or WinSCP
3. Connect and upload files to `public_html/iassess/`

#### Step 4: Install Dependencies

**Via cPanel Terminal (if available):**

```bash
cd public_html/iassess
composer install --no-dev --optimize-autoloader
```

**Or upload vendor folder** from your local installation

#### Step 5: Configure Environment

1. In File Manager, navigate to `public_html/iassess/`
2. Copy `env` to `.env`
3. Edit `.env` with cPanel editor:

```env
CI_ENVIRONMENT = production
app.baseURL = 'https://yourdomain.com/'

database.default.hostname = localhost
database.default.database = your_cpanel_db_name
database.default.username = your_cpanel_db_user
database.default.password = your_cpanel_db_password
database.default.DBDriver = MySQLi
```

#### Step 6: Import Database

1. In cPanel, go to **phpMyAdmin**
2. Select your database
3. Click **Import** tab
4. Choose `iassess_db.sql` file
5. Click **Go**

#### Step 7: Set Permissions

In File Manager:

1. Right-click `writable` folder
2. Change Permissions → `775`
3. Apply to all subfolders

#### Step 8: Configure .htaccess

Ensure `public/.htaccess` exists and is configured for CodeIgniter 4.

#### Step 9: WebSocket Server (Problem!)

**⚠️ This is the main issue:**

- Shared hosting typically doesn't allow long-running processes
- Node.js may not be available
- Port 8082 may be blocked
- You may need to use a separate service for WebSocket

**Workarounds:**

1. **Use a separate VPS** just for WebSocket (cheap $5/month VPS)
2. **Use a WebSocket service** like Pusher, Ably, or Socket.io Cloud
3. **Disable WebSocket features** temporarily (notifications won't work in real-time)

---

### Namecheap Hosting Comparison

| Feature                | Shared Hosting | VPS Hosting    |
| ---------------------- | -------------- | -------------- |
| **Price**              | $1.98-4.88/mo  | $6.88-19.88/mo |
| **WebSocket Support**  | ❌ No          | ✅ Yes         |
| **Node.js**            | ❌ Usually No  | ✅ Yes         |
| **Root Access**        | ❌ No          | ✅ Yes         |
| **Performance**        | ⭐⭐⭐         | ⭐⭐⭐⭐⭐     |
| **Control**            | ⭐⭐           | ⭐⭐⭐⭐⭐     |
| **iAssess Compatible** | ❌ Limited     | ✅ Full        |

---

### Recommendation for Namecheap

**Best Option:** Namecheap VPS ($6.88/month)

- Full compatibility with iAssess
- Can run WebSocket server
- Follow Ubuntu Server setup guide
- Good value for money

**Alternative:** Namecheap Shared Hosting + Separate WebSocket Service

- Use shared hosting for main app ($1.98/month)
- Use separate VPS/service for WebSocket ($5/month)
- Total: ~$7/month but more complex setup

**Not Recommended:** Shared hosting alone (WebSocket won't work)

---

## Domain Registration and Configuration

### Where to Buy a Domain

#### Recommended Domain Registrars:

1. **Namecheap** - $8-15/year

   - ✅ Easy to use interface
   - ✅ Free WHOIS privacy (first year)
   - ✅ Good customer support
   - ✅ Easy DNS management
   - **Best for:** Beginners, if you're using Namecheap hosting

2. **Google Domains** (Now Squarespace Domains) - $12/year

   - ✅ Simple interface
   - ✅ Free privacy protection
   - ✅ Good integration with Google services

3. **Cloudflare Registrar** - $8-10/year (at cost)

   - ✅ No markup pricing
   - ✅ Free privacy protection
   - ✅ Excellent DNS management
   - **Best for:** Advanced users, best value

4. **GoDaddy** - $12-20/year

   - ⚠️ Higher renewal prices
   - ⚠️ Upselling tactics
   - ✅ Popular and well-known

5. **Porkbun** - $8-12/year
   - ✅ Competitive pricing
   - ✅ Free privacy protection
   - ✅ Good interface

**Recommendation:** **Namecheap** or **Cloudflare** for best value and ease of use.

---

### Choosing a Domain Name

**Tips for iAssess domain:**

1. **Keep it short and memorable**

   - Good: `iassess.com`, `iassess.app`, `myiassess.com`
   - Bad: `iassess-property-assessment-system.com`

2. **Use relevant extensions:**

   - `.com` - Most trusted, $10-15/year
   - `.app` - Good for applications, $15-20/year
   - `.net` - Alternative, $10-15/year
   - `.org` - For organizations, $10-15/year
   - `.io` - Popular for tech, $30-40/year

3. **Check availability:**

   - Use domain registrar's search tool
   - Try variations if your first choice is taken

4. **Avoid:**
   - Hyphens (harder to remember)
   - Numbers (confusing when spoken)
   - Trademarked names

---

### Domain Registration Steps

#### Step 1: Search and Purchase

1. Go to your chosen registrar (e.g., namecheap.com)
2. Search for your desired domain name
3. Add to cart and complete purchase
4. **Enable privacy protection** (usually free or $2-5/year)
5. Complete registration

#### Step 2: Access Domain Management

After purchase, you'll have access to:

- Domain management panel
- DNS settings
- Nameservers configuration
- Contact information

---

### Connecting Domain to Your Server

#### Option A: Point Domain to VPS/Cloud Server

**Step 1: Get Your Server IP Address**

- From your hosting provider dashboard
- Example: `192.0.2.1` or `203.0.113.1`

**Step 2: Configure DNS A Records**

1. Log into your domain registrar
2. Go to **DNS Management** or **Advanced DNS**
3. Find **A Records** section
4. Add/Edit records:

   **Record 1 - Root Domain:**

   ```
   Type: A
   Host: @ (or leave blank, or "root")
   Value: YOUR_SERVER_IP
   TTL: 3600 (or Auto)
   ```

   **Record 2 - WWW Subdomain:**

   ```
   Type: A
   Host: www
   Value: YOUR_SERVER_IP
   TTL: 3600 (or Auto)
   ```

5. **Save changes**

**Step 3: Wait for DNS Propagation**

- Usually takes 5 minutes to 48 hours
- Check propagation: https://www.whatsmydns.net/
- Type your domain and check if it shows your server IP

**Step 4: Update Application Configuration**

Once DNS propagates, update your `.env` file:

```env
app.baseURL = 'https://yourdomain.com/'
```

**Step 5: Configure SSL Certificate**

After DNS propagates, set up SSL (see SSL section in deployment guide).

---

#### Option B: Point Domain to Namecheap Shared Hosting

If using Namecheap shared hosting:

1. In Namecheap account, go to **Domain List**
2. Click **Manage** next to your domain
3. Under **Nameservers**, select **Namecheap BasicDNS**
4. The domain will automatically point to your shared hosting
5. Wait for propagation (usually faster, 1-4 hours)

---

### DNS Record Types Explained

| Type         | Purpose                          | Example                     |
| ------------ | -------------------------------- | --------------------------- |
| **A Record** | Points domain to IP address      | `@` → `192.0.2.1`           |
| **CNAME**    | Points to another domain         | `www` → `yourdomain.com`    |
| **MX**       | Email server                     | `@` → `mail.yourdomain.com` |
| **TXT**      | Text records (verification, SPF) | For email, SSL verification |
| **AAAA**     | IPv6 address                     | `@` → `2001:db8::1`         |

**For iAssess, you mainly need:**

- **A Record** for root domain (`@`)
- **A Record** for `www` subdomain

---

### Subdomain Setup (Optional)

If you want subdomains like `api.yourdomain.com` or `admin.yourdomain.com`:

1. In DNS management, add new A record:

   ```
   Type: A
   Host: api (or admin, or any subdomain name)
   Value: YOUR_SERVER_IP
   TTL: 3600
   ```

2. Configure web server virtual host for subdomain (see web server configuration section)

---

### Domain Best Practices

#### 1. Enable Privacy Protection

- Hides your personal information from WHOIS database
- Usually free or $2-5/year
- **Highly recommended** to prevent spam

#### 2. Auto-Renewal

- Enable auto-renewal to avoid losing your domain
- Set reminder 30 days before expiration
- Keep payment method updated

#### 3. Use Strong Registrar Account Password

- Enable 2FA if available
- Use unique password (not reused elsewhere)

#### 4. Keep Contact Email Updated

- Important for renewal notices
- Use email you check regularly

#### 5. Lock Your Domain

- Enable domain lock/registrar lock
- Prevents unauthorized transfers

---

### Transferring Domain (If Needed)

**To transfer domain to different registrar:**

1. Unlock domain at current registrar
2. Get authorization/EPP code
3. Initiate transfer at new registrar
4. Approve transfer via email
5. Wait 5-7 days for completion

**Note:** Domain must be at least 60 days old to transfer.

---

### Domain + Hosting Packages

Many providers offer domain + hosting bundles:

**Namecheap:**

- Domain + Shared Hosting: ~$3-5/month (first year)
- Domain + VPS: Domain separate, VPS $6.88+/month

**GoDaddy:**

- Domain + Hosting: ~$5-10/month (first year, higher renewal)

**Recommendation:**

- **Buy domain and hosting separately** for more flexibility
- Easier to switch hosting without transferring domain
- Better pricing long-term

---

### Free Domain Options

**⚠️ Not Recommended for Production:**

1. **Freenom** (.tk, .ml, .ga, .cf)

   - Free but unreliable
   - Can be revoked
   - Not trusted by users

2. **GitHub Pages** (username.github.io)
   - Free subdomain
   - Only for static sites
   - Not suitable for iAssess

**For production, always use a paid domain ($8-15/year is worth it).**

---

### Domain Checklist

Before going live:

- [ ] Domain purchased and registered
- [ ] Privacy protection enabled
- [ ] Auto-renewal enabled
- [ ] DNS A records configured
- [ ] DNS propagation verified (check with whatsmydns.net)
- [ ] `.env` file updated with domain URL
- [ ] SSL certificate installed (after DNS propagates)
- [ ] Website accessible via domain name
- [ ] Both `yourdomain.com` and `www.yourdomain.com` work

---

### Troubleshooting Domain Issues

#### Domain Not Resolving?

1. **Check DNS propagation:**

   - Visit https://www.whatsmydns.net/
   - Enter your domain
   - See if it shows your server IP globally

2. **Verify A records:**

   - Check DNS settings in registrar
   - Ensure IP address is correct
   - Wait longer (can take up to 48 hours)

3. **Clear DNS cache:**

   ```powershell
   # Windows
   ipconfig /flushdns
   ```

4. **Check server firewall:**
   - Ensure port 80 and 443 are open
   - Verify web server is running

#### Domain Points to Wrong IP?

1. Double-check A record value
2. Wait for DNS propagation
3. Clear local DNS cache

#### SSL Certificate Not Working?

- DNS must fully propagate first
- Wait 24-48 hours after DNS changes
- Verify domain points to correct IP
- Check certificate provider's requirements

---

## Option 2: Local VM Setup (For Testing/Development)

### If you want to test locally first:

1. **Install VirtualBox** (free) or **VMware Workstation**
2. **Download Ubuntu Server 22.04 LTS ISO**
3. **Create VM** with:
   - 4GB RAM
   - 2 CPU cores
   - 30GB disk space
   - Network: Bridged Adapter

---

## Option 3: Windows Server Hosting (For Windows Users)

### ⚠️ Important Considerations

**Pros:**

- ✅ Familiar Windows environment
- ✅ Easy GUI management
- ✅ Can use existing XAMPP setup
- ✅ Good for small-scale hosting

**Cons:**

- ❌ Higher resource usage than Linux
- ❌ More expensive (Windows Server license)
- ❌ Less common for PHP hosting (most tutorials are Linux-based)
- ❌ Security updates require more attention
- ❌ Generally slower performance than Linux

**Recommendation:** Use Windows hosting for development/testing or small internal networks. For production/public hosting, Linux is strongly recommended.

---

## Windows Server Setup Guide

### Prerequisites

- Windows Server 2019/2022 or Windows 10/11 Pro
- Administrator access
- At least 4GB RAM, 20GB free disk space

### 1. Install XAMPP (Easiest Method)

Since you're already using XAMPP, you can use it for hosting:

1. **Download XAMPP** (if not already installed)

   - Visit: https://www.apachefriends.org/
   - Download XAMPP for Windows with PHP 8.1+

2. **Install XAMPP**

   - Install to `C:\xampp\` (default location)
   - Make sure Apache and MySQL are selected

3. **Verify Installation**
   - Open XAMPP Control Panel
   - Start Apache and MySQL services
   - Test: http://localhost

### 2. Install PHP 8.1+ (If not using XAMPP)

**Option A: Using XAMPP (Recommended)**

- XAMPP includes PHP, Apache, and MySQL
- No additional installation needed

**Option B: Manual Installation**

1. Download PHP 8.1+ from https://windows.php.net/download/
2. Extract to `C:\php\`
3. Copy `php.ini-development` to `php.ini`
4. Enable required extensions in `php.ini`:
   ```ini
   extension=mysqli
   extension=mbstring
   extension=curl
   extension=gd
   extension=intl
   extension=openssl
   extension=zip
   ```
5. Add PHP to system PATH:
   - System Properties → Environment Variables
   - Add `C:\php` to PATH

### 3. Install MySQL (If not using XAMPP)

**Option A: Using XAMPP**

- MySQL is included in XAMPP

**Option B: Standalone MySQL**

1. Download MySQL Installer from https://dev.mysql.com/downloads/installer/
2. Install MySQL Server 8.0+
3. During installation, set root password
4. Create database:
   ```sql
   CREATE DATABASE iassess_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'iassess_user'@'localhost' IDENTIFIED BY 'your_password';
   GRANT ALL PRIVILEGES ON iassess_db.* TO 'iassess_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

### 4. Install Node.js

1. Download Node.js from https://nodejs.org/
2. Install Node.js 18.x LTS (includes npm)
3. Verify installation:
   ```powershell
   node -v
   npm -v
   ```

### 5. Install Composer

1. Download Composer-Setup.exe from https://getcomposer.org/download/
2. Run installer
3. Verify installation:
   ```powershell
   composer --version
   ```

### 6. Deploy Your Application

#### Step 1: Copy Files

Your files are already in `C:\xampp\htdocs\iassess\` - that's perfect!

#### Step 2: Install Dependencies

Open PowerShell or Command Prompt as Administrator:

```powershell
cd C:\xampp\htdocs\iassess

# Install PHP dependencies
composer install --no-dev --optimize-autoloader

# Install Node.js dependencies
npm install --production
```

#### Step 3: Configure Environment

1. Copy `env` file to `.env`:

   ```powershell
   copy env .env
   ```

2. Edit `.env` file (use Notepad++ or VS Code):

   ```env
   CI_ENVIRONMENT = production
   app.baseURL = 'http://your-server-ip/'
   # OR if you have a domain:
   # app.baseURL = 'https://yourdomain.com/'

   database.default.hostname = localhost
   database.default.database = iassess_db
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi

   # WebSocket configuration
   WS_PORT = 8082
   DB_HOST = localhost
   DB_USERNAME = root
   DB_PASSWORD =
   DB_DATABASE = iassess_db
   ```

#### Step 4: Import Database

Using XAMPP phpMyAdmin:

1. Open http://localhost/phpmyadmin
2. Create database `iassess_db` (if not exists)
3. Select `iassess_db`
4. Click "Import" tab
5. Choose `iassess_db.sql` file
6. Click "Go"

Or using command line:

```powershell
cd C:\xampp\htdocs\iassess
C:\xampp\mysql\bin\mysql.exe -u root -p iassess_db < iassess_db.sql
```

#### Step 5: Configure Apache (XAMPP)

Edit `C:\xampp\apache\conf\httpd.conf`:

1. Enable mod_rewrite (uncomment if commented):

   ```apache
   LoadModule rewrite_module modules/mod_rewrite.so
   ```

2. Find `<Directory "C:/xampp/htdocs">` and change:

   ```apache
   <Directory "C:/xampp/htdocs">
       Options Indexes FollowSymLinks
       AllowOverride All
       Require all granted
   </Directory>
   ```

3. Create virtual host (optional but recommended):

   Edit `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:

   ```apache
   <VirtualHost *:80>
       ServerName localhost
       DocumentRoot "C:/xampp/htdocs/iassess/public"

       <Directory "C:/xampp/htdocs/iassess/public">
           Options -Indexes +FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>

       ErrorLog "C:/xampp/apache/logs/iassess_error.log"
       CustomLog "C:/xampp/apache/logs/iassess_access.log" combined
   </VirtualHost>
   ```

4. Restart Apache from XAMPP Control Panel

#### Step 6: Set File Permissions

The `writable` folder needs write permissions:

1. Right-click `C:\xampp\htdocs\iassess\writable`
2. Properties → Security tab
3. Click "Edit"
4. Add "Everyone" or "IIS_IUSRS" with "Modify" permissions
5. Apply to all subfolders

### 7. Setup WebSocket Server as Windows Service

#### Option A: Using NSSM (Non-Sucking Service Manager) - Recommended

1. Download NSSM from https://nssm.cc/download
2. Extract to `C:\nssm\`
3. Open PowerShell as Administrator:
   ```powershell
   cd C:\nssm\win64
   .\nssm.exe install iassess-websocket
   ```
4. In the NSSM GUI:

   - **Path**: `C:\Program Files\nodejs\node.exe`
   - **Startup directory**: `C:\xampp\htdocs\iassess`
   - **Arguments**: `websocket-server.js`
   - Click "Install service"

5. Start the service:
   ```powershell
   .\nssm.exe start iassess-websocket
   ```

#### Option B: Using Task Scheduler (Simple but less reliable)

1. Open Task Scheduler
2. Create Basic Task
3. Name: "iAssess WebSocket"
4. Trigger: "When the computer starts"
5. Action: "Start a program"
   - Program: `C:\Program Files\nodejs\node.exe`
   - Arguments: `C:\xampp\htdocs\iassess\websocket-server.js`
   - Start in: `C:\xampp\htdocs\iassess`
6. Check "Run whether user is logged on or not"

#### Option C: Manual Start (For Testing)

Create `start-websocket.bat`:

```batch
@echo off
cd /d C:\xampp\htdocs\iassess
node websocket-server.js
pause
```

### 8. Configure Windows Firewall

1. Open Windows Defender Firewall
2. Click "Advanced settings"
3. Inbound Rules → New Rule
4. Port → TCP → Specific local ports: `80, 443, 8082`
5. Allow the connection
6. Apply to all profiles
7. Name: "iAssess Web Server"

### 9. Configure IIS (Alternative to Apache)

If you prefer IIS over Apache:

1. **Install IIS:**

   - Control Panel → Programs → Turn Windows features on/off
   - Enable: Internet Information Services
   - Enable: CGI, ISAPI Extensions, ISAPI Filters

2. **Install PHP Manager for IIS:**

   - Download from https://phpmanager.codeplex.com/
   - Install and configure PHP

3. **Configure Application:**

   - Open IIS Manager
   - Add new website
   - Physical path: `C:\xampp\htdocs\iassess\public`
   - Binding: Port 80

4. **Install URL Rewrite Module:**
   - Download from https://www.iis.net/downloads/microsoft/url-rewrite
   - Create `web.config` in `public` folder (CodeIgniter 4 provides this)

### 10. Access Your Application

- Local: http://localhost/
- Network: http://your-server-ip/
- If configured domain: http://yourdomain.com/

### 11. Setup SSL Certificate (Optional but Recommended)

**Option A: Self-Signed Certificate (For Testing)**

1. Open IIS Manager
2. Server Certificates → Create Self-Signed Certificate
3. Bind to your website on port 443

**Option B: Let's Encrypt (For Production)**

1. Install win-acme from https://www.win-acme.com/
2. Run and follow wizard to get free SSL certificate

---

## Windows-Specific Maintenance

### Start/Stop Services

```powershell
# Start Apache
net start Apache2.4

# Stop Apache
net stop Apache2.4

# Start MySQL
net start MySQL

# Stop MySQL
net stop MySQL

# Start WebSocket (if using NSSM)
net start iassess-websocket
```

### Check Service Status

```powershell
# Check if Apache is running
Get-Service Apache2.4

# Check if MySQL is running
Get-Service MySQL

# Check if WebSocket is running
Get-Service iassess-websocket
```

### View Logs

- Apache logs: `C:\xampp\apache\logs\`
- Application logs: `C:\xampp\htdocs\iassess\writable\logs\`
- WebSocket logs: Check Windows Event Viewer or NSSM logs

### Auto-Start Services

1. Open Services (services.msc)
2. Find "Apache2.4" → Properties → Startup type: Automatic
3. Find "MySQL" → Properties → Startup type: Automatic
4. Find "iassess-websocket" → Properties → Startup type: Automatic

---

## Windows Hosting Checklist

- [ ] XAMPP installed and running
- [ ] PHP 8.1+ with required extensions
- [ ] MySQL/MariaDB running
- [ ] Node.js installed
- [ ] Composer installed
- [ ] Dependencies installed (composer install, npm install)
- [ ] Environment file configured (.env)
- [ ] Database imported
- [ ] Apache configured (mod_rewrite enabled)
- [ ] File permissions set (writable folder)
- [ ] WebSocket server running as service
- [ ] Windows Firewall configured
- [ ] Services set to auto-start
- [ ] Test website access
- [ ] Test WebSocket connection

---

## Windows vs Linux Hosting Comparison

| Feature               | Windows                               | Linux (Ubuntu)                 |
| --------------------- | ------------------------------------- | ------------------------------ |
| **Ease of Setup**     | ⭐⭐⭐⭐⭐ (Easier for Windows users) | ⭐⭐⭐ (Requires command line) |
| **Performance**       | ⭐⭐⭐                                | ⭐⭐⭐⭐⭐ (Better)            |
| **Cost**              | ⭐⭐ (Windows Server license)         | ⭐⭐⭐⭐⭐ (Free)              |
| **Resource Usage**    | ⭐⭐⭐ (Higher)                       | ⭐⭐⭐⭐⭐ (Lower)             |
| **Security**          | ⭐⭐⭐                                | ⭐⭐⭐⭐⭐ (Better)            |
| **Community Support** | ⭐⭐⭐                                | ⭐⭐⭐⭐⭐ (More tutorials)    |
| **Production Ready**  | ⭐⭐⭐ (OK for small scale)           | ⭐⭐⭐⭐⭐ (Industry standard) |

**Final Recommendation:**

- **Development/Testing**: Windows is fine
- **Small Internal Network**: Windows works
- **Production/Public Hosting**: Use Linux (Ubuntu Server)

---

## Step-by-Step Server Setup (Ubuntu Server)

### 1. Initial Server Setup

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Create a non-root user (if needed)
sudo adduser iassess
sudo usermod -aG sudo iassess
```

### 2. Install PHP 8.1+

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

### 3. Install MySQL/MariaDB

```bash
# Install MySQL
sudo apt install -y mysql-server

# Secure MySQL installation
sudo mysql_secure_installation

# Create database and user
sudo mysql -u root -p
```

```sql
CREATE DATABASE iassess_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'iassess_user'@'localhost' IDENTIFIED BY 'your_strong_password_here';
GRANT ALL PRIVILEGES ON iassess_db.* TO 'iassess_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 4. Install Node.js 16+

```bash
# Install Node.js using NodeSource repository
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install -y nodejs

# Verify installation
node -v
npm -v
```

### 5. Install Composer

```bash
# Download and install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
sudo chmod +x /usr/local/bin/composer

# Verify installation
composer --version
```

### 6. Install Web Server (Choose One)

#### Option A: Apache

```bash
sudo apt install -y apache2
sudo a2enmod rewrite
sudo a2enmod headers
sudo systemctl restart apache2
```

#### Option B: Nginx (Recommended for better performance)

```bash
sudo apt install -y nginx
sudo systemctl start nginx
sudo systemctl enable nginx
```

---

## Deploying Your Application

### 1. Upload Files to Server

**Option A: Using SCP (from your Windows machine)**

```powershell
# Install WinSCP or use PowerShell
scp -r C:\xampp\htdocs\iassess user@your-server-ip:/var/www/
```

**Option B: Using Git (Recommended)**

```bash
# On server
cd /var/www
sudo git clone your-repository-url iassess
sudo chown -R www-data:www-data iassess
```

### 2. Install Dependencies

```bash
cd /var/www/iassess

# Install PHP dependencies
composer install --no-dev --optimize-autoloader

# Install Node.js dependencies
npm install --production
```

### 3. Configure Environment

```bash
# Copy environment file
cp env .env

# Edit .env file
nano .env
```

**Update these values in `.env`:**

```env
CI_ENVIRONMENT = production
app.baseURL = 'https://yourdomain.com/'

database.default.hostname = localhost
database.default.database = iassess_db
database.default.username = iassess_user
database.default.password = your_strong_password_here
database.default.DBDriver = MySQLi

# WebSocket configuration
WS_PORT = 8082
DB_HOST = localhost
DB_USERNAME = iassess_user
DB_PASSWORD = your_strong_password_here
DB_DATABASE = iassess_db
```

### 4. Set Permissions

```bash
# Set proper permissions
sudo chown -R www-data:www-data /var/www/iassess
sudo chmod -R 755 /var/www/iassess
sudo chmod -R 775 /var/www/iassess/writable
```

### 5. Import Database

```bash
# Import database
mysql -u iassess_user -p iassess_db < iassess_db.sql
```

### 6. Configure Web Server

#### For Apache:

Create `/etc/apache2/sites-available/iassess.conf`:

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

```bash
sudo a2ensite iassess.conf
sudo a2dissite 000-default.conf
sudo systemctl reload apache2
```

#### For Nginx:

Create `/etc/nginx/sites-available/iassess`:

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

```bash
sudo ln -s /etc/nginx/sites-available/iassess /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### 7. Setup WebSocket Server as Service

Create `/etc/systemd/system/iassess-websocket.service`:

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

```bash
sudo systemctl daemon-reload
sudo systemctl enable iassess-websocket
sudo systemctl start iassess-websocket
sudo systemctl status iassess-websocket
```

### 8. Setup SSL Certificate (Let's Encrypt)

```bash
# Install Certbot
sudo apt install -y certbot python3-certbot-nginx  # For Nginx
# OR
sudo apt install -y certbot python3-certbot-apache  # For Apache

# Get certificate
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
# OR
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com

# Auto-renewal is set up automatically
```

### 9. Configure Firewall

```bash
# Allow HTTP, HTTPS, and WebSocket port
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw allow 8082/tcp
sudo ufw enable
```

---

## Post-Deployment Checklist

- [ ] Database imported successfully
- [ ] Environment variables configured
- [ ] File permissions set correctly
- [ ] Web server configured and running
- [ ] WebSocket server running as service
- [ ] SSL certificate installed
- [ ] Firewall configured
- [ ] Test website access
- [ ] Test WebSocket connection
- [ ] Setup automated backups
- [ ] Configure log rotation
- [ ] Setup monitoring (optional)

---

## Maintenance Commands

```bash
# Check application status
sudo systemctl status iassess-websocket
sudo systemctl status apache2  # or nginx

# View logs
sudo tail -f /var/www/iassess/writable/logs/log-*.log
sudo journalctl -u iassess-websocket -f

# Restart services
sudo systemctl restart iassess-websocket
sudo systemctl restart apache2  # or nginx

# Update application
cd /var/www/iassess
git pull
composer install --no-dev --optimize-autoloader
npm install --production
sudo systemctl restart iassess-websocket
```

---

## Security Recommendations

1. **Keep system updated**: `sudo apt update && sudo apt upgrade`
2. **Use strong passwords** for database and user accounts
3. **Enable firewall** (UFW)
4. **Disable root SSH login** (edit `/etc/ssh/sshd_config`)
5. **Use SSH keys** instead of passwords
6. **Regular backups** of database and files
7. **Monitor logs** for suspicious activity
8. **Keep PHP and dependencies updated**

---

## Troubleshooting

### WebSocket not connecting?

- Check if port 8082 is open: `sudo ufw status`
- Check WebSocket service: `sudo systemctl status iassess-websocket`
- Check logs: `sudo journalctl -u iassess-websocket -n 50`

### Database connection errors?

- Verify credentials in `.env`
- Check MySQL is running: `sudo systemctl status mysql`
- Test connection: `mysql -u iassess_user -p iassess_db`

### Permission errors?

- Check ownership: `ls -la /var/www/iassess/writable`
- Fix permissions: `sudo chown -R www-data:www-data /var/www/iassess/writable`

---

## Need Help?

- Check CodeIgniter 4 documentation: https://codeigniter.com/user_guide/
- Ubuntu Server Guide: https://ubuntu.com/server/docs
- DigitalOcean Tutorials: https://www.digitalocean.com/community/tags/ubuntu
