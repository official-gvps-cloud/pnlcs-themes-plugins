# Builds the Linode server module ZIP.
#
#   powershell -ExecutionPolicy Bypass -File tools/package-linode.ps1
#
# Archives are named linode-server-module-v<version>.zip. Existing versioned
# archives are never overwritten. Entry names use forward slashes and are
# prefixed Linode/ so the archive extracts under modules/Servers/Linode.
#
# Optional parameters (mainly for testing; defaults point at the real
# package): -Version overrides the version read from pnlcs.json;
# -SourcePath overrides the package folder; -DistPath overrides dist/.

param(
    [string]$Version,
    [string]$SourcePath,
    [string]$DistPath
)

$ErrorActionPreference = 'Stop'

$root = Split-Path -Parent $PSScriptRoot
if (-not $SourcePath) { $SourcePath = Join-Path $root 'modules/Servers/Linode' }
if (-not $DistPath) { $DistPath = Join-Path $root 'dist' }
New-Item -ItemType Directory -Force -Path $DistPath | Out-Null

Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem

if (-not $Version) {
    $manifest = Get-Content (Join-Path $SourcePath 'pnlcs.json') -Raw | ConvertFrom-Json
    $Version = $manifest.version
}

# Release archives carry one leading "v"; accept a version given with it too.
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

New-Package -Source $SourcePath -Prefix 'Linode' -Destination (Join-Path $DistPath "linode-server-module-v$Version.zip")
