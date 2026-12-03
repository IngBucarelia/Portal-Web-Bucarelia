<#
.SYNOPSIS
    Despliegue manual de Pagina_Bucarelia desde Windows hacia produccion por SSH.

.DESCRIPTION
    1. Verifica que la rama local sea 'main' y no haya cambios sin commitear.
    2. Si se pasa -Build, compila Vite en local (requiere node_modules) y hace
       commit de public/build si hubo cambios en los assets compilados.
    3. Sube commits locales a GitHub (git push origin main).
    4. En el servidor ejecuta: git pull --ff-only origin main, composer install
       (solo si se pasa -ForceComposer, ya que vendor/ esta versionado en Git),
       migraciones (solo si se pasa -Migrate), view:clear y config:clear.

.EXAMPLE
    .\deploy.ps1
    Despliegue rapido (PHP, Blade, rutas, archivos publicos).

.EXAMPLE
    .\deploy.ps1 -Build
    Compila Vite localmente, actualiza public/build en Git si cambio y despliega.

.EXAMPLE
    .\deploy.ps1 -Migrate
    Sincroniza migraciones historicas existentes y ejecuta 'php artisan migrate --force'.

.EXAMPLE
    .\deploy.ps1 -Migrate -MigrationPath database/migrations/archivo.php
    Ejecuta solo una migracion especifica en produccion.

.EXAMPLE
    .\deploy.ps1 -DryRun
    Muestra los comandos sin ejecutar cambios reales.
#>
[CmdletBinding()]
param(
    [switch]$Build,
    [switch]$ForceComposer,
    [switch]$Migrate,
    [string]$MigrationPath = '',
    [switch]$DryRun,
    [string]$KeyPath = (Join-Path $env:USERPROFILE '.ssh\id_rsa_bucarelia')
)

$ErrorActionPreference = 'Stop'

$SshHost = 'bucarelia.com.co'
$SshPort = '2255'
$SshUser = 'bucareli'
$RemotePath = '/home2/bucareli/public_html/paginabucarelia'
$RemoteTarget = "$SshUser@$SshHost"

function Invoke-Checked {
    param(
        [string]$Description,
        [scriptblock]$Action
    )
    Write-Host "`n==> $Description" -ForegroundColor Cyan
    & $Action
    if ($LASTEXITCODE -ne 0) {
        throw "Fallo el paso: $Description (codigo de salida: $LASTEXITCODE)"
    }
}

$RepoRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
Push-Location $RepoRoot

try {
    # 1. Validaciones de Git local
    $branch = (& git rev-parse --abbrev-ref HEAD).Trim()
    if ($LASTEXITCODE -ne 0) {
        throw 'No se pudo consultar la rama actual de Git.'
    }
    if ($branch -ne 'main') {
        throw "Estas en la rama '$branch'. Cambia a 'main' antes de desplegar."
    }

    $dirty = & git status --porcelain
    if ($dirty) {
        Write-Host $dirty -ForegroundColor Yellow
        throw 'Hay cambios locales sin commitear. Haz commit antes de desplegar.'
    }

    # 2. Argumentos SSH
    $sshOpts = @('-p', $SshPort)
    if ($KeyPath -and (Test-Path -LiteralPath $KeyPath)) {
        Write-Host "Usando llave SSH: $KeyPath" -ForegroundColor DarkGray
        $sshOpts += @('-i', $KeyPath)
    }

    # 3. Compilar Vite localmente si se indico -Build (public/build esta versionado en Git)
    if ($Build) {
        if (-not (Test-Path -LiteralPath (Join-Path $RepoRoot 'node_modules'))) {
            throw "No existe 'node_modules'. Ejecuta 'npm install' antes de usar -Build."
        }

        if ($DryRun) {
            Write-Host "[DryRun] Ejecutaria 'npm.cmd run build' y commitearia 'public/build' si hubiera cambios" -ForegroundColor Yellow
        } else {
            Invoke-Checked -Description 'Compilando frontend con Vite (npm run build)' -Action {
                & npm.cmd run build
            }

            $buildDirty = & git status --porcelain -- public/build
            if ($buildDirty) {
                Invoke-Checked -Description 'Commiteando public/build actualizado' -Action {
                    & git add -- public/build
                    if ($LASTEXITCODE -eq 0) {
                        & git commit -m 'chore: actualizar assets compilados (public/build)'
                    }
                }
            }
        }
    }

    # 4. Subir commits a GitHub
    if ($DryRun) {
        Write-Host '[DryRun] git push origin main' -ForegroundColor Yellow
    } else {
        Invoke-Checked -Description 'Subiendo cambios a GitHub (git push origin main)' -Action {
            & git push origin main
        }
    }

    # 5. Ejecutar actualizacion en el servidor
    $remoteSteps = @(
        "cd $RemotePath",
        'git pull --ff-only origin main'
    )

    if ($ForceComposer) {
        $remoteSteps += 'php ~/composer.phar install --no-dev --optimize-autoloader'
    }

    if ($Migrate) {
        if ($MigrationPath) {
            $remoteSteps += "php artisan migrate --path=$MigrationPath --force"
        } else {
            $remoteSteps += 'php artisan migrations:sync-legacy'
            $remoteSteps += 'php artisan migrate --force'
        }
    }

    $remoteSteps += 'php artisan view:clear'
    $remoteSteps += 'php artisan config:clear'

    $remoteCommand = $remoteSteps -join ' && '

    if ($DryRun) {
        Write-Host "[DryRun] ssh $($sshOpts -join ' ') $RemoteTarget `"$remoteCommand`"" -ForegroundColor Yellow
    } else {
        Invoke-Checked -Description 'Actualizando produccion via SSH' -Action {
            & ssh.exe @sshOpts $RemoteTarget $remoteCommand
        }
    }

    Write-Host "`nDespliegue completado correctamente." -ForegroundColor Green
} finally {
    Pop-Location
}
