# OVH Cloud Staging Deployment Guide - sdcgh-pharmacy

**Target**: OVH Debian VPS | **Environment**: Staging | **Date**: 2026-08-10

---

## Phase 1: OVH VPS Setup (Initial Access)

### Step 1.1: SSH Access
```bash
# Connect to your OVH VPS
ssh root@your-ovh-ip-address

# Update system
apt update && apt upgrade -y
```

### Step 1.2: Install Docker & Docker Compose
```bash
# Add Docker repository
apt install -y apt-transport-https ca-certificates curl gnupg lsb-release git

curl -fsSL https://download.docker.com/linux/debian/gpg | gpg --dearmor -o /usr/share/keyrings/docker-archive-keyring.gpg

echo "deb [arch=amd64 signed-by=/usr/share/keyrings/docker-archive-keyring.gpg] https://download.docker.com/linux/debian $(lsb_release -cs) stable" | tee /etc/apt/sources.list.d/docker.list > /dev/null

# Install Docker
apt update
apt install -y docker-ce docker-ce-cli containerd.io

# Install Docker Compose
curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
chmod +x /usr/local/bin/docker-compose

# Verify installation
docker --version && docker-compose --version

# Start Docker service
systemctl start docker
systemctl enable docker
```

### Step 1.3: Create Directory Structure
```bash
# Create directories for projects
mkdir -p /opt/docker/sdcgh-pharmacy
mkdir -p /opt/docker/n8n/ssl
cd /opt/docker

# Verify
ls -la
```

---

## Phase 2: Transfer Project Files

### Step 2.1: From Local Machine to OVH VPS

**Option A: Using rsync (Recommended)**
```bash
# Run from your LOCAL machine (Windows PowerShell or Git Bash):
rsync -avz --exclude='node_modules' --exclude='vendor' --exclude='storage/logs/*' C:\laragon\www\sdcgh-pharmacy\ root@your-ovh-ip:/opt/docker/sdcgh-pharmacy/
```

**Option B: Using SCP**
```bash
scp -r C:\laragon\www\sdcgh-pharmacy\ root@your-ovh-ip:/opt/docker/sdcgh-pharmacy/
```

### Step 2.2: Verify Transfer
```bash
# On OVH server, verify files
cd /opt/docker/sdcgh-pharmacy
ls -la
ls -la docker-compose.yml Dockerfile .env
```

---

## Phase 3: Environment Configuration

### Step 3.1: Create Staging .env File

**On OVH server:**
```bash
cd /opt/docker/sdcgh-pharmacy
cp .env.example .env  # or create new if none exists
```

**Edit `.env` file with staging values:**
```bash
nano .env
```

**Update these critical values:**
```env
APP_NAME="SDCGH Pharmacy"
APP_ENV=staging
APP_DEBUG=false
APP_URL=https://pharmacy-staging.your-domain.com

# Database
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=sdcgh_pharmacy_staging
DB_USERNAME=pharmacy_user
DB_PASSWORD=CHANGE_ME_SECURE_PASSWORD_123

# Cache & Session
CACHE_DRIVER=redis
SESSION_DRIVER=redis

# Mail Configuration (update as needed)
MAIL_MAILER=smtp
MAIL_HOST=smtp.your-email-provider.com
MAIL_PORT=587
MAIL_USERNAME=your-email@domain.com
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@pharmacy-staging.com
MAIL_FROM_NAME="SDCGH Pharmacy Staging"

# App Timezone
APP_TIMEZONE=Asia/Singapore

# CORS (for React frontend)
CORS_ALLOWED_ORIGINS=https://pharmacy-staging.your-domain.com

# N8N Integration
N8N_API_URL=https://n8n-staging.your-domain.com
N8N_API_KEY=your-n8n-webhook-key

# Optional: Sentry/Logging
SENTRY_LARAVEL_DSN=https://your-sentry-project@sentry.io/xxx
```

**Save file:**
```
Ctrl+X → Y → Enter
```

### Step 3.2: Update docker-compose.yml for Staging

```bash
nano docker-compose.yml
```

**Replace with staging-optimized configuration:**

