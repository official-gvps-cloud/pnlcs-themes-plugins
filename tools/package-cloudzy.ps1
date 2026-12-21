# Builds the Cloudzy theme and Cloudzy Studio addon ZIPs.
#
#   powershell -ExecutionPolicy Bypass -File tools/package-cloudzy.ps1
#
# Archives are named cloudzy-theme-v<version>.zip and
# cloudzy-studio-v<version>.zip. Existing versioned archives are never
# overwritten. Entry names always use forward slashes so the archives extract
# correctly on Linux.

param(
    [string]$ThemeVersion,
    [string]$AddonVersion
)

$ErrorActionPreference = 'Stop'

$root = Split-Path -Parent $PSScriptRoot
$dist = Join-Path $root 'dist'
New-Item -ItemType Directory -Force -Path $dist | Out-Null

Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem

$themeJson = Get-Content (Join-Path $root 'themes/cloudzy/theme.json') -Raw | ConvertFrom-Json
if (-not $ThemeVersion) { $ThemeVersion = $themeJson.version }

if (-not $AddonVersion) {
    $moduleSource = Get-Content (Join-Path $root 'modules/Addons/CloudzyStudio/CloudzyStudioModule.php') -Raw
    if ($moduleSource -match "getVersion\(\): string\s*\{\s*return '([^']+)'") {
        $AddonVersion = $Matches[1]
    } else {
        $AddonVersion = '1.0.0'
    }
}

# Release archives carry one leading "v"; accept a version given with it too.
$ThemeVersion = $ThemeVersion -replace '^[vV]', ''
$AddonVersion = $AddonVersion -replace '^[vV]', ''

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

New-Package -Source (Join-Path $root 'themes/cloudzy') -Prefix 'cloudzy' -Destination (Join-Path $dist "cloudzy-theme-v$ThemeVersion.zip")
New-Package -Source (Join-Path $root 'modules/Addons/CloudzyStudio') -Prefix 'CloudzyStudio' -Destination (Join-Path $dist "cloudzy-studio-v$AddonVersion.zip")
