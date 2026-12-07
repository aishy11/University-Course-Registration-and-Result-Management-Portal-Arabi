@echo off
cd /d "%~dp0"
if not exist "C:\xampp\php\php.exe" (
  echo ERROR: C:\xampp\php\php.exe was not found. Check your XAMPP installation.
  pause
  exit /b 1
)
"C:\xampp\php\php.exe" -S localhost:8000
pause
