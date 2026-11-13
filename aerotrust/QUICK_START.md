# AeroTrust Quick Start Guide

Get AeroTrust running in 5 minutes!

## Prerequisites Check

```bash
# Check Python
python --version  # Should be 3.9+

# Check Node.js
node --version    # Should be 18+

# Check MongoDB
mongod --version  # Should be 6.0+
```

If any are missing, install them first.

## Step 1: Start MongoDB (1 minute)

```bash
# Start MongoDB server
mongod

# Keep this terminal open
```

## Step 2: Setup Database (1 minute)

Open a new terminal:

```bash
# Connect to MongoDB
mongosh

# Run these commands:
use aerotrust

db.users.insertOne({
  user_id: "USR001",
  role: "passenger",
  pnr: "PNR123",
  phone: "9876543210"
})

db.users.insertOne({
  user_id: "ADM001",
  role: "admin",
  employee_id: "EMP778",
  organization: "IndiGo",
  password_hash: "$2b$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5NU7qL.Ry7Oi2"
})

db.flights.insertOne({
  flight_id: "AI202",
  pnr_list: ["PNR123", "PNR456"],
  scheduled_departure: new Date("2026-03-10T14:00:00"),
  actual_departure: new Date("2026-03-10T15:10:00"),
  gate_id: "G4",
  status: "Delayed"
})

exit
```

## Step 3: Start Backend (1 minute)

Open a new terminal:

```bash
cd aerotrust/backend

# Create virtual environment
python -m venv venv

# Activate it
# Windows:
venv\Scripts\activate
# Mac/Linux:
source venv/bin/activate

# Install dependencies
pip install -r requirements.txt

# Start server
python -m app.main

# Backend running on http://localhost:8000
```

## Step 4: Start Frontend (2 minutes)

Open a new terminal:

```bash
cd aerotrust/frontend

# Install dependencies
npm install

# Start dev server
npm run dev

# Frontend running on http://localhost:3000
```

## Step 5: Test It!

Open browser: **http://localhost:3000**

### Test Passenger Flow:
1. Click "Passenger" tab
2. Enter PNR: `PNR123`, Phone: `9876543210`
3. Click "Login"
4. Click "🚀 One-Click Claim"
5. View results!

### Test Admin Flow:
1. Logout
2. Click "Admin" tab
3. Enter Employee ID: `EMP778`, Organization: `IndiGo`, Password: `admin123`
4. Click "Login"
5. View claims and evidence feed

## Troubleshooting

### MongoDB not starting?
```bash
# Windows: Check if service is running
# Mac/Linux: 
sudo systemctl start mongod
```

### Port 8000 already in use?
```bash
# Find and kill the process
# Windows:
netstat -ano | findstr :8000
taskkill /PID <PID> /F

# Mac/Linux:
lsof -ti:8000 | xargs kill -9
```

### Module not found?
```bash
# Backend:
pip install -r requirements.txt

# Frontend:
npm install
```

## Demo Credentials

**Passenger:**
- PNR: `PNR123`
- Phone: `9876543210`

**Admin:**
- Employee ID: `EMP778`
- Organization: `IndiGo`
- Password: `admin123`

## Next Steps

- Read [SETUP_GUIDE.md](SETUP_GUIDE.md) for detailed setup
- Read [DEMO_SCRIPT.md](DEMO_SCRIPT.md) for demo instructions
- Check [docs/](docs/) for API and architecture docs

---

**You're ready to go! 🚀**
