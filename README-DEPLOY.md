# SnipVault — AWS EC2 Deployment Guide

## Requirements
- Amazon EC2 instance (Ubuntu 22.04 LTS recommended)
- EC2 instance type: t2.micro or larger
- Security Group with ports **22** (SSH) and **80** (HTTP) open
- A GitHub repo OR direct SCP to upload files

---

## Quick Deploy (Automated)

### 1. Launch EC2 Instance
1. Go to **EC2 Dashboard → Launch Instance**
2. Choose **Ubuntu Server 22.04 LTS (64-bit)**
3. Select **t2.micro** (free tier eligible)
4. Create/select a Key Pair (`.pem` file)
5. In **Security Group**, add inbound rules:
   - SSH → port 22 (from My IP)
   - HTTP → port 80 (from Anywhere `0.0.0.0/0`)
6. Launch the instance

### 2. Connect via SSH
```bash
chmod 400 your-key.pem
ssh -i your-key.pem ubuntu@<YOUR_EC2_PUBLIC_IP>
```

### 3. Upload the project files
**Option A — via SCP:**
```bash
# From your LOCAL machine:
scp -i your-key.pem -r /home/mukum/Desktop/Snippet-manager ubuntu@<EC2_IP>:/home/ubuntu/
```

**Option B — via GitHub:**
```bash
# On the EC2 server:
sudo apt-get install git -y
git clone https://github.com/YOUR_USERNAME/snippet-manager.git /home/ubuntu/Snippet-manager
```

### 4. Run the setup script
```bash
cd /home/ubuntu/Snippet-manager
chmod +x deploy-setup.sh
sudo ./deploy-setup.sh
```

The script will automatically:
- Install Apache, PHP 8.1, and MariaDB
- Create the database and a dedicated DB user
- Copy files to `/var/www/html/snippetvault`
- Configure Apache VirtualHost with environment variables
- Import the database schema
- Print your DB credentials at the end

### 5. Fix the database.sql (if needed)
The original `database.sql` has some non-SQL lines. Run this on the EC2 server to import manually:

```sql
-- Connect to MySQL:
sudo mysql -u root

CREATE DATABASE snippet_manager CHARACTER SET utf8mb4;
USE snippet_manager;

CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100),
  email VARCHAR(100),
  password VARCHAR(255),
  role ENUM('user','admin') DEFAULT 'user',
  avatar VARCHAR(255) DEFAULT 'avatar.png',
  bio TEXT
);

CREATE TABLE snippets (
  snippet_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  title VARCHAR(255),
  code TEXT,
  language VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id)
);

CREATE TABLE tags (
  tag_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50)
);

CREATE TABLE snippet_tags (
  snippet_id INT,
  tag_id INT,
  FOREIGN KEY (snippet_id) REFERENCES snippets(snippet_id),
  FOREIGN KEY (tag_id) REFERENCES tags(tag_id)
);

-- Create your first admin user (replace with real values):
INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$CHANGE_THIS_TO_BCRYPT_HASH', 'admin');
```

### 6. Create the first admin user
To generate a bcrypt hash for your admin password, run on the server:
```bash
php -r "echo password_hash('YourPassword123', PASSWORD_DEFAULT) . PHP_EOL;"
```
Copy the output and use it in the INSERT above.

---

## Environment Variables
The app reads database credentials from Apache env vars (set automatically by `deploy-setup.sh`). To change them manually, edit:
```
/etc/apache2/sites-available/snippetvault.conf
```
Find and update the `SetEnv` lines:
```apache
SetEnv DB_HOST localhost
SetEnv DB_USER snippetvault
SetEnv DB_PASS your_password_here
SetEnv DB_NAME snippet_manager
```
Then reload Apache:
```bash
sudo systemctl reload apache2
```

---

## Accessing the App
Visit `http://<YOUR_EC2_PUBLIC_IP>` in your browser.

---

## Troubleshooting

| Problem | Fix |
|---|---|
| *Forbidden 403* | `sudo chown -R www-data:www-data /var/www/html/snippetvault` |
| *Database error* | Check env vars in Apache conf; verify MariaDB is running |
| *Images not uploading* | `sudo chmod 775 /var/www/html/snippetvault/image` |
| *PHP not executing* | `sudo a2enmod php8.1 && sudo systemctl restart apache2` |
| *.htaccess not working* | `sudo a2enmod rewrite && sudo systemctl reload apache2` |
| *Can't reach site* | Check EC2 Security Group — port 80 must be open |

---

> **Security Note:** Never commit real passwords to GitHub. The `config.php` now reads from environment variables — keep your DB password only in the Apache VirtualHost config on the server.
