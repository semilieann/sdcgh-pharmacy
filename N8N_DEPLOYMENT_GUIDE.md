# n8n Deployment Guide (SEPARATE PROJECT)

## ⚠️ DEPRECATED - Use New Setup

This guide is for the **old mixed setup**. We now use **completely separate projects**.

**Please follow instead:**
1. [DEBIAN_CONTAINERS_SETUP.md](DEBIAN_CONTAINERS_SETUP.md) - **START HERE** for initial container setup
2. [DEBIAN_DEPLOYMENT.md](DEBIAN_DEPLOYMENT.md) - Full deployment guide
3. [n8n/README.md](n8n/README.md) - Quick n8n reference

## New Architecture

**Separate Projects = Separate Containers:**

```
/opt/docker/
├── sdcgh-pharmacy/     ← Project 1 (qpos-app, qpos-db, qpos-nginx)
└── n8n/                ← Project 2 (n8n-app, n8n-db)
```

Each project:
- ✅ Has its own docker-compose.yml
- ✅ Uses separate Docker networks
- ✅ Has its own database (3306 for pharmacy, 3307 for n8n)
- ✅ Runs independently

## Step 2: Deploy n8n Container

```bash
# Pull latest n8n image
docker pull n8n

# Start n8n service
docker-compose up -d n8n

# Check if it's running
docker ps | grep n8n
docker logs n8n  # View logs
```

## Step 3: Nginx Reverse Proxy Configuration

Update your `docker-compose/nginx/nginx.conf` to proxy n8n:

```nginx
upstream n8n {
    server n8n:5678;
}

server {
    listen 80;
    server_name n8n.yourdomain.com;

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
    }
}
```

## Step 4: Environment Variables (Important!)

Key variables in docker-compose.yml:

| Variable | Purpose | Value |
|----------|---------|-------|
| `N8N_HOST` | Your domain | `n8n.yourdomain.com` |
| `N8N_PORT` | Internal port | `5678` |
| `N8N_PROTOCOL` | HTTP or HTTPS | `https` (recommended) |
| `WEBHOOK_TUNNEL_URL` | Webhook endpoint | `https://n8n.yourdomain.com/` |
| `DB_MYSQL_PASSWORD` | Database password | Change to strong password |

## Step 5: SSL/TLS Setup (Recommended)

Install Let's Encrypt certificate:

```bash
# Use Certbot with standalone plugin
sudo certbot certonly --standalone -d n8n.yourdomain.com

# Update nginx config to use SSL:
listen 443 ssl;
ssl_certificate /etc/letsencrypt/live/n8n.yourdomain.com/fullchain.pem;
ssl_certificate_key /etc/letsencrypt/live/n8n.yourdomain.com/privkey.pem;
```

Then reload Nginx:
```bash
docker exec qpos-nginx nginx -s reload
```

## Step 6: Access n8n

Open your browser and navigate to:
- **Local:** `http://localhost:5678`
- **Remote:** `https://n8n.yourdomain.com`

First access will prompt you to create admin credentials.

## Step 7: Data Persistence & Backups

n8n data is stored in the Docker volume `n8n-data`. To backup:

```bash
# Backup n8n data
docker run --rm -v n8n-data:/data -v $(pwd):/backup alpine tar czf /backup/n8n-backup.tar.gz /data

# Restore from backup
docker run --rm -v n8n-data:/data -v $(pwd):/backup alpine tar xzf /backup/n8n-backup.tar.gz -C /
```

## Troubleshooting

### n8n won't connect to database
```bash
# Check MySQL is accessible from n8n container
docker exec n8n mysql -hdb -un8n_user -p -e "SELECT 1"
```

### Port already in use
Change the port mapping in docker-compose.yml:
```yaml
ports:
    - "5679:5678"  # Map to 5679 instead
```

### Webhook URLs not working
Ensure `WEBHOOK_TUNNEL_URL` matches your public domain and n8n has internet access.

## Security Checklist

- [ ] Change default MySQL password for n8n user
- [ ] Set `N8N_SECURE_COOKIE=true` if using HTTPS
- [ ] Enable SSL/TLS on your domain
- [ ] Restrict access with firewall rules
- [ ] Regularly backup n8n database and volumes
- [ ] Keep Docker images updated: `docker pull n8n`

## Integration with Your Pharmacy App

n8n can now:
1. **Trigger workflows** from your Laravel app via webhooks
2. **Call APIs** in your pharmacy system
3. **Process notifications** automatically
4. **Automate data flows** between services

Example Laravel code to trigger n8n workflow:
```php
$webhookUrl = 'https://n8n.yourdomain.com/webhook/your-workflow-key';
Http::post($webhookUrl, [
    'medicine_id' => $medicineId,
    'quantity' => $quantity,
    'timestamp' => now()
]);
```

## Useful Commands

```bash
# View n8n logs
docker logs -f n8n

# Restart n8n
docker restart n8n

# Stop n8n
docker compose down n8n

# Update n8n image
docker pull n8n
docker compose up -d n8n

# Check disk usage of volumes
docker system df
```

## Next Steps

1. Configure your first n8n workflow
2. Set up webhooks from your Laravel app
3. Integrate with external services (Slack, APIs, etc.)
4. Monitor performance and scaling needs

---

For more n8n documentation, visit: https://docs.n8n.io/
