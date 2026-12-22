@echo off
setlocal
echo ========================================
echo   Pushing CyberDesk to GitHub
echo ========================================

REM [0/6] Move to project folder
cd /d "C:\Users\HP\Documents\Audacity\cyberdesk" || (
    echo ERROR: Project folder not found.
    pause
    exit /b
)

REM [1/6] Verify Git repository
if not exist .git (
    echo ERROR: This folder is not a Git repository.
    echo Run: git init
    pause
    exit /b
)

REM [2/6] Verify remote
git remote get-url origin >nul 2>&1
if %errorlevel% neq 0 (
    echo Remote origin not set. Adding...
    git remote add origin https://github.com/mathengemuriithi/cyberdesk.git
)

REM [3/6] Status
echo [3/6] Checking status...
git status

REM [4/6] Stage
echo [4/6] Adding all changes...
git add .

REM [5/6] Commit
echo [5/6] Checking for changes...
git diff --cached --quiet
if %errorlevel% equ 0 (
    echo No changes to commit. Everything is up to date.
    pause
    exit /b
)

set /p commit_msg="Enter commit message: "
if "%commit_msg%"=="" set commit_msg=Automated update
git commit -m "%commit_msg%"

REM [6/6] Ensure branch and push
echo [6/6] Pushing to GitHub...
git branch --show-current >nul 2>&1
for /f "tokens=*" %%b in ('git branch --show-current') do set current_branch=%%b
if "%current_branch%"=="" (
    echo No branch detected. Renaming to main...
    git branch -M main
    set current_branch=main
)

git push -u origin %current_branch%

echo.
echo ========================================
echo   Push complete!
echo ========================================
pause
endlocal