# Copy the customer frontend source into Laravel's public directory.
# Static CSS/JS/images are then served directly by PHP's built-in web server,
# without booting Laravel for every asset request.
$source = Join-Path $PSScriptRoot 'frontend'
$destination = Join-Path $PSScriptRoot 'qsprinters-backend\public\customer-assets'

if (-not (Test-Path $source)) {
    throw "Frontend source folder not found: $source"
}

if (Test-Path $destination) {
    Remove-Item $destination -Recurse -Force
}
New-Item -ItemType Directory -Path $destination -Force | Out-Null
Copy-Item -Path (Join-Path $source '*') -Destination $destination -Recurse -Force
Write-Host 'Customer frontend synced to Laravel public/customer-assets.' -ForegroundColor Green
