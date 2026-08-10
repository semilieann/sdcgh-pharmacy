# n8n Quick Start - Separate Container

## Quick Deploy (5 minutes)

```bash
# 1. Navigate to n8n folder
cd /path/to/sdcgh-pharmacy/n8n

# 2. Start containers
docker-compose up -d

# 3. Check status
docker-compose ps

# 4. View logs
docker-compose logs -f n8n
```

## Access n8n

- **Local**: http://localhost:5678
- **Remote**: https://n8n.yourdomain.com (after SSL setup)

## Essential Commands

```bash
# From n8n/ directory:
docker-compose up -d              # Start all services
docker-compose down               # Stop all services
docker-compose logs -f n8n        # View n8n logs
docker-compose restart n8n        # Restart n8n
docker-compose ps                 # Check status
docker-compose exec n8n bash      # Access n8n container shell
```

## First Time Setup

1. **Change database password** in `docker-compose.yml`
2. **Update domain** in `docker-compose.yml` and `nginx.conf`
3. **Add SSL certificates** to `ssl/` folder
4. **Run**: `docker-compose up -d`
5. **Access**: http://localhost:5678 or https://your-domain.com
6. **Create admin user** on first access

## Database Credentials (Change These!)

- **Root**: root_password
- **n8n User**: n8n_user
- **n8n Password**: n8n_secure_password
- **Database**: n8n
- **Port**: 3307 (external)

## Network Isolation

n8n runs in its own isolated Docker network (`n8n-network`). It does NOT share containers with your pharmacy app, ensuring complete separation.

## Troubleshooting

| Issue | Solution |
|-------|----------|
| Port already in use | Change port in docker-compose.yml |
| Can't access via domain | Check SSL certs in `ssl/` folder |
| Database won't start | Check disk space: `docker system df` |
| Can't connect to DB | Verify port 3307 is accessible |

## For Full Details

See: `n8n/DEPLOYMENT_GUIDE.md`
