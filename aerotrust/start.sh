#!/bin/bash

echo "========================================"
echo "Starting AeroTrust Platform"
echo "========================================"
echo ""

# Function to cleanup on exit
cleanup() {
    echo ""
    echo "Stopping services..."
    kill $MONGO_PID $BACKEND_PID $FRONTEND_PID 2>/dev/null
    echo "All services stopped."
    exit 0
}

trap cleanup SIGINT SIGTERM

echo "[1/3] Starting MongoDB..."
mongod &
MONGO_PID=$!
sleep 3

echo "[2/3] Starting Backend (FastAPI)..."
cd backend
source venv/bin/activate
python -m app.main &
BACKEND_PID=$!
cd ..
sleep 5

echo "[3/3] Starting Frontend (React)..."
cd frontend
npm run dev &
FRONTEND_PID=$!
cd ..

echo ""
echo "========================================"
echo "AeroTrust is running!"
echo "========================================"
echo ""
echo "Backend: http://localhost:8000"
echo "Frontend: http://localhost:3000"
echo ""
echo "Press Ctrl+C to stop all services..."

# Wait for user interrupt
wait
