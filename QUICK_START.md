# Quick Start - Copy & Paste Commands

Use this on your Debian server. Run commands in order.

## 1. Install Docker (5 minutes)

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y apt-transport-https ca-certificates curl gnupg lsb-release git
curl -fsSL https://download.docker.com/linux/debian/gpg | sudo gpg --dearmor -o /usr/share/keyrings/docker-archive-keyring.gpg
echo "deb [arch=amd64 signed-by=/usr/share/keyrings/docker-archive-keyring.gpg] https://download.docker.com/linux/debian $(lsb_release -cs) stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null
sudo apt update
sudo apt install -y docker-ce docker-ce-cli containerd.io
sudo curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
sudo chmod +x /usr/local/bin/docker-compose
docker --version && docker-compose --version
```

## 2. Create Directories

```bash
sudo mkdir -p /opt/docker/{sdcgh-pharmacy/{docker-compose/nginx,docker-compose/php},n8n/ssl}
sudo chown $USER:$USER /opt/docker
cd /opt/docker
ls -la
```

## 3. Copy Pharmacy Project

**On your LOCAL machine:**
```bash
rsync -avz C:\laragon\www\sdcgh-pharmacy\ debian@149.56.102.250:/opt/docker/sdcgh-pharmacy/
```

**On Debian server, verify:**
```bash
cd /opt/docker/sdcgh-pharmacy
ls -la docker-compose.yml
```

## 4. Start Pharmacy Containers

```bash
cd /opt/docker/sdcgh-pharmacy
docker-compose up -d
docker-compose ps
```

**Should show 3 containers running:**
- qpos-app
- qpos-db
- qpos-nginx

## 5. Verify Pharmacy Works

```bash
curl http://localhost
docker logs qpos-app
```

## 6. Create n8n docker-compose.yml

```bash
cd /opt/docker/n8n
cat > docker-compose.yml << 'EOF'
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
EOF
```

## 7. Create n8n nginx.conf

```bash
cat > /opt/docker/n8n/nginx.conf << 'EOF'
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
EOF
```

## 8. Start n8n Containers

```bash
cd /opt/docker/n8n
docker-compose up -d
docker-compose ps
```

**Should show 2 containers running:**
- n8n-app
- n8n-db

## 9. Verify Everything Works

```bash
# Check all containers
docker ps

# Pharmacy
curl http://localhost

# n8n
curl http://localhost:5678

# Pharmacy database
docker exec qpos-db mysql -uroot -proot -e "SELECT VERSION();"

# n8n database
docker exec n8n-db mysql -uroot -pn8n_root_password -e "SELECT VERSION();"
```

## 10. Access Your Services

**In your browser:**

Pharmacy App: `http://149.56.102.250`
n8n App: `http://149.56.102.250:5678`

---

## All Done! 🎉

Your setup is complete. Both projects are running:

| Service | URL | Port |
|---------|-----|------|
| Pharmacy Web | http://149.56.102.250 | 80 |
| Pharmacy DB | localhost | 3306 |
| n8n Web | http://149.56.102.250:5678 | 5678 |
| n8n DB | localhost | 3307 |

## Next: SSL Certificates

To add HTTPS, follow **DEBIAN_DEPLOYMENT.md**

## Helpful Commands

```bash
# View logs
docker-compose -f /opt/docker/sdcgh-pharmacy/docker-compose.yml logs -f
docker-compose -f /opt/docker/n8n/docker-compose.yml logs -f

# Stop services
docker-compose -f /opt/docker/sdcgh-pharmacy/docker-compose.yml down
docker-compose -f /opt/docker/n8n/docker-compose.yml down

# Restart
docker-compose -f /opt/docker/sdcgh-pharmacy/docker-compose.yml restart
docker-compose -f /opt/docker/n8n/docker-compose.yml restart

# Status
docker ps
docker network ls
docker volume ls
```

---

For full details, see: [DEBIAN_CONTAINERS_SETUP.md](DEBIAN_CONTAINERS_SETUP.md)
