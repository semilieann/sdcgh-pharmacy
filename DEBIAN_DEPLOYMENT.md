# Debian Docker Deployment - Separate Projects Guide

Deploy **sdcgh-pharmacy** and **n8n** as completely independent projects on OVH Debian VPS.

## Prerequisites

```bash
# SSH into your Debian server
ssh root@your-vps-ip

# Install Docker & Docker Compose
apt update && apt install -y docker.io docker-compose git

# Start Docker service
systemctl start docker
systemctl enable docker

# Create Docker directory structure
mkdir -p /opt/docker
cd /opt/docker
```

## Project 1: sdcgh-pharmacy

### Setup

```bash
# Clone or copy your pharmacy project
cd /opt/docker
git clone your-repo-url sdcgh-pharmacy
# OR
cp -r /path/to/sdcgh-pharmacy /opt/docker/

cd sdcgh-pharmacy
```

### Deploy

```bash
# Start the pharmacy app
docker-compose up -d

# Check status
docker-compose ps

# View logs
docker-compose logs -f app
```

**Pharmacy will be available at:**
- Local: `http://localhost` or `http://your-vps-ip`
- Custom domain: Configure DNS + Nginx

---

## Project 2: n8n (Separate)

### Setup

```bash
cd /opt/docker
mkdir -p n8n/ssl
cd n8n
```

### Create docker-compose.yml

```bash
# Copy the n8n docker-compose.yml from the separate project
# OR create new one:
```

Create `/opt/docker/n8n/docker-compose.yml`:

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
            - DB_MYSQL_PASSWORD=n8n_password_change_me
            - N8N_HOST=n8n.yourdomain.com
            - N8N_PORT=5678
            - N8N_PROTOCOL=https
            - NODE_ENV=production
            - WEBHOOK_TUNNEL_URL=https://n8n.yourdomain.com/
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
            MYSQL_ROOT_PASSWORD: root_password_change_me
            MYSQL_DATABASE: n8n
            MYSQL_USER: n8n_user
            MYSQL_PASSWORD: n8n_password_change_me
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

    n8n-nginx:
        image: nginx:alpine
        container_name: n8n-nginx
        restart: unless-stopped
        ports:
            - "8080:80"
            - "8443:443"
        volumes:
            - ./nginx.conf:/etc/nginx/conf.d/default.conf:ro
            - ./ssl:/etc/nginx/ssl:ro
        depends_on:
            - n8n
        networks:
            - n8n-network

networks:
    n8n-network:
        driver: bridge

volumes:
    n8n-data:
    n8n-db-data:
```

### Create nginx.conf

Create `/opt/docker/n8n/nginx.conf`:

```nginx
upstream n8n {
    server n8n-app:5678;
}

# HTTP to HTTPS redirect
server {
    listen 80;
    server_name n8n.yourdomain.com;
    return 301 https://$server_name$request_uri;
}

