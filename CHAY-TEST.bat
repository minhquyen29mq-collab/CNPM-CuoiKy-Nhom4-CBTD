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
"%PHP_EXE%" tests/run.php %*
set "CODE=%ERRORLEVEL%"
echo Exit code %CODE%
pause
exit /b %CODE%
