# Builds one of the small addon ZIPs (SSL Nav Visibility, Checkout Credit).
#
#   powershell -ExecutionPolicy Bypass -File tools/package-addon.ps1 SslNavVisibility ssl-nav-visibility-addon
#   powershell -ExecutionPolicy Bypass -File tools/package-addon.ps1 CheckoutCredit checkout-credit-addon
#
# Archives are named <base>-<version>.zip (no "v"), matching the checked-in
# addon archives. Existing versioned archives are never overwritten. Entry
# names use forward slashes and are prefixed <Addon>/ so the archive extracts
# under modules/Addons/<Addon>.
#
# Optional parameters (mainly for testing; defaults point at the real
# packages): -Version overrides the version read from <Addon>Module.php;
# -SourcePath overrides the addon folder; -DistPath overrides dist/.

param(
    [Parameter(Mandatory)] [string]$Addon,
    [Parameter(Mandatory)] [string]$BaseName,
    [string]$Version,
    [string]$SourcePath,
    [string]$DistPath
)

$ErrorActionPreference = 'Stop'

$root = Split-Path -Parent $PSScriptRoot
if (-not $SourcePath) { $SourcePath = Join-Path $root "modules/Addons/$Addon" }
if (-not $DistPath) { $DistPath = Join-Path $root 'dist' }
New-Item -ItemType Directory -Force -Path $DistPath | Out-Null

Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem

if (-not $Version) {
    $moduleFile = Join-Path $SourcePath "${Addon}Module.php"
    $moduleSource = Get-Content $moduleFile -Raw
    if ($moduleSource -match "getVersion\(\): string\s*\{\s*return '([^']+)'") {
        $Version = $Matches[1]
    } else {
        throw "Could not find getVersion() in $moduleFile"
    }
}

# Addon archives carry no leading "v"; accept a version given with it anyway.
$Version = $Version -replace '^[vV]', ''

function New-Package {
    param(
        [Parameter(Mandatory)] [string]$Source,
        [Parameter(Mandatory)] [string]$Prefix,
        [Parameter(Mandatory)] [string]$Destination
    )

    if (Test-Path $Destination) {
        throw "Refusing to overwrite an existing archive: $Destination"
    }

    $zip = [System.IO.Compression.ZipFile]::Open($Destination, [System.IO.Compression.ZipArchiveMode]::Create)
    try {
        Get-ChildItem -Path $Source -Recurse -File |
            Where-Object { $_.FullName -notmatch '[\\/](\.mimosa|\.git|node_modules|\.phpunit\.cache)[\\/]' } |
            ForEach-Object {
                $relative = $_.FullName.Substring($Source.Length).TrimStart('\', '/')
                $entryName = $Prefix + '/' + ($relative -replace '\\', '/')
                [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile(
                    $zip, $_.FullName, $entryName, [System.IO.Compression.CompressionLevel]::Optimal
                ) | Out-Null
            }
    } finally {
        $zip.Dispose()
    }

    Write-Output "Built $Destination"
}

New-Package -Source $SourcePath -Prefix $Addon -Destination (Join-Path $DistPath "$BaseName-$Version.zip")
