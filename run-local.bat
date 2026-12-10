@echo off
setlocal
chcp 65001 >nul
cd /d "%~dp0"

set "APP_PORT=8082"
set "APP_URL=http://localhost:%APP_PORT%"
set "MYSQL_BAT=C:\xampp\mysql_start.bat"

title TranLoc SPA - Local (%APP_URL%)

rem 1. Tim trinh thuc thi PHP
set "PHP_BIN="
where php >nul 2>&1
if %errorlevel%==0 (
    set "PHP_BIN=php"
) else if exist "C:\xampp\php\php.exe" (
    set "PHP_BIN=C:\xampp\php\php.exe"
)

if not defined PHP_BIN (
    echo [LOI] Khong tim thay PHP. Vui long kiem tra lai XAMPP tai C:\xampp\php\php.exe
    pause
    exit /b 1
)

rem 2. Kiem tra va khoi dong MySQL (cong 3306) neu chua chay
netstat -an -p tcp | findstr /R /C:":3306 .*LISTENING" >nul
if %errorlevel%==0 (
    echo [OK] MySQL da dang chay tren cong 3306.
    goto mysql_ready
)

if not exist "%MYSQL_BAT%" (
    echo [CANH BAO] Khong tim thay %MYSQL_BAT%. Hay bat MySQL thu cong trong XAMPP.
    goto mysql_ready
)

echo [..] Dang khoi dong MySQL...
start "MySQL - TranLoc SPA" "%MYSQL_BAT%"
set /a WAIT_COUNT=0

:wait_mysql
netstat -an -p tcp | findstr /R /C:":3306 .*LISTENING" >nul
if %errorlevel%==0 (
    echo [OK] MySQL da san sang tren cong 3306.
    goto mysql_ready
)
set /a WAIT_COUNT+=1
if %WAIT_COUNT% geq 10 (
    echo [CANH BAO] MySQL khoi dong cham hon du kien, van tiep tuc mo web...
    goto mysql_ready
)
ping -n 2 127.0.0.1 >nul
goto wait_mysql

:mysql_ready
rem 3. Kiem tra cong 8082 da duoc su dung chua
netstat -an -p tcp | findstr /R /C:":%APP_PORT% .*LISTENING" >nul
if %errorlevel%==0 (
    echo [OK] Cong %APP_PORT% da dang hoat dong. Dang mo trinh duyet...
    start %APP_URL%
    echo.
    echo Nhan phim bat ky de dong cua so nay.
    pause >nul
    exit /b 0
)

echo.
echo ========================================================
echo   TranLoc SPA dang khoi chay tai: %APP_URL%
echo   Nhan Ctrl + C trong cua so nay de tat web server.
echo ========================================================
echo.

rem Mo trinh duyet sau ~2 giay de PHP server kip lang nghe
start "" /b cmd /c "ping -n 3 127.0.0.1 >nul & start %APP_URL%"

"%PHP_BIN%" -S localhost:%APP_PORT% -t public
set "EXIT_CODE=%errorlevel%"
if not "%EXIT_CODE%"=="0" (
    echo.
    echo [LOI] Web server da dung voi ma loi %EXIT_CODE%.
    pause
    exit /b %EXIT_CODE%
)
