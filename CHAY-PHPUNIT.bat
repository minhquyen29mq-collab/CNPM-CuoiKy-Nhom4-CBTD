@echo off
setlocal
chcp 65001 >nul
cd /d "%~dp0"
set "PHP_EXE=php"
if exist "C:\xampp\php\php.exe" set "PHP_EXE=C:\xampp\php\php.exe"
"%PHP_EXE%" -v
if errorlevel 1 (
    echo Khong tim thay PHP. Mo CMD va dung duong dan toi php.exe trong XAMPP.
    pause
    exit /b 2
)
if not exist "vendor\bin\phpunit" (
    echo Hay chay composer install trong thu muc nay hoac dung goi Unit Test ngoai tuyen.
    pause
    exit /b 2
)
"%PHP_EXE%" vendor/bin/phpunit --testdox %*
set "CODE=%ERRORLEVEL%"
echo Exit code %CODE%
pause
exit /b %CODE%
