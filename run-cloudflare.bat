@echo off
setlocal
chcp 65001 >nul
cd /d "%~dp0"

set "APP_PORT=8082"
set "MYSQL_BAT=C:\xampp\mysql_start.bat"
if not exist "%MYSQL_BAT%" if exist "D:\xampp\mysql_start.bat" set "MYSQL_BAT=D:\xampp\mysql_start.bat"

title TranLoc SPA - Public Deploy (Chi Chay Khi Dang Mo)

rem 1. Tim PHP
set "PHP_BIN="
where php >nul 2>&1
if %errorlevel%==0 (
    set "PHP_BIN=php"
) else if exist "C:\xampp\php\php.exe" (
    set "PHP_BIN=C:\xampp\php\php.exe"
) else if exist "D:\xampp\php\php.exe" (
    set "PHP_BIN=D:\xampp\php\php.exe"
)
if not defined PHP_BIN (
    echo [LOI] Khong tim thay PHP. Vui long kiem tra lai XAMPP tai C:\xampp\php\php.exe
    pause
    exit /b 1
)

rem 2. Kiem tra va khoi dong MySQL (cong 3306)
netstat -an -p tcp | findstr /R /C:":3306 .*LISTENING" >nul
if %errorlevel%==0 (
    echo [OK] MySQL da san sang tren cong 3306.
    goto mysql_ready
)

if not exist "%MYSQL_BAT%" (
    echo [CANH BAO] Khong tim thay %MYSQL_BAT%. Hay dam bao MySQL da duoc bat trong XAMPP.
    goto mysql_ready
)

echo [..] Dang khoi dong MySQL...
start "MySQL - TranLoc SPA" "%MYSQL_BAT%"
set /a WAIT_DB=0

:wait_mysql
netstat -an -p tcp | findstr /R /C:":3306 .*LISTENING" >nul
if %errorlevel%==0 (
    echo [OK] MySQL da san sang tren cong 3306.
    goto mysql_ready
)
set /a WAIT_DB+=1
if %WAIT_DB% geq 10 (
    echo [CANH BAO] MySQL khoi dong cham hon du kien, van tiep tuc...
    goto mysql_ready
)
ping -n 2 127.0.0.1 >nul
goto wait_mysql

:mysql_ready
set "TL_PHP_BIN=%PHP_BIN%"
set "TL_APP_PORT=%APP_PORT%"
set "TL_APP_DIR=%~dp0"
set "TL_BAT_SELF=%~f0"

powershell -NoProfile -ExecutionPolicy Bypass -Command "$txt=[System.IO.File]::ReadAllText($env:TL_BAT_SELF,[System.Text.Encoding]::UTF8); $m='<#__PS'+'__#>'; $i=$txt.IndexOf($m); if($i -ge 0){ & ([ScriptBlock]::Create($txt.Substring($i+$m.Length))) }"
set "TUNNEL_EXIT=%errorlevel%"

if "%TUNNEL_EXIT%"=="0" exit /b 0
echo.
echo Da dung tunnel - ma thoat %TUNNEL_EXIT%.
pause
exit /b %TUNNEL_EXIT%

