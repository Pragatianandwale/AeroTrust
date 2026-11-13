@echo off
echo ========================================
echo AeroTrust Setup and Run Script
echo ========================================
echo.

echo [Step 1/5] Checking Python...
where python >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Python not found! Please install Python 3.11 or 3.12
    pause
    exit /b 1
)
python --version

echo.
echo [Step 2/5] Setting up Backend...
cd backend

if not exist venv (
    echo Creating virtual environment...
    python -m venv venv
)

echo Activating virtual environment...
call venv\Scripts\activate.bat

echo Installing minimal dependencies...
pip install --upgrade pip
pip install fastapi uvicorn pymongo requests python-dotenv

echo.
echo Testing backend imports...
python -c "import fastapi; print('✓ FastAPI OK')"
python -c "import uvicorn; print('✓ Uvicorn OK')"
python -c "import pymongo; print('✓ MongoDB OK')"

cd ..

echo.
echo [Step 3/5] Checking Node.js...
where node >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Node.js not found! Please install Node.js from nodejs.org
    pause
    exit /b 1
)
node --version
npm --version

echo.
echo [Step 4/5] Setting up Frontend...
cd frontend

if not exist node_modules (
    echo Installing frontend dependencies...
    call npm install
) else (
    echo Frontend dependencies already installed
)

cd ..

echo.
echo [Step 5/5] Setup Complete!
echo ========================================
echo.
echo To run the application:
echo.
echo 1. Start MongoDB (in a separate terminal):
echo    mongod
echo.
echo 2. Start Backend (in a separate terminal):
echo    cd aerotrust\backend
echo    venv\Scripts\activate
echo    python -m app.main
echo.
echo 3. Start Frontend (in a separate terminal):
echo    cd aerotrust\frontend
echo    npm run dev
echo.
echo 4. Open: http://localhost:3000
echo.
echo ========================================
pause
