@echo off
setlocal
chcp 65001 >nul
cd /d "%~dp0"
set "PHP_EXE=php"
if exist "C:\xampp\php\php.exe" set "PHP_EXE=C:\xampp\php\php.exe"
"%PHP_EXE%" -r "exit(PHP_VERSION_ID >= 80200 ? 0 : 1);"
if errorlevel 1 (
  echo Can PHP 8.2 tro len. Kiem tra C:\xampp\php\php.exe hoac PATH.
  pause
  exit /b 2
)
echo Mo http://127.0.0.1:8765/ trong trinh duyet. Nhan Ctrl+C de dung.
start "" /b cmd /c "timeout /t 2 /nobreak >nul & start http://127.0.0.1:8765/"
"%PHP_EXE%" -d opcache.enable_cli=0 -S 127.0.0.1:8765 -t tests/demo
if errorlevel 1 pause