<#__PS__#>
$ErrorActionPreference = 'Stop'
$phpBin = $env:TL_PHP_BIN
$port   = [int]$env:TL_APP_PORT
$appDir = $env:TL_APP_DIR.TrimEnd('\')
$pubDir = Join-Path $appDir 'public'

$pidFile = Join-Path $env:TEMP ("tl_webspa_pids_" + $PID + ".txt")
$trackedPids = New-Object System.Collections.Generic.List[int]

function Register-TrackedPid([int]$procId) {
    if ($procId -le 0) { return }
    if (-not $trackedPids.Contains($procId)) {
        $trackedPids.Add($procId)
    }
    try {
        [System.IO.File]::WriteAllLines($pidFile, ($trackedPids | ForEach-Object { [string]$_ }))
    } catch {}
}

function Stop-TrackedProcesses {
    foreach ($id in $trackedPids) {
        Stop-Process -Id $id -Force -ErrorAction SilentlyContinue
    }
    if (Test-Path -LiteralPath $pidFile) {
        Remove-Item -LiteralPath $pidFile -Force -ErrorAction SilentlyContinue
    }
}

function Stop-StaleWebSpaInstances([int]$targetPort) {
    try {
        $procs = Get-CimInstance Win32_Process -ErrorAction SilentlyContinue
        foreach ($p in $procs) {
            if ($p.ProcessId -eq $PID) { continue }
            $cmd = [string]$p.CommandLine
            if (-not $cmd) { continue }
            $isStalePhp = ($p.Name -ieq 'php.exe' -and $cmd -match [regex]::Escape("127.0.0.1:$targetPort"))
            $isStaleCf  = ($p.Name -ieq 'cloudflared.exe' -and $cmd -match [regex]::Escape("http://127.0.0.1:$targetPort"))
            $isStaleSsh = ($p.Name -ieq 'ssh.exe' -and $cmd -match [regex]::Escape("80:127.0.0.1:$targetPort"))
            if ($isStalePhp -or $isStaleCf -or $isStaleSsh) {
                Stop-Process -Id ([int]$p.ProcessId) -Force -ErrorAction SilentlyContinue
            }
        }
    } catch {}
}

function Start-CloseWatchdog {
    try {
        [System.IO.File]::WriteAllText($pidFile, '')
        $env:TL_WD_PARENT = [string]$PID
        $env:TL_WD_FILE   = $pidFile
        $wdScript = @'
Wait-Process -Id ([int]$env:TL_WD_PARENT) -ErrorAction SilentlyContinue
if (Test-Path -LiteralPath $env:TL_WD_FILE) {
    foreach ($l in (Get-Content -LiteralPath $env:TL_WD_FILE -ErrorAction SilentlyContinue)) {
        if ($l -match '^[0-9]+$') { Stop-Process -Id ([int]$l) -Force -ErrorAction SilentlyContinue }
    }
    Remove-Item -LiteralPath $env:TL_WD_FILE -Force -ErrorAction SilentlyContinue
}
'@
        $wdEnc = [Convert]::ToBase64String([System.Text.Encoding]::Unicode.GetBytes($wdScript))
        Start-Process -FilePath 'powershell.exe' -ArgumentList '-NoProfile', '-WindowStyle', 'Hidden', '-EncodedCommand', $wdEnc | Out-Null
    } catch {}
}

function Read-SharedText([string]$path) {
    if (-not (Test-Path -LiteralPath $path)) { return '' }
    $fs = $null
    $sr = $null
    try {
        $fs = [System.IO.File]::Open($path, [System.IO.FileMode]::Open, [System.IO.FileAccess]::Read, [System.IO.FileShare]::ReadWrite)
        $sr = New-Object System.IO.StreamReader($fs, [System.Text.Encoding]::UTF8, $true)
        return $sr.ReadToEnd()
    } catch {
        return ''
    } finally {
        if ($sr) { $sr.Dispose() }
        if ($fs) { $fs.Dispose() }
    }
}

function Test-PortListening([int]$p) {
    $client = New-Object System.Net.Sockets.TcpClient
    try {
        $iar = $client.BeginConnect('127.0.0.1', $p, $null, $null)
        if ($iar.AsyncWaitHandle.WaitOne(250, $false)) {
            $client.EndConnect($iar)
            return $true
        }
        return $false
    } catch {
        return $false
    } finally {
        $client.Close()
    }
}

function Resolve-CloudflaredBinary([string]$projectDir) {
    $cmd = Get-Command 'cloudflared' -ErrorAction SilentlyContinue
    if ($cmd -and $cmd.Source -and (Test-Path -LiteralPath $cmd.Source)) {
        return $cmd.Source
    }

    $localApp = [Environment]::GetFolderPath('LocalApplicationData')
    if (-not $localApp -and $env:LOCALAPPDATA) { $localApp = $env:LOCALAPPDATA }

    $candidates = @()
    if ($localApp) {
        $candidates += (Join-Path (Join-Path $localApp 'cloudflared') 'cloudflared.exe')
        $candidates += (Join-Path (Join-Path (Join-Path $localApp 'Microsoft') 'WinGet\Links') 'cloudflared.exe')
    }
    $candidates += (Join-Path $projectDir 'cloudflared.exe')
    if ($env:ProgramFiles) {
        $candidates += (Join-Path (Join-Path $env:ProgramFiles 'cloudflared') 'cloudflared.exe')
    }
    if (${env:ProgramFiles(x86)}) {
        $candidates += (Join-Path (Join-Path ${env:ProgramFiles(x86)} 'cloudflared') 'cloudflared.exe')
    }

    foreach ($c in $candidates) {
        if ($c -and (Test-Path -LiteralPath $c)) { return $c }
    }

    $targetDir = if ($localApp) { Join-Path $localApp 'cloudflared' } else { $projectDir }
    $targetExe = Join-Path $targetDir 'cloudflared.exe'
    $dlUrl = 'https://github.com/cloudflare/cloudflared/releases/latest/download/cloudflared-windows-amd64.exe'

    Write-Host '[..] Chua co cloudflared.exe, dang tu dong tai ban chinh thuc tu Cloudflare...' -ForegroundColor Cyan
    try {
        if (-not (Test-Path -LiteralPath $targetDir)) {
            [System.IO.Directory]::CreateDirectory($targetDir) | Out-Null
        }
        try {
            [Net.ServicePointManager]::SecurityProtocol = [Net.ServicePointManager]::SecurityProtocol -bor [Net.SecurityProtocolType]::Tls12
        } catch {}

        $curlBin = Join-Path $env:SystemRoot 'System32\curl.exe'
        if (Test-Path -LiteralPath $curlBin) {
            & $curlBin -fsSL --retry 2 -o $targetExe $dlUrl
        }
        if (-not (Test-Path -LiteralPath $targetExe) -or ((Get-Item -LiteralPath $targetExe).Length -lt 1000000)) {
            Invoke-WebRequest -Uri $dlUrl -OutFile $targetExe -UseBasicParsing
        }
        if ((Test-Path -LiteralPath $targetExe) -and ((Get-Item -LiteralPath $targetExe).Length -gt 1000000)) {
            Write-Host "[OK] Da tai xong cloudflared.exe vao: $targetExe" -ForegroundColor Green
            return $targetExe
        }
    } catch {
        Write-Host ("[CANH BAO] Khong tai duoc cloudflared.exe (" + $_.Exception.Message + ").") -ForegroundColor Yellow
    }

    return $null
}

function Read-TunnelTokenFromEnv([string]$projectDir) {
    $envPath = Join-Path $projectDir '.env'
    if (-not (Test-Path -LiteralPath $envPath)) { return '' }
    foreach ($line in (Get-Content -LiteralPath $envPath -Encoding UTF8 -ErrorAction SilentlyContinue)) {
        $trimmed = ($line + '').Trim()
        if ($trimmed -eq '' -or $trimmed.StartsWith('#')) { continue }
        if ($trimmed -match '^CLOUDFLARE_TUNNEL_TOKEN\s*=\s*(.+)$') {
            $val = $Matches[1].Trim()
            if ($val.Length -ge 2 -and (($val.StartsWith('"') -and $val.EndsWith('"')) -or ($val.StartsWith("'") -and $val.EndsWith("'")))) {
                $val = $val.Substring(1, $val.Length - 2)
            }
            return $val.Trim()
        }
    }
    return ''
}

function Show-PublicBanner([string]$url, [string]$provider) {
    try { Set-Clipboard -Value $url } catch {}
    Write-Host ''
    Write-Host '====================================================================' -ForegroundColor DarkYellow
    Write-Host ("  LINK WEB CONG KHAI ($provider) - DA COPY SAN VAO CLIPBOARD") -ForegroundColor Green
    Write-Host ''
    Write-Host ("    >>>  $url  <<<") -ForegroundColor Cyan
    Write-Host ''
    Write-Host '  Chi can nhan Ctrl + V de gui link nay cho nguoi khac truy cap.' -ForegroundColor White
    Write-Host "  Local:   http://localhost:$port" -ForegroundColor Gray
    Write-Host '  TAT WEB: Nhan Ctrl + C hoac bam nut [X] dong cua so nay' -ForegroundColor Yellow
    Write-Host '           -> tunnel & web server se tat ngay lap tuc.' -ForegroundColor Yellow
    Write-Host '====================================================================' -ForegroundColor DarkYellow
    Write-Host ''
}

$phpProc = $null

try {
    Start-CloseWatchdog
    Stop-StaleWebSpaInstances $port
    Start-Sleep -Milliseconds 200

    if (Test-PortListening $port) {
        Write-Host "[LOI] Cong $port dang bi ung dung khac chiem dung." -ForegroundColor Red
        exit 1
    }

    Write-Host "[..] Dang khoi dong PHP Web Server tai http://127.0.0.1:$port ..." -ForegroundColor Cyan
    $phpProc = Start-Process -FilePath $phpBin `
        -ArgumentList '-S', "127.0.0.1:$port", '-t', $pubDir `
        -WorkingDirectory $appDir `
        -WindowStyle Hidden `
        -PassThru
    Register-TrackedPid $phpProc.Id

    $ready = $false
    for ($i = 0; $i -lt 20; $i++) {
        if (Test-PortListening $port) { $ready = $true; break }
        if ($phpProc.HasExited) { break }
        Start-Sleep -Milliseconds 250
    }
    if (-not $ready) {
        Write-Host "[LOI] Khong khoi dong duoc PHP Web Server tren cong $port." -ForegroundColor Red
        exit 1
    }
    Write-Host "[OK] PHP Web Server da san sang tren cong $port." -ForegroundColor Green

    $cfBin   = Resolve-CloudflaredBinary $appDir
    $cfToken = Read-TunnelTokenFromEnv $appDir

    if ($cfBin -and $cfToken -ne '') {
        Write-Host '[OK] Phat hien CLOUDFLARE_TUNNEL_TOKEN -> chay Cloudflare Named Tunnel co dinh...' -ForegroundColor Green
        Write-Host '     TAT WEB: Nhan Ctrl + C hoac dong [X] cua so nay.' -ForegroundColor Yellow
        $namedProc = Start-Process -FilePath $cfBin `
            -ArgumentList 'tunnel', '--no-autoupdate', 'run', '--token', $cfToken `
            -NoNewWindow `
            -PassThru
        Register-TrackedPid $namedProc.Id
        while (-not $namedProc.HasExited) {
            Start-Sleep -Milliseconds 400
        }
        exit $namedProc.ExitCode
    }

    $hit429 = $false
    $publicUrl = $null

    if ($cfBin) {
        Write-Host '[..] Dang khoi dong Cloudflare Quick Tunnel...' -ForegroundColor Cyan

        $cfOut = Join-Path $env:TEMP ("tl_cf_out_" + $PID + ".log")
        $cfErr = Join-Path $env:TEMP ("tl_cf_err_" + $PID + ".log")
        $cfProc = $null

        try {
            $cfProc = Start-Process -FilePath $cfBin `
                -ArgumentList 'tunnel', '--no-autoupdate', '--url', "http://127.0.0.1:$port" `
                -RedirectStandardOutput $cfOut `
                -RedirectStandardError $cfErr `
                -WindowStyle Hidden `
                -PassThru
            Register-TrackedPid $cfProc.Id

            $printedPos = 0
            $announced = $false
            $registered = $false
            $urlSeenAt = $null

            while ($true) {
                $raw = Read-SharedText $cfErr
                if ($raw.Length -gt $printedPos) {
                    $chunk = $raw.Substring($printedPos)
                    $printedPos = $raw.Length

                    if (-not $publicUrl -and ($raw -match 'https://[a-z0-9-]+\.trycloudflare\.com')) {
                        $publicUrl = $Matches[0]
                        $urlSeenAt = Get-Date
                    }
                    if ($raw -match 'Registered tunnel connection|Connection .* registered') {
                        $registered = $true
                    }
                    if ($raw -match 'failed with status 429|Tunnelstore request failed') {
                        $hit429 = $true
                        break
                    }
                    if ($announced) {
                        foreach ($line in ($chunk -split "`r?`n")) {
                            if ($line -match 'ERR|WRN|Registered tunnel connection') {
                                Write-Host $line -ForegroundColor Gray
                            }
                        }
                    }
                }

                if ($publicUrl -and -not $announced) {
                    if ($registered -or ((Get-Date) - $urlSeenAt).TotalSeconds -ge 3) {
                        Show-PublicBanner $publicUrl 'Cloudflare Tunnel'
                        $announced = $true
                    }
                }

                if ($cfProc.HasExited) {
                    break
                }
                Start-Sleep -Milliseconds 300
            }
        } finally {
            if ($cfProc -and -not $cfProc.HasExited) {
                Stop-Process -Id $cfProc.Id -Force -ErrorAction SilentlyContinue
            }
            Remove-Item -LiteralPath $cfOut, $cfErr -Force -ErrorAction SilentlyContinue
        }

        if ($publicUrl -and -not $hit429) {
            exit 0
        }
    }

    Write-Host ''
    if (-not $cfBin) {
        Write-Host '[CANH BAO] Chua co cloudflared.exe va khong tai duoc luc nay.' -ForegroundColor Yellow
    } elseif ($hit429) {
        Write-Host '[CANH BAO] Cloudflare Quick Tunnel (khong tai khoan) dang bi gioi han 429 tu phia Cloudflare.' -ForegroundColor Yellow
    } else {
        Write-Host '[CANH BAO] Cloudflare Quick Tunnel khong tao duoc link luc nay.' -ForegroundColor Yellow
    }
    Write-Host '  -> De dung Cloudflare vinh vien khong bi 429 & co domain rieng:' -ForegroundColor Gray
    Write-Host '     Them dong CLOUDFLARE_TUNNEL_TOKEN=<token> vao file .env roi chay lai file nay.' -ForegroundColor Gray
    Write-Host ''
    Write-Host '[..] Dang tu dong chuyen sang kenh du phong SSH Tunnel (localhost.run) de tao link ngay...' -ForegroundColor Cyan

    $sshCmd = (Get-Command ssh -ErrorAction SilentlyContinue).Source
    if (-not $sshCmd -and (Test-Path -LiteralPath 'C:\Windows\System32\OpenSSH\ssh.exe')) {
        $sshCmd = 'C:\Windows\System32\OpenSSH\ssh.exe'
    }
    if (-not $sshCmd) {
        Write-Host '[LOI] Khong tim thay ssh.exe de mo tunnel du phong.' -ForegroundColor Red
        exit 1
    }

    $sshOut = Join-Path $env:TEMP ("tl_ssh_out_" + $PID + ".log")
    $sshErr = Join-Path $env:TEMP ("tl_ssh_err_" + $PID + ".log")
    $sshProc = $null

    try {
        $sshProc = Start-Process -FilePath $sshCmd `
            -ArgumentList '-T', '-o', 'StrictHostKeyChecking=no', '-o', 'BatchMode=yes', '-o', 'ServerAliveInterval=30', '-R', "80:127.0.0.1:$port", 'nokey@localhost.run' `
            -RedirectStandardOutput $sshOut `
            -RedirectStandardError $sshErr `
            -WindowStyle Hidden `
            -PassThru
        Register-TrackedPid $sshProc.Id

        $sshUrl = $null
        while ($true) {
            if (-not $sshUrl) {
                $combined = (Read-SharedText $sshOut) + "`n" + (Read-SharedText $sshErr)
                if ($combined -match 'https://[a-z0-9.-]+\.lhr\.life') {
                    $sshUrl = $Matches[0]
                    Start-Sleep -Seconds 2
                    Show-PublicBanner $sshUrl 'SSH Tunnel du phong (localhost.run)'
                }
            }
            if ($sshProc.HasExited) {
                if (-not $sshUrl) {
                    Write-Host '[LOI] Kenh du phong localhost.run da dong dot ngot.' -ForegroundColor Red
                    $errDump = Read-SharedText $sshErr
                    if ($errDump) { Write-Host $errDump -ForegroundColor DarkGray }
                    exit 1
                }
                Write-Host '[CANH BAO] Kenh tunnel vua ngat ket noi. Hay chay lai file bat de lay link moi.' -ForegroundColor Yellow
                break
            }
            Start-Sleep -Milliseconds 400
        }
    } finally {
        if ($sshProc -and -not $sshProc.HasExited) {
            Stop-Process -Id $sshProc.Id -Force -ErrorAction SilentlyContinue
        }
        Remove-Item -LiteralPath $sshOut, $sshErr -Force -ErrorAction SilentlyContinue
    }
} finally {
    Stop-TrackedProcesses
}
