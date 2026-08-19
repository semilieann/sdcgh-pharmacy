#!/bin/bash

# OVH Cloud Staging Deployment Script
# Usage: chmod +x deploy-to-ovh.sh && ./deploy-to-ovh.sh

set -e  # Exit on error

# Color codes for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Configuration
OVH_IP="your-ovh-ip-address"
OVH_USER="root"
PROJECT_PATH="/opt/docker/sdcgh-pharmacy"
LOCAL_PROJECT_PATH="."
DOMAIN="pharmacy-staging.your-domain.com"
N8N_DOMAIN="n8n-staging.your-domain.com"

echo -e "${YELLOW}🚀 SDCGH Pharmacy OVH Staging Deployment Script${NC}"
echo "=================================================="
echo ""

# Step 1: Verify prerequisites
echo -e "${YELLOW}Step 1: Verifying prerequisites...${NC}"
if ! command -v rsync &> /dev/null; then
    echo -e "${RED}❌ rsync not found. Install it: apt install rsync${NC}"
    exit 1
fi
if ! command -v ssh &> /dev/null; then
    echo -e "${RED}❌ ssh not found${NC}"
    exit 1
fi
echo -e "${GREEN}✓ Prerequisites verified${NC}"
echo ""

# Step 2: Ask for OVH credentials
echo -e "${YELLOW}Step 2: Configuration${NC}"
read -p "Enter OVH VPS IP Address [${OVH_IP}]: " input
OVH_IP=${input:-$OVH_IP}

read -p "Enter OVH Username [${OVH_USER}]: " input
OVH_USER=${input:-$OVH_USER}

read -p "Enter your domain [${DOMAIN}]: " input
DOMAIN=${input:-$DOMAIN}

read -p "Enter N8N domain [${N8N_DOMAIN}]: " input
N8N_DOMAIN=${input:-$N8N_DOMAIN}

echo -e "${GREEN}✓ Configuration complete${NC}"
echo ""

# Step 3: Verify SSH connection
echo -e "${YELLOW}Step 3: Verifying SSH connection...${NC}"
if ssh -o ConnectTimeout=5 "${OVH_USER}@${OVH_IP}" "echo 'SSH connection successful'"; then
    echo -e "${GREEN}✓ SSH connection verified${NC}"
else
    echo -e "${RED}❌ Cannot connect to OVH VPS. Check IP and credentials.${NC}"
    exit 1
fi
echo ""

# Step 4: Transfer files
echo -e "${YELLOW}Step 4: Transferring project files to OVH...${NC}"
echo "This may take a few minutes..."
rsync -avz \
    --exclude='node_modules' \
    --exclude='vendor' \
    --exclude='storage/logs/*' \
    --exclude='.git' \
    --exclude='.DS_Store' \
    --exclude='*.log' \
    "${LOCAL_PROJECT_PATH}/" \
    "${OVH_USER}@${OVH_IP}:${PROJECT_PATH}/"

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ Files transferred successfully${NC}"
else
    echo -e "${RED}❌ File transfer failed${NC}"
    exit 1
fi
echo ""

# Step 5: Setup environment on OVH
echo -e "${YELLOW}Step 5: Setting up environment on OVH server...${NC}"

ssh "${OVH_USER}@${OVH_IP}" << 'EOFREMOTE'
set -e

# Create .env if not exists
if [ ! -f /opt/docker/sdcgh-pharmacy/.env ]; then
    echo "Creating .env file from example..."
    cp /opt/docker/sdcgh-pharmacy/.env.staging.example /opt/docker/sdcgh-pharmacy/.env
    echo "⚠️  Update .env file with your credentials before starting containers"
fi

# Fix permissions
chmod 755 /opt/docker/sdcgh-pharmacy
chown -R 1000:1000 /opt/docker/sdcgh-pharmacy/storage

echo "✓ Environment setup complete"
EOFREMOTE

echo -e "${GREEN}✓ Environment setup complete on OVH${NC}"
echo ""

# Step 6: Build and start containers
echo -e "${YELLOW}Step 6: Building and starting Docker containers...${NC}"
read -p "Ready to build and start containers? (y/n) " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    ssh "${OVH_USER}@${OVH_IP}" << 'EOFREMOTE'
set -e
cd /opt/docker/sdcgh-pharmacy

echo "Building Docker images..."
docker-compose build

echo "Starting containers..."
docker-compose up -d

echo "Waiting for services to become healthy..."
sleep 10

echo "Container status:"
docker-compose ps

echo "Checking logs..."
docker-compose logs --tail=20
EOFREMOTE
    echo -e "${GREEN}✓ Containers started${NC}"
else
    echo -e "${YELLOW}⊘ Skipped container startup. Start manually when ready:${NC}"
    echo "  ssh ${OVH_USER}@${OVH_IP}"
    echo "  cd ${PROJECT_PATH}"
    echo "  docker-compose build && docker-compose up -d"
