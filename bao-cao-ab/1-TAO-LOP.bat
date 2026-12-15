@echo off
setlocal
chcp 65001 >nul
cd /d "%~dp0"
set "PHP_EXE=php"
if exist "C:\xampp\php\php.exe" set "PHP_EXE=C:\xampp\php\php.exe"
if exist "%~dp0..\..\..\php\php.exe" set "PHP_EXE=%~dp0..\..\..\php\php.exe"
"%PHP_EXE%" -r "exit(PHP_VERSION_ID >= 80200 ? 0 : 1);"
if errorlevel 1 (
  echo Can PHP CLI 8.2 tro len. Kiem tra XAMPP va PATH.
  pause
  exit /b 2
)
"%PHP_EXE%" "%~dp0demo.php" create
set "RC=%ERRORLEVEL%"
echo.
pause
exit /b %RC%