# HTTPS Server
server {
    listen 443 ssl http2;
    server_name n8n.yourdomain.com;

    ssl_certificate /etc/nginx/ssl/fullchain.pem;
    ssl_certificate_key /etc/nginx/ssl/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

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

### Add SSL Certificates

```bash
# Using Let's Encrypt (Certbot)
apt install -y certbot python3-certbot-nginx

# Generate certificate
certbot certonly --standalone -d n8n.yourdomain.com

# Copy to n8n/ssl/
sudo cp /etc/letsencrypt/live/n8n.yourdomain.com/fullchain.pem /opt/docker/n8n/ssl/
sudo cp /etc/letsencrypt/live/n8n.yourdomain.com/privkey.pem /opt/docker/n8n/ssl/
sudo chown 1000:1000 /opt/docker/n8n/ssl/*
sudo chmod 600 /opt/docker/n8n/ssl/*
```

### Deploy n8n

```bash
cd /opt/docker/n8n
docker-compose up -d

# Check status
docker-compose ps

# View logs
docker-compose logs -f n8n
```

**n8n will be available at:**
- Local: `http://localhost:5678`
- Remote: `https://n8n.yourdomain.com` (with SSL)

---

## Managing Both Projects

### Check All Containers

```bash
docker ps -a

# Or check individually:
cd /opt/docker/sdcgh-pharmacy && docker-compose ps
cd /opt/docker/n8n && docker-compose ps
```

### View Logs

```bash
# Pharmacy logs
cd /opt/docker/sdcgh-pharmacy
docker-compose logs -f

# n8n logs
cd /opt/docker/n8n
docker-compose logs -f n8n
```

### Start/Stop Projects

```bash
# Start both
cd /opt/docker/sdcgh-pharmacy && docker-compose up -d
cd /opt/docker/n8n && docker-compose up -d

# Stop both
cd /opt/docker/sdcgh-pharmacy && docker-compose down
cd /opt/docker/n8n && docker-compose down

# Stop only n8n
cd /opt/docker/n8n && docker-compose down
```

### Update Images

```bash
# Pharmacy
cd /opt/docker/sdcgh-pharmacy
docker-compose pull
docker-compose up -d

# n8n
cd /opt/docker/n8n
docker-compose pull
docker-compose up -d
```

---

## Network Isolation

Each project has its own Docker network and database:

| Project | Network | Database | Port |
|---------|---------|----------|------|
| sdcgh-pharmacy | qpos-network | MySQL 3306 | 80/443 |
| n8n | n8n-network | MySQL 3307 | 8080/8443 |

They **cannot communicate** unless explicitly configured.

---

## Reverse Proxy (Optional)

If you want to access both via subdomains through a shared Nginx:

Create `/opt/docker/nginx/docker-compose.yml`:

```yaml
version: "3.8"

services:
    main-nginx:
        image: nginx:alpine
        container_name: main-nginx
        restart: unless-stopped
        ports:
            - "80:80"
            - "443:443"
        volumes:
            - ./nginx.conf:/etc/nginx/conf.d/default.conf:ro
            - ./ssl:/etc/nginx/ssl:ro
        networks:
            - main-network

networks:
    main-network:
        driver: bridge
```

Then configure Nginx to proxy to both projects.

---

## Backups

### Pharmacy Database

```bash
cd /opt/docker/sdcgh-pharmacy
docker exec qpos-db mysqldump -uroot -proot qpos > qpos-backup.sql
tar -czf qpos-backup-$(date +%Y%m%d).tar.gz qpos-backup.sql
```

### n8n Database

```bash
cd /opt/docker/n8n
docker exec n8n-db mysqldump -uroot -proot_password_change_me n8n > n8n-backup.sql
tar -czf n8n-backup-$(date +%Y%m%d).tar.gz n8n-backup.sql
```

### Scheduled Backups

```bash
# Add to crontab for daily backups at 2 AM
0 2 * * * cd /opt/docker/sdcgh-pharmacy && docker exec qpos-db mysqldump -uroot -proot qpos | gzip > backup-$(date +\%Y\%m\%d).sql.gz
0 3 * * * cd /opt/docker/n8n && docker exec n8n-db mysqldump -uroot -proot_password_change_me n8n | gzip > backup-$(date +\%Y\%m\%d).sql.gz
```

---

## Security Checklist

- [ ] Change all default passwords in both docker-compose files
- [ ] Enable SSL/TLS for n8n
- [ ] Configure firewall rules
- [ ] Set up monitoring/logging
- [ ] Regular backups
- [ ] Update Docker images monthly

---

## Troubleshooting

### Port conflicts

If port already in use:
- Pharmacy: Change port in docker-compose.yml
- n8n: Using 8080/8443 by default (nginx container ports)

### Database won't start

```bash
# Check logs
docker logs n8n-db

# Check disk space
df -h

# Check permissions
ls -la /opt/docker/n8n/ssl/
```

### SSL certificate issues

```bash
# Renew certificate
certbot renew --force-renewal

# Copy updated cert
sudo cp /etc/letsencrypt/live/n8n.yourdomain.com/fullchain.pem /opt/docker/n8n/ssl/

# Restart nginx
cd /opt/docker/n8n && docker-compose restart n8n-nginx
```

---

## Resources

- Docker Docs: https://docs.docker.com/
- Docker Compose: https://docs.docker.com/compose/
- n8n Docs: https://docs.n8n.io/
- Laravel Docs: https://laravel.com/docs/
