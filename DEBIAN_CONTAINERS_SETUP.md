# Debian VPS Setup - Create Containers First

Follow these steps in order on your Debian VPS.

## Step 1: Install Docker & Docker Compose

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install dependencies
sudo apt install -y apt-transport-https ca-certificates curl gnupg lsb-release git

# Add Docker GPG key
curl -fsSL https://download.docker.com/linux/debian/gpg | sudo gpg --dearmor -o /usr/share/keyrings/docker-archive-keyring.gpg

# Add Docker repository
echo "deb [arch=amd64 signed-by=/usr/share/keyrings/docker-archive-keyring.gpg] https://download.docker.com/linux/debian $(lsb_release -cs) stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null

# Install Docker
sudo apt update
sudo apt install -y docker-ce docker-ce-cli containerd.io

# Install Docker Compose
sudo curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
sudo chmod +x /usr/local/bin/docker-compose

# Verify installation
docker --version
docker-compose --version
```

## Step 2: Start Docker Service

```bash
# Start Docker
sudo systemctl start docker

# Enable Docker to start on boot
sudo systemctl enable docker

# Add your user to docker group (optional, avoid sudo)
sudo usermod -aG docker $USER
newgrp docker

# Verify Docker is running
docker ps
```

## Step 3: Create Project Directories

```bash
# Create Docker projects directory
sudo mkdir -p /opt/docker
cd /opt/docker

# Set proper permissions
sudo chown $USER:$USER /opt/docker

# Create subdirectories
mkdir -p sdcgh-pharmacy/docker-compose/nginx
mkdir -p sdcgh-pharmacy/docker-compose/php
mkdir -p n8n/ssl

# Verify structure
tree /opt/docker
```

## Step 4: Deploy Pharmacy Container (sdcgh-pharmacy)

### Copy pharmacy files to server

On your local machine:
```bash
# Copy entire project to server
scp -r /path/to/sdcgh-pharmacy debian@149.56.102.250:/opt/docker/

# Or using rsync (better for large files)
rsync -avz /path/to/sdcgh-pharmacy/ debian@149.56.102.250:/opt/docker/sdcgh-pharmacy/
```

On your Debian server:
```bash
cd /opt/docker/sdcgh-pharmacy

# List files to verify copy
ls -la
```

### Start Pharmacy Containers

```bash
cd /opt/docker/sdcgh-pharmacy

# Pull required images
docker pull mysql:8.0
docker pull nginx:alpine
docker pull php:8.2-fpm

# Start containers
docker-compose up -d

# Check container status
docker-compose ps

# View logs
docker-compose logs -f app
```

**Expected output:**
```
CONTAINER ID   IMAGE          STATUS
xxxxx          php:8.2-fpm    Up 2 seconds   qpos-app
xxxxx          mysql:8.0      Up 2 seconds   qpos-db
xxxxx          nginx:alpine   Up 2 seconds   qpos-nginx
```

### Verify Pharmacy is Running

```bash
# Check if web server responds
curl http://localhost

# Check MySQL is running
docker exec qpos-db mysql -uroot -proot -e "SELECT VERSION();"

# View app logs
docker logs qpos-app
docker logs qpos-db
docker logs qpos-nginx
```

## Step 5: Deploy n8n Container (Separate)

### Create n8n docker-compose.yml

```bash
cd /opt/docker/n8n
```

Create the file `/opt/docker/n8n/docker-compose.yml`:

```yaml
version: "3.8"

services:
    n8n:
        image: n8n:latest
        container_name: n8n-app
        restart: unless-stopped
        ports:
            - "5678:5678"
        environment:
            - N8N_SECURE_COOKIE=false
            - DB_TYPE=mysqldb
            - DB_MYSQL_HOST=n8n-db
            - DB_MYSQL_PORT=3306
            - DB_MYSQL_DATABASE=n8n
            - DB_MYSQL_USER=n8n_user
            - DB_MYSQL_PASSWORD=n8n_secure_password
            - N8N_HOST=localhost
            - N8N_PORT=5678
            - N8N_PROTOCOL=http
            - NODE_ENV=production
        volumes:
            - n8n-data:/home/node/.n8n
        depends_on:
            - n8n-db
        networks:
            - n8n-network

    n8n-db:
        image: mysql:8.0
        container_name: n8n-db
        restart: unless-stopped
        environment:
            MYSQL_ROOT_PASSWORD: n8n_root_password
            MYSQL_DATABASE: n8n
            MYSQL_USER: n8n_user
            MYSQL_PASSWORD: n8n_secure_password
        ports:
            - "3307:3306"
        volumes:
            - n8n-db-data:/var/lib/mysql
        networks:
            - n8n-network
        healthcheck:
            test: ["CMD", "mysqladmin", "ping", "-h", "localhost"]
            timeout: 5s
            retries: 10

networks:
    n8n-network:
        driver: bridge

volumes:
    n8n-data:
    n8n-db-data:
```

### Create n8n nginx.conf

Create `/opt/docker/n8n/nginx.conf`:

```nginx
upstream n8n {
    server n8n-app:5678;
}

