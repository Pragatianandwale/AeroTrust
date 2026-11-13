# AeroTrust Setup Guide

Complete step-by-step guide to get AeroTrust running on your machine.

## Prerequisites

### Required Software
1. **Python 3.9+**
   - Download: https://www.python.org/downloads/
   - Verify: `python --version`

2. **Node.js 18+**
   - Download: https://nodejs.org/
   - Verify: `node --version` and `npm --version`

3. **MongoDB 6.0+**
   - Download: https://www.mongodb.com/try/download/community
   - Verify: `mongod --version`

## Step 1: Clone/Extract Project

```bash
cd aerotrust
```

## Step 2: MongoDB Setup

### Start MongoDB
```bash
# Windows
mongod

# Mac/Linux
sudo systemctl start mongod
```

### Create Database and Sample Data
```bash
mongosh

# In MongoDB shell:
use aerotrust

# Insert sample passenger
db.users.insertOne({
  user_id: "USR001",
  role: "passenger",
  pnr: "PNR123",
  phone: "9876543210"
})

# Insert sample admin (password: admin123)
db.users.insertOne({
  user_id: "ADM001",
  role: "admin",
  employee_id: "EMP778",
  organization: "IndiGo",
  password_hash: "$2b$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5NU7qL.Ry7Oi2"
})

# Insert sample flight
db.flights.insertOne({
  flight_id: "AI202",
  pnr_list: ["PNR123", "PNR456"],
  scheduled_departure: new Date("2026-03-10T14:00:00"),
  actual_departure: new Date("2026-03-10T15:10:00"),
  gate_id: "G4",
  status: "Delayed"
})

# Exit MongoDB shell
exit
```

## Step 3: Backend Setup

```bash
cd backend

# Create virtual environment
python -m venv venv

# Activate virtual environment
# Windows:
venv\Scripts\activate
# Mac/Linux:
source venv/bin/activate

# Install dependencies
pip install -r requirements.txt

# Verify .env file exists
# Edit if needed (MongoDB URL, JWT secret, etc.)

# Run backend server
python -m app.main
```

Backend should now be running on **http://localhost:8000**

Test it: Open http://localhost:8000 in browser - you should see:
```json
{
  "message": "AeroTrust API - Aviation Compensation Platform",
  "version": "1.0.0",
  "status": "operational"
}
```

## Step 4: Frontend Setup

Open a **new terminal** (keep backend running):

```bash
cd aerotrust/frontend

# Install dependencies
npm install

# Run development server
npm run dev
```

Frontend should now be running on **http://localhost:3000**

## Step 5: Test the Application

### Test Passenger Login
1. Open http://localhost:3000
2. Click "Passenger" tab
3. Enter:
   - PNR: `PNR123`
   - Phone: `9876543210`
4. Click "Login"
5. You should see the Passenger Dashboard

### Test One-Click Claim
1. In Passenger Dashboard, click "🚀 One-Click Claim"
2. Wait for AI processing
3. View the generated claim with:
   - Fault type
   - Payout amount
   - AI verification timeline

### Test Admin Login
1. Logout and return to login page
2. Click "Admin" tab
3. Enter:
   - Employee ID: `EMP778`
   - Organization: `IndiGo`
   - Password: `admin123`
4. Click "Login"
5. You should see the Admin Dashboard

### Test Payment Authorization
1. In Admin Dashboard, view pending claims
2. Click "Authorize Payment" on a claim
3. Logout and login as passenger
4. Generate claim again - you should see UPI QR code

## Troubleshooting

### MongoDB Connection Error
```
Error: MongoServerError: connect ECONNREFUSED
```
**Solution**: Make sure MongoDB is running (`mongod`)

### Port Already in Use
```
Error: Port 8000 is already in use
```
**Solution**: Kill the process using the port or change port in code

### Module Not Found (Python)
```
ModuleNotFoundError: No module named 'fastapi'
```
**Solution**: Make sure virtual environment is activated and dependencies installed

### Module Not Found (Node)
```
Error: Cannot find module 'react'
```
**Solution**: Run `npm install` in frontend directory

### CORS Error
```
Access to fetch blocked by CORS policy
```
**Solution**: Make sure backend is running and CORS is configured correctly

## Demo Credentials

### Passenger
- PNR: `PNR123`
- Phone: `9876543210`

### Admin
- Employee ID: `EMP778`
- Organization: `IndiGo`
- Password: `admin123`

## Next Steps

1. **Add More Sample Data**: Insert more flights and users
2. **Customize**: Modify payout amounts, fault types, etc.
3. **Deploy**: Follow deployment guide for production
4. **Integrate Real AI**: Replace simulated AI with real models

## Support

If you encounter issues:
1. Check all services are running (MongoDB, Backend, Frontend)
2. Check console logs for errors
3. Verify sample data is inserted correctly
4. Ensure all dependencies are installed

## Quick Start Script

For convenience, you can create a startup script:

**start.sh** (Mac/Linux):
```bash
#!/bin/bash
# Start MongoDB
mongod &

# Start Backend
cd backend
source venv/bin/activate
python -m app.main &

# Start Frontend
cd ../frontend
npm run dev
```

**start.bat** (Windows):
```batch
@echo off
start mongod
cd backend
call venv\Scripts\activate
start python -m app.main
cd ..\frontend
npm run dev
```

---

**You're all set! 🚀**
