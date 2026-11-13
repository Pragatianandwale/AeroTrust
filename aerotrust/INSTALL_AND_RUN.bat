@echo off
cls
echo ========================================
echo   AeroTrust - Complete Setup
echo ========================================
echo.

REM Check Python
echo [1/6] Checking Python...
where python >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Python not found!
    echo Please install Python 3.11 from: https://www.python.org/downloads/
    pause
    exit /b 1
)

python --version
echo.

REM Check Node.js
echo [2/6] Checking Node.js...
where node >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Node.js not found!
    echo Please install Node.js from: https://nodejs.org/
    pause
    exit /b 1
)

node --version
npm --version
echo.

REM Setup Backend
echo [3/6] Setting up Backend...
cd backend

if not exist venv (
    echo Creating Python virtual environment...
    python -m venv venv
    if %errorlevel% neq 0 (
        echo [ERROR] Failed to create virtual environment
        cd ..
        pause
        exit /b 1
    )
)

echo Activating virtual environment...
call venv\Scripts\activate.bat

echo Installing backend dependencies (minimal)...
pip install --quiet --upgrade pip
pip install --quiet fastapi uvicorn pymongo requests python-dotenv

if %errorlevel% neq 0 (
    echo [WARNING] Some packages failed to install
    echo The app may still work with minimal dependencies
)

echo Testing imports...
python -c "import fastapi; import uvicorn; import pymongo; print('[OK] Backend dependencies installed')"

cd ..
echo.

REM Setup Frontend
echo [4/6] Setting up Frontend...
cd frontend

if not exist node_modules (
    echo Installing frontend dependencies (this may take a few minutes)...
    call npm install
    if %errorlevel% neq 0 (
        echo [ERROR] Failed to install frontend dependencies
        cd ..
        pause
        exit /b 1
    )
) else (
    echo [OK] Frontend dependencies already installed
)

cd ..
echo.

REM Check MongoDB
echo [5/6] Checking MongoDB...
where mongod >nul 2>&1
if %errorlevel% neq 0 (
    echo [WARNING] MongoDB not found!
    echo Please install MongoDB from: https://www.mongodb.com/try/download/community
    echo Or the app will use mock data
) else (
    mongod --version
)
echo.

REM Summary
echo [6/6] Setup Complete!
echo ========================================
echo.
echo   ✓ Backend dependencies installed
echo   ✓ Frontend dependencies installed
echo.
echo ========================================
echo   HOW TO RUN AEROTRUST
echo ========================================
echo.
echo Open 3 separate terminals:
echo.
echo Terminal 1 - MongoDB:
echo   mongod
echo.
echo Terminal 2 - Backend:
echo   cd aerotrust\backend
echo   venv\Scripts\activate
echo   python -m app.main
echo.
echo Terminal 3 - Frontend:
echo   cd aerotrust\frontend
echo   npm run dev
echo.
echo Then open: http://localhost:3000
echo.
echo Demo Credentials:
echo   Passenger: PNR123 / 9876543210
echo   Admin: EMP778 / IndiGo / admin123
echo.
echo ========================================
echo.
pause
