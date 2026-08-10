# Azure Deployment Guide for SDCGH Pharmacy Application

## Prerequisites

- ✅ Azure CLI installed: `az --version`
- ✅ Resource Group created: `SDCGH-Pharmacy-RG`
- ✅ MySQL Server created: `sdcgh-pharmacy-mysql`
- ✅ MySQL Database created: `sdcgh-pharma`
- ✅ Signed into Azure: `az login`

## Deployment Steps

### Step 1: Verify You're Using the Correct Subscription

```bash
az account show
```

If not correct, switch to the right subscription:
```bash
az account set --subscription "<subscription-id>"
```

### Step 2: Validate the Bicep Template

Before deploying, validate the template:

```bash
az deployment group validate \
  --resource-group "SDCGH-Pharmacy-RG" \
  --template-file infra/main.bicep \
  --parameters infra/main.parameters.json
```

### Step 3: Preview the Deployment (What-If)

See what will be created:

```bash
az deployment group what-if \
  --resource-group "SDCGH-Pharmacy-RG" \
  --template-file infra/main.bicep \
  --parameters infra/main.parameters.json
```

### Step 4: Deploy the Infrastructure

```bash
az deployment group create \
  --resource-group "SDCGH-Pharmacy-RG" \
  --template-file infra/main.bicep \
  --parameters infra/main.parameters.json
```

This will create:
- ✅ App Service Plan (B1 tier - Linux)
- ✅ App Service (Web App with PHP 8.3)
- ✅ Storage Account
- ✅ Application Insights
- ✅ All environment configurations

### Step 5: Get the Website URL

After deployment completes, get your app URL:

```bash
az webapp show \
  --resource-group "SDCGH-Pharmacy-RG" \
  --name "sdcgh-pharmacy-app" \
  --query "defaultHostName" \
  --output tsv
```

Your app will be available at: `https://<app-url>`

### Step 6: Deploy Your Laravel Application

After infrastructure is deployed, you can deploy your Laravel code using:

**Option A: Git Push**
```bash
az webapp up \
  --name "sdcgh-pharmacy-app" \
  --resource-group "SDCGH-Pharmacy-RG"
```

**Option B: GitHub Actions** (Recommended)
Set up GitHub Actions in `.github/workflows/azure-deploy.yml`

### Step 7: Run Migrations

SSH into the App Service and run:

```bash
php artisan migrate --force
```

Or use Azure App Service SSH:

```bash
az webapp create-remote-connection \
  --resource-group "SDCGH-Pharmacy-RG" \
  --name "sdcgh-pharmacy-app"
```

## Monitoring

View logs:
```bash
az webapp log tail \
  --resource-group "SDCGH-Pharmacy-RG" \
  --name "sdcgh-pharmacy-app"
```

View Application Insights:
```bash
az monitor app-insights component show \
  --resource-group "SDCGH-Pharmacy-RG" \
  --name "sdcgh-pharmacy-insights"
```

## Cleanup (Delete All Resources)

If you want to remove everything:

```bash
az group delete --name "SDCGH-Pharmacy-RG" --yes --no-wait
```

## Troubleshooting

### PHP Version Not Available
Check available versions:
```bash
az webapp list-runtimes --linux
```

### Database Connection Issues
Verify firewall rules:
```bash
az mysql flexible-server firewall-rule list \
  --resource-group "SDCGH-Pharmacy-RG" \
  --server-name "sdcgh-pharmacy-mysql"
```

### Storage Account Access
Get storage keys:
```bash
az storage account keys list \
  --resource-group "SDCGH-Pharmacy-RG" \
  --account-name "<storage-account-name>"
```

## Cost Estimation

| Resource | Tier | Est. Cost/Month |
|----------|------|-----------------|
| App Service Plan | B1 | $10-15 |
| MySQL Flexible Server | Standard_B2s | $30-50 |
| Storage Account | Standard LRS | $0.50-5 |
| Application Insights | Standard | Free (1GB) |
| **TOTAL** | | **~$40-70/month** |

## Support

For questions about the deployment, check:
- [Azure CLI Documentation](https://docs.microsoft.com/cli/azure/)
- [Bicep Documentation](https://docs.microsoft.com/azure/azure-resource-manager/bicep/)
- [Laravel on Azure](https://docs.microsoft.com/azure/app-service/quickstart-php)
