// Laravel Pharmacy Application - Azure Infrastructure
// Deploys App Service, Storage Account, and Application Insights

param location string = 'Southeast Asia'
param environment string = 'prod'
param applicationName string = 'sdcgh-pharmacy'
param phpVersion string = '8.3'

// MySQL Database parameters (pre-created)
param mysqlServerName string = 'sdcgh-pharmacy-mysql'
param mysqlDatabaseName string = 'sdcgh-pharma'
param mysqlAdminUser string = 'adminuser'
@secure()
param mysqlAdminPassword string

// App configuration
param appServicePlanSku string = 'B1'
param storageAccountName string = 'sdcghpharmacysa'

// Naming convention
var appServicePlanName = '${applicationName}-plan'
var appServiceName = '${applicationName}-app'
var storageAccountNameUnique = 'sdcghpharm${uniqueString(resourceGroup().id, 'storage')}'
var appInsightsName = '${applicationName}-insights'

// Storage Account
resource storageAccount 'Microsoft.Storage/storageAccounts@2023-01-01' = {
  name: storageAccountNameUnique
  location: location
  kind: 'StorageV2'
  sku: {
    name: 'Standard_LRS'
  }
  properties: {
    accessTier: 'Hot'
    minimumTlsVersion: 'TLS1_2'
    supportsHttpsTrafficOnly: true
  }
}

// Application Insights (simplified)
resource appInsights 'Microsoft.Insights/components@2020-02-02-preview' = {
  name: appInsightsName
  location: location
  kind: 'web'
  properties: {
    Application_Type: 'web'
    RetentionInDays: 30
  }
}

// App Service Plan (Linux)
resource appServicePlan 'Microsoft.Web/serverfarms@2022-03-01' = {
  name: appServicePlanName
  location: location
  kind: 'Linux'
  sku: {
    name: appServicePlanSku
  }
  properties: {
    reserved: true
  }
}

// App Service (Web App)
resource appService 'Microsoft.Web/sites@2022-03-01' = {
  name: appServiceName
  location: location
  kind: 'app,linux'
  identity: {
    type: 'SystemAssigned'
  }
  properties: {
    serverFarmId: appServicePlan.id
    siteConfig: {
      linuxFxVersion: 'PHP|8.3'
      ftpsState: 'FtpsOnly'
      minTlsVersion: '1.2'
      scmMinTlsVersion: '1.2'
      http20Enabled: true
      localMySqlEnabled: false
      numberOfWorkers: 1
      defaultDocuments: [
        'index.php'
      ]
      appSettings: [
        {
          name: 'WEBSITES_ENABLE_APP_SERVICE_STORAGE'
          value: 'true'
        }
        {
          name: 'WEBSITES_PORT'
          value: '80'
        }
        {
          name: 'APP_ENV'
          value: environment
        }
        {
          name: 'APP_DEBUG'
          value: 'false'
        }
      ]
      connectionStrings: []
    }
    httpsOnly: true
  }
}

// App Service Configuration - Environment Variables
resource appServiceConfig 'Microsoft.Web/sites/config@2022-03-01' = {
  parent: appService
  name: 'appsettings'
  properties: {
    DB_CONNECTION: 'mysql'
    DB_HOST: '${mysqlServerName}.mysql.database.azure.com'
    DB_PORT: '3306'
    DB_DATABASE: mysqlDatabaseName
    DB_USERNAME: '${mysqlAdminUser}@${mysqlServerName}'
    DB_PASSWORD: mysqlAdminPassword
    APP_ENV: environment
    APP_DEBUG: 'false'
    STORAGE_DRIVER: 'local'
    CACHE_DRIVER: 'file'
    SESSION_DRIVER: 'file'
    QUEUE_CONNECTION: 'sync'
    MAIL_DRIVER: 'log'
    SCOUT_DRIVER: 'null'
  }
}

// Diagnostic Settings for App Service (simplified)
resource appServiceLogs 'Microsoft.Web/sites/config@2022-03-01' = {
  parent: appService
  name: 'logs'
  properties: {
    applicationLogs: {
      fileSystemLevel: 'Information'
    }
    httpLogs: {
      fileSystemLevel: 'Information'
    }
    failedRequestsTracing: {
      enabled: true
    }
    detailedErrorMessages: {
      enabled: true
    }
  }
}

// Outputs
output appServiceUrl string = 'https://${appService.properties.defaultHostName}'
output appServiceName string = appService.name
output storageAccountName string = storageAccount.name
output appInsightsInstrumentationKey string = appInsights.properties.InstrumentationKey
