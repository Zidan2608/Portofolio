@echo off
REM Starts MySQL and Apache for the SMS app, then opens it in the browser.
REM Run this whenever the machine reboots or the services are not running.
REM
REM Laragon's own "Start All" does not launch these on this machine, and
REM httpd.exe -k start fails because Apache is not registered as a Windows
REM service, so the servers are started directly instead.

set LARAGON=C:\laragon
set MYSQL_BIN=%LARAGON%\bin\mysql\mysql-8.4.3-winx64\bin
set MYSQL_CNF=%LARAGON%\bin\mysql\mysql-8.4.3-winx64\my.ini
set HTTPD_BIN=%LARAGON%\bin\apache\httpd-2.4.62-240904-win64-VS17\bin
set HTTPD_CONF=%LARAGON%\bin\apache\httpd-2.4.62-240904-win64-VS17\conf\httpd.conf

REM --- MySQL -------------------------------------------------------------
netstat -ano | findstr ":3306 " | findstr "LISTENING" >nul
if errorlevel 1 (
    echo Starting MySQL...
    start "" /b "%MYSQL_BIN%\mysqld.exe" --defaults-file="%MYSQL_CNF%" --console
) else (
    echo MySQL is already running.
)

REM --- Apache ------------------------------------------------------------
netstat -ano | findstr ":80 " | findstr "LISTENING" >nul
if errorlevel 1 (
    echo Starting Apache...
    start "" /b "%HTTPD_BIN%\httpd.exe" -f "%HTTPD_CONF%"
) else (
    echo Apache is already running.
)

REM --- Wait for MySQL to accept connections before opening the browser ----
set /a WAITED=0
:WAIT_LOOP
netstat -ano | findstr ":3306 " | findstr "LISTENING" >nul
if not errorlevel 1 goto OPEN_BROWSER
if %WAITED% GEQ 30 (
    echo MySQL did not start in time. Check C:\laragon\data\mysql-8.4\mysqld.log
    exit /b 1
)
REM `timeout` needs an interactive console, so delay via ping instead.
ping -n 2 127.0.0.1 >nul
set /a WAITED+=1
goto WAIT_LOOP

:OPEN_BROWSER
echo Opening http://sms.test/
start "" "http://sms.test/"
endlocal