```yaml
version: "3.8"

services:
    app:
        build:
            context: .
            dockerfile: Dockerfile
        image: sdcgh-pharmacy-staging
        container_name: sdcgh-pharmacy-staging-app
        restart: unless-stopped
        working_dir: /var/www
        volumes:
            - .:/var/www
            - ./docker-compose/php/local.ini:/usr/local/etc/php/conf.d/local.ini
            - storage:/var/www/storage
        networks:
            - sdcgh-pharmacy-staging-network
        depends_on:
            - db
        environment:
            SERVICE_NAME: app
            SERVICE_TAGS: staging
            APP_ENV: staging
        healthcheck:
            test: ["CMD", "curl", "-f", "http://localhost/api/health"]
            interval: 30s
            timeout: 10s
            retries: 3
            start_period: 40s

    db:
        image: mysql:8.0
        container_name: sdcgh-pharmacy-staging-db
        restart: unless-stopped
        environment:
            MYSQL_ROOT_PASSWORD: root_staging_change_me
            MYSQL_DATABASE: sdcgh_pharmacy_staging
            MYSQL_USER: pharmacy_user
            MYSQL_PASSWORD: CHANGE_ME_SECURE_PASSWORD_123
        ports:
            - "3306:3306"
        volumes:
            - db-data:/var/lib/mysql
        networks:
            - sdcgh-pharmacy-staging-network
        healthcheck:
            test: ["CMD", "mysqladmin", "ping", "-h", "localhost"]
            interval: 10s
            timeout: 5s
            retries: 5

    nginx:
        image: nginx:alpine
        container_name: sdcgh-pharmacy-staging-nginx
        restart: unless-stopped
        ports:
            - "80:80"
            - "443:443"
        volumes:
            - .:/var/www:cached
            - ./docker-compose/nginx:/etc/nginx/conf.d
            - /opt/docker/ssl:/etc/nginx/ssl
        depends_on:
            - app
        networks:
            - sdcgh-pharmacy-staging-network
        healthcheck:
            test: ["CMD", "wget", "--quiet", "--tries=1", "--spider", "http://localhost"]
            interval: 30s
            timeout: 10s
            retries: 3

networks:
    sdcgh-pharmacy-staging-network:
        driver: bridge

volumes:
    db-data:
    storage:
```

---

## Phase 4: Laravel Application Preparation

### Step 4.1: Generate App Key
```bash
cd /opt/docker/sdcgh-pharmacy
docker-compose exec app php artisan key:generate
```

### Step 4.2: Build Frontend Assets
```bash
docker-compose exec app npm install
docker-compose exec app npm run build
```

### Step 4.3: Database Migration
```bash
docker-compose exec app php artisan migrate:fresh --seed
```

---

## Phase 5: Start Containers

### Step 5.1: Build & Start
```bash
cd /opt/docker/sdcgh-pharmacy

# Build images
docker-compose build

# Start services
docker-compose up -d

# Verify all services
docker-compose ps
```

**Expected output:**
```
CONTAINER ID   IMAGE                            STATUS              PORTS
xxxxx          sdcgh-pharmacy-staging-app       Up (healthy)        
xxxxx          sdcgh-pharmacy-staging-db        Up (healthy)        3306->3306/tcp
xxxxx          sdcgh-pharmacy-staging-nginx     Up (healthy)        0.0.0.0:80->80/tcp, 0.0.0.0:443->443/tcp
```

### Step 5.2: Check Logs
```bash
# View all logs
docker-compose logs -f

# View specific service
docker-compose logs -f app
```

---

## Phase 6: Domain & SSL Configuration

### Step 6.1: DNS Configuration (OVH Control Panel)
1. Go to OVH Control Panel → DNS Zone
2. Add A record:
   - **Domain**: `pharmacy-staging.your-domain.com`
   - **Points to**: Your OVH VPS IP address

### Step 6.2: SSL Certificate (Let's Encrypt)

```bash
# Install Certbot
apt install -y certbot python3-certbot-nginx

# Generate certificate
certbot certonly --standalone -d pharmacy-staging.your-domain.com

# Verify certificate
ls -la /etc/letsencrypt/live/pharmacy-staging.your-domain.com/
```

### Step 6.3: Update Nginx Configuration

