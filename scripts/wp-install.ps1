[CmdletBinding()]
param()

$ErrorActionPreference = "Stop"

$projectRoot = Split-Path -Parent $PSScriptRoot
$envFile = Join-Path $projectRoot ".env"

if (-not (Get-Command docker -ErrorAction SilentlyContinue)) {
    throw "docker not found. Install Docker Desktop first and reopen PowerShell."
}

if (-not (Test-Path -LiteralPath $envFile)) {
    throw ".env not found. Copy .env.example to .env first."
}

function Get-EnvValue {
    param(
        [Parameter(Mandatory = $true)]
        [string]$Key
    )

    $line = Get-Content -LiteralPath $envFile |
        Where-Object { $_ -match "^\s*$([regex]::Escape($Key))=" } |
        Select-Object -First 1

    if (-not $line) {
        throw "Missing '$Key' in .env."
    }

    return ($line -split "=", 2)[1].Trim()
}

$appUrl = Get-EnvValue -Key "APP_URL"
$siteTitle = Get-EnvValue -Key "WP_SITE_TITLE"
$adminUser = Get-EnvValue -Key "WP_ADMIN_USER"
$adminPassword = Get-EnvValue -Key "WP_ADMIN_PASSWORD"
$adminEmail = Get-EnvValue -Key "WP_ADMIN_EMAIL"

Push-Location $projectRoot

try {
    Write-Host "Starting local containers..."
    docker compose up -d db backend frontend gateway

    Write-Host "Waiting for WordPress container..."
    Start-Sleep -Seconds 15

    docker compose run --rm wpcli core is-installed *> $null
    if ($LASTEXITCODE -ne 0) {
        docker compose run --rm wpcli core install `
            --url="$appUrl/cms" `
            --title="$siteTitle" `
            --admin_user="$adminUser" `
            --admin_password="$adminPassword" `
            --admin_email="$adminEmail" `
            --skip-email
    }

    docker compose run --rm wpcli plugin is-active ixingon-headless-core *> $null
    if ($LASTEXITCODE -ne 0) {
        docker compose run --rm wpcli plugin activate ixingon-headless-core
    }

    docker compose run --rm wpcli rewrite structure "/%postname%/"

    Write-Host "WordPress installation completed."
}
finally {
    Pop-Location
}
