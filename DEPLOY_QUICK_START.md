# OVH Cloud Staging Deployment - Quick Start

**Status**: Ready for Deployment  
**Environment**: Staging  
**Target**: OVH Debian VPS  
**Date**: 2026-08-10

---

## 🚀 Quick Start (3 Easy Steps)

### Step 1: Prepare Your Local Machine

```bash
# Navigate to project directory
cd C:\laragon\www\sdcgh-pharmacy

# Make the deployment script executable
chmod +x deploy-to-ovh.sh

# Edit script with your OVH details (optional - you can enter during execution)
# nano deploy-to-ovh.sh
```

### Step 2: Run the Deployment Script

```bash
# Run from PowerShell or Git Bash
./deploy-to-ovh.sh

# OR if that doesn't work, use bash explicitly
bash deploy-to-ovh.sh
```

**The script will:**
- ✓ Verify SSH connection to OVH
- ✓ Transfer files via rsync
- ✓ Build Docker images
- ✓ Start containers
- ✓ Run migrations
- ✓ Build frontend
- ✓ Setup SSL certificate
- ✓ Verify everything works

### Step 3: Configure DNS and Access

1. Go to your **OVH Control Panel**
2. Add DNS A record:
   - **Subdomain**: `pharmacy-staging`
   - **Type**: A
   - **Target**: Your OVH VPS IP
3. Wait 15-30 minutes for DNS propagation
4. Access: `https://pharmacy-staging.your-domain.com`

---

## 📋 Documentation Files

| File | Purpose |
|------|---------|
| `OVH_DEPLOYMENT_GUIDE.md` | **Complete deployment guide** with all steps explained |
| `OVH_DEPLOYMENT_CHECKLIST.md` | **Verification checklist** to ensure nothing is missed |
| `.env.staging.example` | **Environment template** for staging configuration |
| `deploy-to-ovh.sh` | **Automated deployment script** (recommended) |

**→ Start with `OVH_DEPLOYMENT_GUIDE.md` for detailed instructions**

---

## 🔑 Required Information

Before you start, gather:

1. **OVH VPS Details**
   - IP Address
   - Username (usually `root`)
   - SSH access verified

2. **Domain Information**
   - Primary domain: `pharmacy-staging.your-domain.com`
   - N8N domain (if used): `n8n-staging.your-domain.com`

3. **Database Credentials**
   - MySQL username
   - MySQL password (generate a secure one)
   - Database name: `sdcgh_pharmacy_staging`

4. **Mail Configuration** (if needed)
   - SMTP host
   - SMTP username/password
   - Sender email

---

## ⚙️ Deployment Methods

### Method A: Automated Script (Recommended ⭐)
```bash
./deploy-to-ovh.sh
```
**Pros**: Fast, interactive, handles most steps  
**Cons**: Requires manual DNS update after

**Time**: ~5-10 minutes (including file transfer)

---

### Method B: Manual Step-by-Step
Follow `OVH_DEPLOYMENT_GUIDE.md` for complete control

**Pros**: Full control, learn the process  
**Cons**: More time-consuming

**Time**: ~30-45 minutes

---

### Method C: Docker Only (Skip SSL)
For quick testing without domain setup:

```bash
# SSH into OVH
ssh root@your-ovh-ip

# Clone/copy project
cd /opt/docker/sdcgh-pharmacy
docker-compose up -d

# Access locally
curl http://localhost
```

**Pros**: Quickest setup  
**Cons**: No HTTPS, no domain  

**Time**: ~5 minutes

---

## 📞 Troubleshooting

### SSH Connection Failed
```bash
# Verify SSH access
ssh -v root@your-ovh-ip

# If key-based auth, ensure SSH key is loaded
ssh-add ~/.ssh/id_rsa
```

### File Transfer Slow/Fails
```bash
# Retry rsync (it's resumable)
./deploy-to-ovh.sh

# Or manually transfer specific folders
rsync -avz --partial storage/ root@your-ovh-ip:/opt/docker/sdcgh-pharmacy/storage/
```

### Containers Won't Start
```bash
# SSH into OVH and check logs
ssh root@your-ovh-ip
cd /opt/docker/sdcgh-pharmacy
docker-compose logs app

# Usually due to:
# - Missing .env file → create from .env.staging.example
# - Invalid credentials → update .env
# - Port already in use → check with `docker ps`
```

