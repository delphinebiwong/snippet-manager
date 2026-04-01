#!/bin/bash
# ─────────────────────────────────────────────────────────────────
# SnipVault — EC2 First-Time Setup Script
# Target OS: Ubuntu 22.04 LTS
# Usage:  chmod +x deploy-setup.sh && sudo ./deploy-setup.sh
# ─────────────────────────────────────────────────────────────────
set -e

APP_DIR="/var/www/html/snippetvault"
DB_NAME="snippet_manager"
DB_USER="snippetvault"
DB_PASS="ChangeMe_$(openssl rand -hex 6)"

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "  SnipVault — EC2 Deployment Setup"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

# 1. Update packages
echo "[1/8] Updating system packages…"
apt-get update -y && apt-get upgrade -y

# 2. Install Apache
echo "[2/8] Installing Apache…"
apt-get install -y apache2
a2enmod rewrite headers expires deflate
systemctl enable apache2
systemctl start apache2

# 3. Install PHP
echo "[3/8] Installing PHP 8.1 + extensions…"
apt-get install -y php8.1 php8.1-mysql php8.1-mbstring php8.1-xml php8.1-curl libapache2-mod-php8.1

# 4. Install MySQL/MariaDB
echo "[4/8] Installing MariaDB…"
apt-get install -y mariadb-server
systemctl enable mariadb
systemctl start mariadb

# 5. Create database + user
echo "[5/8] Setting up database…"
mysql -u root <<EOSQL
CREATE DATABASE IF NOT EXISTS ${DB_NAME} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';
GRANT ALL PRIVILEGES ON ${DB_NAME}.* TO '${DB_USER}'@'localhost';
FLUSH PRIVILEGES;
EOSQL

# 6. Set up app directory
echo "[6/8] Setting up app directory…"
mkdir -p "${APP_DIR}/image"
cp -r ./* "${APP_DIR}/"
chown -R www-data:www-data "${APP_DIR}"
chmod -R 755 "${APP_DIR}"
chmod -R 775 "${APP_DIR}/image"

# 7. Configure Apache VirtualHost
echo "[7/8] Configuring Apache VirtualHost…"
PUBLIC_IP=$(curl -s http://checkip.amazonaws.com || echo "YOUR_EC2_IP")

cat > /etc/apache2/sites-available/snippetvault.conf <<VHOST
<VirtualHost *:80>
    ServerName ${PUBLIC_IP}
    DocumentRoot ${APP_DIR}

    SetEnv DB_HOST localhost
    SetEnv DB_USER ${DB_USER}
    SetEnv DB_PASS ${DB_PASS}
    SetEnv DB_NAME ${DB_NAME}

    <Directory ${APP_DIR}>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog \${APACHE_LOG_DIR}/snippetvault_error.log
    CustomLog \${APACHE_LOG_DIR}/snippetvault_access.log combined
</VirtualHost>
VHOST

a2dissite 000-default.conf 2>/dev/null || true
a2ensite snippetvault.conf
systemctl reload apache2

# 8. Import database schema
echo "[8/8] Importing database schema…"
mysql -u root ${DB_NAME} < "${APP_DIR}/database.sql" 2>/dev/null || echo "  ⚠ Import skipped — check database.sql syntax"

echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "  ✓ Setup complete!"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "  DB User:     ${DB_USER}"
echo "  DB Password: ${DB_PASS}  ← SAVE THIS!"
echo "  App URL:     http://${PUBLIC_IP}"
echo ""
echo "  IMPORTANT: Open port 80 in your EC2 Security Group."
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
