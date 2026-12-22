@echo off
rem # FILE: push.bat
cd /d "%~dp0"
if not exist .git git init
git remote get-url origin >nul 2>&1 || git remote add origin https://github.com/mathengemuriithi/cyberdesk.git
git add .
set "msg="
set /p msg=Commit message: 
if "%msg%"=="" set "msg=Update"
git commit -m "%msg%"
git branch -M main
git push origin main
pause
