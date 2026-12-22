@'
@echo off
rem # FILE: start.bat
cd /d "%~dp0"
start "" http://127.0.0.1:8000
C:\xampp\php\php.exe artisan serve --host=127.0.0.1 --port=8000
pause
'@ | Set-Content .\start.bat -Encoding ASCII