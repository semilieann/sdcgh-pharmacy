# n8n Separate Container Deployment Guide

This guide covers deploying n8n in its own isolated Docker setup on your OVH VPS.

## Directory Structure

```
sdcgh-pharmacy/
├── docker-compose.yml (your pharmacy app - unchanged)
├── ...
└── n8n/                          ← New n8n setup
    ├── docker-compose.yml
    ├── nginx.conf
    ├── ssl/                       ← Place SSL certificates here
    │   ├── fullchain.pem
    │   └── privkey.pem
    └── .env                       ← Environment variables
```

## Deployment Steps

### 1. Create n8n Directory

```bash
cd /path/to/sdcgh-pharmacy
mkdir -p n8n/ssl
cd n8n
```

### 2. Add SSL Certificates

```bash
# If using Let's Encrypt:
sudo certbot certonly --standalone -d n8n.yourdomain.com

# Copy certificates to n8n/ssl/:
sudo cp /etc/letsencrypt/live/n8n.yourdomain.com/fullchain.pem ./ssl/
sudo cp /etc/letsencrypt/live/n8n.yourdomain.com/privkey.pem ./ssl/

# Fix permissions
sudo chown $(whoami):$(whoami) ./ssl/*
chmod 600 ./ssl/*
```

### 3. Create .env File (Optional but Recommended)

Create `n8n/.env`:

```env
# Database
MYSQL_ROOT_PASSWORD=root_password
MYSQL_PASSWORD=n8n_secure_password

# n8n Configuration
N8N_HOST=n8n.yourdomain.com
N8N_PORT=5678
N8N_PROTOCOL=https
WEBHOOK_TUNNEL_URL=https://n8n.yourdomain.com/
NODE_ENV=production
```

### 4. Start n8n Stack

```bash
cd /path/to/sdcgh-pharmacy/n8n
docker-compose up -d

# Check status
docker-compose ps

# View logs
docker-compose logs -f n8n
```

### 5. Verify n8n is Running

```bash
# Check container is running
docker ps | grep n8n

# Test n8n health
curl http://localhost:5678
```

### 6. Access n8n

- **Local access:** `http://localhost:5678`
- **Remote access:** `https://n8n.yourdomain.com`

First access will prompt you to set admin credentials.

## Port Mapping

| Service | Internal Port | External Port | Purpose |
|---------|---------------|---------------|---------|
| n8n | 5678 | 5678 | Web UI & API |
| n8n-db | 3306 | 3307 | MySQL database |
| n8n-nginx | 443 | 443 | HTTPS proxy |
| n8n-nginx | 80 | 80 | HTTP redirect |

**Note:** MySQL uses port 3307 externally to avoid conflicts with your pharmacy app's MySQL (port 3306).

## Important Configuration Changes

### Update Domain Name

Edit `n8n/docker-compose.yml` and replace `n8n.yourdomain.com` with your actual domain:

```yaml
environment:
    - N8N_HOST=your-actual-domain.com
    - WEBHOOK_TUNNEL_URL=https://your-actual-domain.com/
```

Also update `n8n/nginx.conf`:

```nginx
server_name your-actual-domain.com;
```

### Change Database Password

In `n8n/docker-compose.yml`, replace `n8n_secure_password` with a strong password:

```yaml
n8n-db:
    environment:
        MYSQL_PASSWORD: your_strong_password
n8n:
    environment:
        - DB_MYSQL_PASSWORD=your_strong_password
```

## Common Operations

### View n8n Logs

```bash
docker-compose -f /path/to/n8n/docker-compose.yml logs -f n8n
```

### Restart n8n

```bash
docker-compose -f /path/to/n8n/docker-compose.yml restart n8n
```

### Stop n8n Stack

```bash
docker-compose -f /path/to/n8n/docker-compose.yml down
```

### Backup n8n Data

```bash
# Backup database
docker exec n8n-db mysqldump -uroot -proot_password n8n > n8n-backup.sql

# Backup volumes
docker run --rm -v n8n-data:/data -v $(pwd):/backup alpine tar czf /backup/n8n-data-backup.tar.gz /data

# Backup combined
tar -czf n8n-full-backup-$(date +%Y%m%d).tar.gz \
    n8n-backup.sql \
    n8n-data-backup.tar.gz
```

### Restore from Backup

```bash
# Restore database
docker exec -i n8n-db mysql -uroot -proot_password n8n < n8n-backup.sql

# Restore volumes
docker run --rm -v n8n-data:/data -v $(pwd):/backup alpine tar xzf /backup/n8n-data-backup.tar.gz -C /
```

## Troubleshooting

### n8n container won't start

```bash
# Check logs
docker-compose logs n8n

# Check if port is in use
lsof -i :5678

# Check database connectivity
docker exec n8n mysql -h n8n-db -u n8n_user -p -e "SELECT 1"
```

### Database connection failed

```bash
# Check if n8n-db is running
docker ps | grep n8n-db

# Check database logs
docker logs n8n-db

# Restart database
docker-compose restart n8n-db
```

### SSL certificate issues

```bash
# Check certificate validity
openssl x509 -in n8n/ssl/fullchain.pem -text -noout

# Auto-renew with certbot
sudo certbot renew --quiet
```

### Webhook URLs not working

1. Ensure `WEBHOOK_TUNNEL_URL` in docker-compose.yml matches your domain
2. Check firewall allows HTTPS (port 443)
3. Verify domain DNS points to your VPS
4. Test with: `curl https://n8n.yourdomain.com/`

## Security Hardening

### Change All Default Passwords

```bash
# Database passwords
# API credentials
# Admin user password
```

### Enable Additional Security

In `n8n/docker-compose.yml`:

```yaml
environment:
    - N8N_SECURE_COOKIE=true  # For HTTPS only
    - N8N_AUTHENTICATION_ALLOW_GUEST=false
```

### Firewall Rules

```bash
# Allow only necessary ports
sudo ufw allow 443/tcp    # HTTPS
sudo ufw allow 80/tcp     # HTTP (redirect)
sudo ufw allow 22/tcp     # SSH
```

### Regular Maintenance

```bash
# Update Docker images monthly
docker pull n8n:latest
docker pull mysql:8.0
docker pull nginx:alpine

# Restart containers with new images
docker-compose up -d
```

## Integration with Pharmacy App

n8n can trigger workflows via webhooks from your Laravel app:

```php
// Laravel code to trigger n8n workflow
$webhook = env('N8N_WEBHOOK_URL', 'https://n8n.yourdomain.com/webhook/your-workflow-id');

Http::withHeaders([
    'Content-Type' => 'application/json',
])->post($webhook, [
    'medicine_id' => $medicineId,
    'quantity' => $quantity,
    'action' => 'update_stock',
    'timestamp' => now()->toIso8601String(),
]);
```

## Monitoring

### Check Disk Usage

```bash
docker system df
```

### Monitor Resource Usage

```bash
docker stats n8n
```

### View Database Size

```bash
docker exec n8n-db mysql -uroot -proot_password -e "SELECT table_schema, SUM(data_length + index_length) / 1024 / 1024 as size_mb FROM information_schema.tables GROUP BY table_schema;"
```

## Support & Resources

- n8n Documentation: https://docs.n8n.io/
- n8n Community: https://community.n8n.io/
- n8n Docker Hub: https://hub.docker.com/r/n8nio/n8n
- Troubleshooting: https://docs.n8n.io/hosting/docker/
