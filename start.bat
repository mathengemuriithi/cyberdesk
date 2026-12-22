@echo off
rem # FILE: start.bat
cd /d "%~dp0"
start "" /b cmd /c "timeout /t 3 >nul & start http://127.0.0.1:8000"
php artisan serve --host=127.0.0.1 --port=8000
pause