### Database Migration Fails
```bash
# SSH into OVH
ssh root@your-ovh-ip
cd /opt/docker/sdcgh-pharmacy

# Check database connection
docker-compose exec db mysql -uroot -proot_staging_change_me -e "SELECT 1"

# Check app logs
docker-compose logs app

# Try migration again
docker-compose exec app php artisan migrate:fresh --seed
```

### SSL Certificate Issues
```bash
# Verify certificate exists
ls -la /etc/letsencrypt/live/pharmacy-staging.your-domain.com/

# Check certificate validity
openssl x509 -in /etc/letsencrypt/live/pharmacy-staging.your-domain.com/fullchain.pem -text -noout

# Renew certificate
certbot renew --force-renewal
```

---

## 🔒 Security Reminders

- [ ] **NEVER** commit `.env` with real credentials
- [ ] **ALWAYS** use strong database passwords
- [ ] **ALWAYS** set `APP_DEBUG=false` in production/staging
- [ ] **ALWAYS** enable HTTPS/SSL
- [ ] **ALWAYS** configure CORS properly
- [ ] Review all environment variables before deployment
- [ ] Set up automated backups
- [ ] Monitor server resources (CPU, disk, memory)

---

## 📊 Deployment Checklist

**Before Starting**
- [ ] OVH VPS created and running
- [ ] SSH access verified
- [ ] Domain registered and pointing to OVH IP
- [ ] All credentials gathered
- [ ] `.env.staging` updated with your values

**During Deployment**
- [ ] Script runs successfully
- [ ] No SSH connection errors
- [ ] File transfer completes
- [ ] Containers start (all show "Up")
- [ ] Database migrations complete
- [ ] Frontend builds without errors

**After Deployment**
- [ ] DNS A record created
- [ ] HTTPS certificate installed
- [ ] Application accessible at domain
- [ ] Database connection working
- [ ] No errors in logs
- [ ] Backups configured

---

## 📈 Next Steps

### Immediate
1. Run deployment script or follow manual guide
2. Verify DNS propagation (use `nslookup` or `dig`)
3. Test HTTPS access
4. Check all services are running

### Short-term (Week 1)
- [ ] Configure email/SMTP
- [ ] Set up application monitoring
- [ ] Test N8N integration (if applicable)
- [ ] Create database backup
- [ ] Configure automated backups

### Long-term (Ongoing)
- [ ] Monitor server performance
- [ ] Plan auto-scaling if needed
- [ ] Set up CI/CD pipeline
- [ ] Configure alerting
- [ ] Plan data retention policy
- [ ] Schedule regular updates

---

## 🆘 Emergency Commands

**Connection Stopped?**
```bash
# Reconnect to OVH
ssh root@your-ovh-ip
cd /opt/docker/sdcgh-pharmacy
docker-compose logs -f app
```

**Need to Rollback?**
```bash
# Stop everything
docker-compose down

# Remove volumes (CAREFUL - deletes data!)
docker-compose down -v

# Restore from backup
mysql -u pharmacy_user -p < backup-20260810.sql
```

**Emergency Database Backup**
```bash
docker-compose exec db mysqldump -uroot -proot_staging_change_me sdcgh_pharmacy_staging > backup-emergency-$(date +%Y%m%d-%H%M%S).sql
```

---

## 📞 Support & Resources

- **OVH Support**: https://www.ovh.com/support/
- **Docker Docs**: https://docs.docker.com/
- **Laravel Docs**: https://laravel.com/docs/
- **MySQL Docs**: https://dev.mysql.com/doc/
- **Let's Encrypt**: https://letsencrypt.org/

---

## 🎯 Success Criteria

After deployment, verify:

✓ Application loads at `https://pharmacy-staging.your-domain.com`  
✓ All 3 containers running: `docker-compose ps`  
✓ Database connected: See medication/doctor data  
✓ Frontend interactive: Buttons work, navigation functions  
✓ API responding: Check `/api/health`  
✓ Logs clean: `docker-compose logs` shows no errors  
✓ HTTPS working: Green padlock in browser  
✓ Backups configured: Automated backup job running  

---

**Ready to deploy? Let's go! 🚀**

Choose your method:
- **Automated**: `bash deploy-to-ovh.sh`
- **Manual**: Read `OVH_DEPLOYMENT_GUIDE.md`

Good luck! 💪
