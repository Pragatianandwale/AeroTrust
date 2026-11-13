@echo off
echo ========================================
echo Starting AeroTrust Platform
echo ========================================
echo.

echo [1/3] Starting MongoDB...
start "MongoDB" mongod
timeout /t 3 /nobreak > nul

echo [2/3] Starting Backend (FastAPI)...
cd backend
start "AeroTrust Backend" cmd /k "venv\Scripts\activate && python -m app.main"
cd ..
timeout /t 5 /nobreak > nul

echo [3/3] Starting Frontend (React)...
cd frontend
start "AeroTrust Frontend" cmd /k "npm run dev"
cd ..

echo.
echo ========================================
echo AeroTrust is starting up!
echo ========================================
echo.
echo Backend: http://localhost:8000
echo Frontend: http://localhost:3000
echo.
echo Press any key to stop all services...
pause > nul

echo.
echo Stopping services...
taskkill /FI "WINDOWTITLE eq MongoDB*" /T /F > nul 2>&1
taskkill /FI "WINDOWTITLE eq AeroTrust Backend*" /T /F > nul 2>&1
taskkill /FI "WINDOWTITLE eq AeroTrust Frontend*" /T /F > nul 2>&1

echo All services stopped.
pause
