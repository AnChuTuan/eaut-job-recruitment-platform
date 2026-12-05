param(
    [string]$PhpPath,
    [string]$ListenAddress = '127.0.0.1',
    [ValidateRange(1, 65535)]
    [int]$Port = 8080
)

$projectRoot = Split-Path -Parent $PSScriptRoot
$xamppPhpPath = 'C:\xampp\php\php.exe'

if ([string]::IsNullOrWhiteSpace($PhpPath)) {
    if (Test-Path $xamppPhpPath) {
        $PhpPath = $xamppPhpPath
    } else {
        $phpCommand = Get-Command php -ErrorAction Stop
        $PhpPath = $phpCommand.Source
    }
}

if (-not (Test-Path $PhpPath)) {
    throw "PHP executable not found: $PhpPath"
}

$router = Join-Path $projectRoot 'vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php'
if (-not (Test-Path $router)) {
    throw "Laravel's built-in server router was not found. Run composer install in $projectRoot first."
}

$artisan = Join-Path $projectRoot 'artisan'
$publicStorage = Join-Path $projectRoot 'public\storage'
$storagePath = Join-Path $projectRoot 'storage\app\public'
$storageLink = Get-Item -LiteralPath $publicStorage -Force -ErrorAction SilentlyContinue

if ($storageLink) {
    if ($storageLink.LinkType -notin @('Junction', 'SymbolicLink')) {
        throw "The public storage path already exists but is not a link to $storagePath."
    }

    $expectedTarget = [IO.Path]::GetFullPath($storagePath).TrimEnd('\')
    $actualTarget = [IO.Path]::GetFullPath([string]$storageLink.Target).TrimEnd('\')
    if ($actualTarget -ine $expectedTarget) {
        throw "The public storage path already exists but does not link to $storagePath."
    }
} else {
    Push-Location $projectRoot
    try {
        & $PhpPath $artisan storage:link
        if ($LASTEXITCODE -ne 0) {
            throw 'Could not create the public storage link.'
        }
    } finally {
        Pop-Location
    }
}

$address = '{0}:{1}' -f $ListenAddress, $Port
Push-Location (Join-Path $projectRoot 'public')
try {
    & $PhpPath -d 'upload_max_filesize=6M' -d 'post_max_size=8M' -S $address $router
    if ($LASTEXITCODE -ne 0) {
        exit $LASTEXITCODE
    }
} finally {
    Pop-Location
}