**Create/Update SSL config:**
```bash
cat > /opt/docker/sdcgh-pharmacy/docker-compose/nginx/ssl.conf << 'EOF'
server {
    listen 80;
    server_name pharmacy-staging.your-domain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name pharmacy-staging.your-domain.com;

    ssl_certificate /etc/nginx/ssl/pharmacy-staging.your-domain.com/fullchain.pem;
    ssl_certificate_key /etc/nginx/ssl/pharmacy-staging.your-domain.com/privkey.pem;

    root /var/www/public;
    index index.php index.html index.htm;

    location ~ \.php$ {
        try_files $uri =404;
        fastcgi_pass app:9000;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
}
EOF
```

**Mount SSL certificates in docker-compose.yml:**
```bash
# Copy certificates
cp -r /etc/letsencrypt/live/pharmacy-staging.your-domain.com/ /opt/docker/ssl/

# Permissions
chmod -R 755 /opt/docker/ssl/
```

**Restart Nginx:**
```bash
docker-compose down
docker-compose up -d
```

---

## Phase 7: Verification & Testing

### Step 7.1: Health Checks
```bash
# Test HTTP redirect to HTTPS
curl -I http://pharmacy-staging.your-domain.com

# Test HTTPS
curl -I https://pharmacy-staging.your-domain.com

# Test Laravel API
curl https://pharmacy-staging.your-domain.com/api/health

# Test database connection
docker-compose exec app php artisan tinker
>>> DB::connection()->getPDO()
```

### Step 7.2: View Logs
```bash
# Application logs
docker-compose logs app

# Database logs
docker-compose logs db

# Nginx logs
docker-compose logs nginx
```

---

## Phase 8: N8N Automation (Optional - Separate)

If deploying N8N, see `N8N_DEPLOYMENT_GUIDE.md` for separate setup instructions.

---

## Maintenance Commands

### Restart Services
```bash
cd /opt/docker/sdcgh-pharmacy
docker-compose restart
```

### View Live Logs
```bash
docker-compose logs -f app --tail=100
```

### Database Backup
```bash
docker-compose exec db mysqldump -uroot -proot_staging_change_me sdcgh_pharmacy_staging > backup-$(date +%Y%m%d-%H%M%S).sql
```

### Database Restore
```bash
docker-compose exec db mysql -uroot -proot_staging_change_me sdcgh_pharmacy_staging < backup-2026-08-10-120000.sql
```

### Clear Cache
```bash
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
```

### Run Migrations
```bash
docker-compose exec app php artisan migrate
```

---

## Troubleshooting

### Container won't start
```bash
# Check logs
docker-compose logs app

# Rebuild
docker-compose down
docker-compose build --no-cache
docker-compose up -d
```

### Database connection error
```bash
# Verify container is running
docker-compose ps

# Check database health
docker-compose exec db mysql -uroot -proot_staging_change_me -e "SELECT 1"
```

### Permission denied errors
```bash
# Fix permissions
sudo chown -R www-data:www-data /opt/docker/sdcgh-pharmacy/storage
sudo chmod -R 775 /opt/docker/sdcgh-pharmacy/storage
```

### SSL certificate issues
```bash
# Verify certificate
openssl x509 -in /etc/letsencrypt/live/pharmacy-staging.your-domain.com/fullchain.pem -text -noout

# Renew certificate
certbot renew --force-renewal
```

---

## Security Checklist

- [ ] Change all default passwords in `.env`
- [ ] Set `APP_DEBUG=false` in production
- [ ] Configure firewall (iptables/UFW)
- [ ] Enable SSL/TLS
- [ ] Set up automated backups
- [ ] Configure monitoring & alerts
- [ ] Review Laravel security headers
- [ ] Set up rate limiting
- [ ] Enable CORS properly
- [ ] Review N8N webhook security

---

## Support & References

- [Laravel Deployment](https://laravel.com/docs/deployment)
- [Docker Compose Documentation](https://docs.docker.com/compose/)
- [Let's Encrypt Certbot](https://certbot.eff.org/)
- [Nginx Configuration](https://nginx.org/en/docs/)
- [OVH VPS Documentation](https://docs.ovh.com/)

---

**Deployment Status**: Ready for execution  
**Last Updated**: 2026-08-10  
**Environment**: Staging  
**Target**: OVH Cloud
