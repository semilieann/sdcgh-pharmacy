# OVH Cloud Staging Deployment Checklist

## Pre-Deployment (Local Machine)
- [ ] Verify all code is committed to git
- [ ] Create `.env.staging` from `.env.staging.example`
- [ ] Update all credentials and domain names
- [ ] Test build locally: `docker-compose build`
- [ ] Run tests locally if available: `npm run test`
- [ ] Verify frontend builds: `npm run build`
- [ ] Back up local database

## OVH VPS Setup
- [ ] SSH access verified
- [ ] System updated: `apt update && apt upgrade -y`
- [ ] Docker installed and running
- [ ] Docker Compose installed
- [ ] Directory structure created: `/opt/docker/sdcgh-pharmacy`
- [ ] File permissions set correctly

## File Transfer & Configuration
- [ ] Files transferred via rsync/scp
- [ ] Transfer verified (ls -la)
- [ ] `.env` file created with staging values
- [ ] Database credentials updated
- [ ] App URL configured correctly
- [ ] Mail settings configured
- [ ] N8N integration keys added (if applicable)

## Application Preparation
- [ ] App key generated: `php artisan key:generate`
- [ ] Frontend assets built: `npm run build`
- [ ] Node modules installed in container
- [ ] Database migrations ready: `php artisan migrate:fresh --seed`
- [ ] Storage permissions set

## Container Deployment
- [ ] `docker-compose build` completed
- [ ] `docker-compose up -d` started
- [ ] All containers running (3/3): `docker-compose ps`
- [ ] No errors in logs: `docker-compose logs`
- [ ] Health checks passing

## Database Initialization
- [ ] Database connection successful
- [ ] Migrations executed: `php artisan migrate`
- [ ] Seeders run (if applicable): `php artisan db:seed`
- [ ] Database verified: `mysql -u pharmacy_user -p`

## Domain & SSL Setup
- [ ] A record added to OVH DNS
- [ ] DNS propagation confirmed (wait 15-30 min)
- [ ] SSL certificate requested: `certbot certonly --standalone`
- [ ] Certificate verified: `ls -la /etc/letsencrypt/live/`
- [ ] Nginx config updated with SSL paths
- [ ] Nginx restarted: `docker-compose restart nginx`

## Verification & Testing
- [ ] HTTP → HTTPS redirect works
- [ ] HTTPS certificate valid
- [ ] API endpoint responds: `curl https://pharmacy-staging.your-domain.com/api/health`
- [ ] Frontend loads in browser
- [ ] Database connection working
- [ ] Email test sent (if configured)
- [ ] Logs show no errors

## Security Configuration
- [ ] `APP_DEBUG=false` confirmed
- [ ] All default passwords changed
- [ ] SSL/TLS enabled
- [ ] Firewall rules configured (if using UFW)
- [ ] CORS configured properly
- [ ] Rate limiting enabled (if applicable)
- [ ] Security headers configured in Nginx

## Post-Deployment
- [ ] Automated backups configured
- [ ] Monitoring set up (optional)
- [ ] Team notified of staging URL
- [ ] Documentation updated
- [ ] Performance baseline established
- [ ] Backup restoration tested

## Common Issues & Fixes
- [ ] Container won't start → Check logs, rebuild
- [ ] Database connection error → Verify container health
- [ ] Permission denied → Check file ownership
- [ ] SSL certificate issues → Verify paths, renew cert
- [ ] Frontend not loading → Check Nginx config, rebuild assets

## Emergency Commands
```bash
# View logs
docker-compose logs -f app

# Restart services
docker-compose restart

# Stop all containers
docker-compose down

# Backup database
docker-compose exec db mysqldump -u pharmacy_user -p sdcgh_pharmacy_staging > backup.sql

# Clear cache
docker-compose exec app php artisan cache:clear
```

---

**Deployment Date**: _______________  
**Deployed By**: _______________  
**Issues Encountered**: _______________  
**Status**: ☐ Successful ☐ Needs Review ☐ Rollback Required

**Notes**:
```
_________________________________________________
_________________________________________________
_________________________________________________
```

---

**Support Contact**: 
- OVH Support: https://www.ovh.com/support/
- Email: your-support@email.com