fi
echo ""

# Step 7: Database setup
echo -e "${YELLOW}Step 7: Setting up database...${NC}"
read -p "Run database migrations? (y/n) " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    ssh "${OVH_USER}@${OVH_IP}" << 'EOFREMOTE'
set -e
cd /opt/docker/sdcgh-pharmacy

echo "Generating app key..."
docker-compose exec -T app php artisan key:generate

echo "Running migrations..."
docker-compose exec -T app php artisan migrate:fresh --seed

echo "Cache clearing..."
docker-compose exec -T app php artisan cache:clear

echo "✓ Database setup complete"
EOFREMOTE
    echo -e "${GREEN}✓ Database setup complete${NC}"
else
    echo -e "${YELLOW}⊘ Skipped database setup. Run manually:${NC}"
    echo "  docker-compose exec app php artisan migrate:fresh --seed"
fi
echo ""

# Step 8: Frontend setup
echo -e "${YELLOW}Step 8: Building frontend assets...${NC}"
read -p "Build frontend assets? (y/n) " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    ssh "${OVH_USER}@${OVH_IP}" << 'EOFREMOTE'
set -e
cd /opt/docker/sdcgh-pharmacy

echo "Installing Node dependencies..."
docker-compose exec -T app npm install

echo "Building frontend..."
docker-compose exec -T app npm run build

echo "✓ Frontend build complete"
EOFREMOTE
    echo -e "${GREEN}✓ Frontend assets built${NC}"
else
    echo -e "${YELLOW}⊘ Skipped frontend build. Run manually:${NC}"
    echo "  docker-compose exec app npm install && npm run build"
fi
echo ""

# Step 9: SSL Setup
echo -e "${YELLOW}Step 9: Setting up SSL certificate...${NC}"
read -p "Setup Let's Encrypt SSL? (y/n) " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    ssh "${OVH_USER}@${OVH_IP}" << EOFREMOTE
set -e

echo "Installing Certbot..."
apt install -y certbot

echo "Stopping Nginx temporarily for certificate generation..."
cd /opt/docker/sdcgh-pharmacy
docker-compose pause nginx

echo "Requesting SSL certificate for ${DOMAIN}..."
certbot certonly --standalone -d ${DOMAIN} --non-interactive --agree-tos --email admin@${DOMAIN}

echo "Creating SSL directory..."
mkdir -p /opt/docker/ssl
cp -r /etc/letsencrypt/live/${DOMAIN}/* /opt/docker/ssl/
chmod 755 /opt/docker/ssl

echo "Restarting Nginx..."
docker-compose unpause nginx

echo "✓ SSL certificate installed"
EOFREMOTE
    echo -e "${GREEN}✓ SSL certificate setup complete${NC}"
else
    echo -e "${YELLOW}⊘ Skipped SSL setup. Setup manually later with certbot${NC}"
fi
echo ""

# Step 10: Final verification
echo -e "${YELLOW}Step 10: Verifying deployment...${NC}"
ssh "${OVH_USER}@${OVH_IP}" << 'EOFREMOTE'
cd /opt/docker/sdcgh-pharmacy

echo "Container status:"
docker-compose ps

echo ""
echo "Recent logs:"
docker-compose logs --tail=30 app

echo ""
echo "Checking API health..."
docker-compose exec -T app php artisan tinker << 'PHPEOF'
echo "Database: " . (DB::connection()->getDatabaseName() ? "✓ Connected" : "✗ Failed") . "\n";
PHPEOF
EOFREMOTE

echo -e "${GREEN}✓ Deployment verification complete${NC}"
echo ""

# Summary
echo -e "${GREEN}=================================================="
echo "✓ Deployment Complete!"
echo "==================================================${NC}"
echo ""
echo "Next Steps:"
echo "1. Update DNS A record for ${DOMAIN} → ${OVH_IP}"
echo "2. Wait 15-30 minutes for DNS propagation"
echo "3. Access your application:"
echo "   - URL: https://${DOMAIN}"
echo "   - SSH: ssh ${OVH_USER}@${OVH_IP}"
echo ""
echo "Useful Commands:"
echo "  View logs:           docker-compose logs -f app"
echo "  Restart services:    docker-compose restart"
echo "  Database backup:     docker-compose exec db mysqldump -u root -p sdcgh_pharmacy_staging > backup.sql"
echo "  Clear cache:         docker-compose exec app php artisan cache:clear"
echo ""
echo "Documentation:"
echo "  - Full Guide: OVH_DEPLOYMENT_GUIDE.md"
echo "  - Checklist: OVH_DEPLOYMENT_CHECKLIST.md"
echo ""
echo -e "${YELLOW}⚠️  Important: Review and update .env credentials on the server!${NC}"
echo "   SSH into: ssh ${OVH_USER}@${OVH_IP}"
echo "   Edit: nano ${PROJECT_PATH}/.env"
echo ""
