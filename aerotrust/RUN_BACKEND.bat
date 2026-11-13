@echo off
echo Starting AeroTrust Backend...
cd backend
call venv\Scripts\activate.bat
python -m app.main
pause