server {
    listen 80;
    server_name _;

    client_max_body_size 50M;

    location / {
        proxy_pass http://n8n;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "upgrade";
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_redirect off;
        proxy_connect_timeout 600s;
        proxy_send_timeout 600s;
        proxy_read_timeout 600s;
    }
}
```

### Start n8n Containers

```bash
cd /opt/docker/n8n

# Pull required images
docker pull n8n:latest
docker pull mysql:8.0

# Start containers
docker-compose up -d

# Check container status
docker-compose ps

# View logs
docker-compose logs -f n8n
```

**Expected output:**
```
CONTAINER ID   IMAGE          STATUS
xxxxx          n8n:latest     Up 5 seconds   n8n-app
xxxxx          mysql:8.0      Up 5 seconds   n8n-db
```

### Verify n8n is Running

```bash
# Check if n8n responds
curl http://localhost:5678

# Check n8n-db MySQL
docker exec n8n-db mysql -uroot -pn8n_root_password -e "SHOW DATABASES;"

# View n8n logs
docker logs -f n8n-app
docker logs -f n8n-db
```

## Step 6: Check Both Projects

```bash
# List all running containers
docker ps

# Should show 6 containers total:
# qpos-app, qpos-db, qpos-nginx (pharmacy)
# n8n-app, n8n-db (n8n)

# Check network isolation
docker network ls

# Should show:
# sdcgh-pharmacy_qpos-network
# n8n_n8n-network
```

## Step 7: Access Your Services

### Pharmacy App
```
URL: http://149.56.102.250
Ports: 80 (HTTP), 443 (HTTPS when configured)
Database Port: 3306 (MySQL)
```

### n8n App
```
URL: http://149.56.102.250:5678
Database Port: 3307 (MySQL)
```

## Initial Setup Commands

### Initialize Pharmacy Database

```bash
cd /opt/docker/sdcgh-pharmacy

# Run migrations
docker exec qpos-app php artisan migrate

# Seed database (optional)
docker exec qpos-app php artisan db:seed

# Check Laravel installation
docker exec qpos-app php artisan tinker
```

### Initialize n8n

First time accessing n8n, it will prompt you to create an admin user.

```bash
# Test n8n database
docker exec n8n-db mysql -uroot -pn8n_root_password n8n -e "SHOW TABLES;"
```

## Troubleshooting

### Container won't start

```bash
# Check logs for errors
docker-compose logs [service-name]

# Example:
cd /opt/docker/sdcgh-pharmacy
docker-compose logs app
docker-compose logs db
```

### Port already in use

```bash
# Check which service is using port
sudo lsof -i :80
sudo lsof -i :3306
sudo lsof -i :5678

# If port is in use, change in docker-compose.yml
ports:
    - "8080:80"  # External:Internal
```

### Network issues

```bash
# Test container network connectivity
docker exec qpos-app ping qpos-db
docker exec n8n-app ping n8n-db

# Inspect networks
docker network inspect sdcgh-pharmacy_qpos-network
docker network inspect n8n_n8n-network
```

### Database connection failed

```bash
# Check if MySQL is running
docker ps | grep mysql

# Check MySQL logs
docker logs qpos-db
docker logs n8n-db

# Test MySQL from inside container
docker exec qpos-db mysql -uroot -proot -e "SELECT 1"
```

## Backup Your Setup

```bash
# Create backups folder
mkdir -p /opt/docker/backups

# Backup pharmacy database
docker exec qpos-db mysqldump -uroot -proot qpos > /opt/docker/backups/qpos-$(date +%Y%m%d).sql

# Backup n8n database
docker exec n8n-db mysqldump -uroot -pn8n_root_password n8n > /opt/docker/backups/n8n-$(date +%Y%m%d).sql

# Backup docker-compose files
tar -czf /opt/docker/backups/config-$(date +%Y%m%d).tar.gz \
    /opt/docker/sdcgh-pharmacy/docker-compose.yml \
    /opt/docker/n8n/docker-compose.yml
```

## Next Steps

1. ✅ Install Docker & Docker Compose
2. ✅ Create directory structure
3. ✅ Deploy pharmacy containers
4. ✅ Deploy n8n containers
5. Configure SSL/TLS certificates
6. Set up domain names (DNS)
7. Configure firewall rules
8. Set up monitoring & logs

---

## Quick Reference Commands

```bash
# Pharmacy operations
cd /opt/docker/sdcgh-pharmacy
docker-compose up -d          # Start
docker-compose down           # Stop
docker-compose logs -f app    # View logs
docker-compose ps             # Status

# n8n operations
cd /opt/docker/n8n
docker-compose up -d          # Start
docker-compose down           # Stop
docker-compose logs -f n8n    # View logs
docker-compose ps             # Status

# View all containers
docker ps -a

# View all networks
docker network ls

# Check disk usage
docker system df

# Clean up (careful!)
docker system prune
```

---

For SSL/TLS setup, see next guide: **DEBIAN_SSL_SETUP.md**
