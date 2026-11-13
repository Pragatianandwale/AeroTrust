# ✈️ AeroTrust - AI-Powered Aviation Compensation Platform

**"AeroTrust replaces trust with proof."**

Instead of passengers requesting compensation, our system automatically proves liability using AI + cryptographic evidence and executes instant settlements. This is not just a platform—it's a new standard for aviation transparency.

## 🚀 Features

- **One-Click Claim**: Passengers generate claims instantly using PNR
- **AI-Powered Verification**: YOLOv8 + Whisper AI analyze delays automatically
  - ⭐ **Real trained Whisper models available** in `fine-tuning-whisper-on-atc-data/`
  - ⭐ **Real ATC audio dataset** ready for integration
- **Blockchain-like Ledger**: SHA-256 cryptographic proof of all evidence
- **Instant Settlements**: UPI QR code generation for immediate payment
- **Admin Dashboard**: Real-time evidence feed and claim management
- **Transparent Audit Trail**: Immutable ledger for complete transparency

**Note:** Currently using simulated AI for fast demo. Real trained models ready for production integration - see [INTEGRATION_GUIDE.md](INTEGRATION_GUIDE.md) and [ASSETS_INVENTORY.md](ASSETS_INVENTORY.md).

## 🏗️ Architecture

### Tech Stack
- **Frontend**: React.js + Tailwind CSS
- **Backend**: FastAPI (Python)
- **Database**: MongoDB
- **AI Models**: YOLOv8 (vision) + Whisper (audio) - simulated
- **Payment**: UPI QR Generator
- **Security**: SHA-256 hashing + JWT authentication

### Core Components
1. **Oracle Engine**: Logic-based AI that determines fault and payout
2. **Immutable Ledger**: Blockchain-inspired evidence storage
3. **Payment System**: Automated UPI QR generation
4. **Admin Panel**: Real-time monitoring and authorization

## 📁 Project Structure

```
aerotrust/
├── backend/                  # FastAPI Backend
│   ├── app/
│   │   ├── main.py          # Entry point
│   │   ├── config.py        # Configuration
│   │   ├── models/          # Data models
│   │   ├── routes/          # API endpoints
│   │   ├── services/        # Business logic
│   │   │   ├── oracle_engine.py  # 🔥 Core AI logic
│   │   │   ├── yolo_service.py
│   │   │   ├── whisper_service.py
│   │   │   ├── weather_service.py
│   │   │   ├── payment_service.py
│   │   │   └── hash_service.py
│   │   ├── database/        # MongoDB connection
│   │   ├── utils/           # Helpers
│   │   └── schemas/         # Request/Response validation
│   ├── requirements.txt
│   └── .env
│
├── frontend/                # React Frontend
│   ├── src/
│   │   ├── components/      # Reusable UI
│   │   ├── pages/           # Main screens
│   │   ├── services/        # API calls
│   │   ├── context/         # State management
│   │   └── routes/          # Routing
│   ├── package.json
│   └── tailwind.config.js
│
├── docs/                    # Documentation
│   ├── architecture.md
│   ├── api_endpoints.md
│   └── database_schema.md
│
└── README.md
```

## 🛠️ Installation & Setup

### Prerequisites
- Python 3.9+
- Node.js 18+
- MongoDB 6.0+

### Backend Setup

```bash
cd aerotrust/backend

# Create virtual environment
python -m venv venv
source venv/bin/activate  # On Windows: venv\Scripts\activate

# Install dependencies
pip install -r requirements.txt

# Configure environment
cp .env.example .env
# Edit .env with your MongoDB URL

# Run server
python -m app.main
# Server runs on http://localhost:8000
```

### Frontend Setup

```bash
cd aerotrust/frontend

# Install dependencies
npm install

# Run development server
npm run dev
# App runs on http://localhost:3000
```

### MongoDB Setup

```bash
# Start MongoDB
mongod

# Create database and sample data
mongosh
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
```

## 🎯 Usage

### Passenger Flow
1. Login with PNR + Phone Number
2. View flight details
3. Click "One-Click Claim"
4. View AI verification timeline
5. Receive UPI QR code after admin approval
6. Scan and receive payment

### Admin Flow
1. Login with Employee ID + Organization + Password
2. View live evidence feed (YOLO + Whisper logs)
3. Review pending claims
4. Click "Authorize Payment" for verified claims
5. System generates UPI QR for passenger

## 🧠 Oracle Engine Logic

The core AI engine determines fault and payout:

```python
# Logic Rules
if ground_activity > 45 min:
    fault = "Logistics Failure"
    
if whisper_transcript contains "crew delay":
    fault = "Crew Late"
    
if bad_weather:
    fault = "Weather"
    payout = 0  # Override

# Payout Map
Crew Late → ₹10,000
Fuel Delay → ₹7,500
Gate Block → ₹5,500
Weather → ₹0
```

## 🔒 Security Features

- JWT-based authentication
- bcrypt password hashing
- SHA-256 cryptographic evidence hashing
- Immutable ledger (no updates/deletes)
- CORS protection
- Input validation

## 📊 API Endpoints

- `POST /auth/login/passenger` - Passenger login
- `POST /auth/login/admin` - Admin login
- `GET /passenger/flight/{pnr}` - Get flight details
- `POST /claim/generate` - Generate claim
- `POST /claim/authorize` - Authorize payment
- `GET /admin/claims` - Get all claims
- `GET /admin/evidence-feed` - Live evidence feed
- `GET /ledger/view` - View immutable ledger

See [docs/api_endpoints.md](docs/api_endpoints.md) for full API documentation.

## 🗄️ Database Schema

### Collections
- **users**: Passenger and admin accounts
- **flights**: Flight information and delays
- **evidence_ledger**: Immutable AI evidence (SHA-256 hashed)
- **settlements**: Claims and payments

See [docs/database_schema.md](docs/database_schema.md) for detailed schema.

## 🎨 Demo Credentials

**Passenger:**
- PNR: `PNR123`
- Phone: `9876543210`

**Admin:**
- Employee ID: `EMP778`
- Organization: `IndiGo`
- Password: `admin123`

## 🚀 Deployment

### Docker (Optional)

```bash
# Build and run with Docker Compose
docker-compose up -d
```

### Production Checklist
- [ ] Change JWT_SECRET in .env
- [ ] Enable MongoDB authentication
- [ ] Set up HTTPS/SSL
- [ ] Configure CORS for production domain
- [ ] Set up monitoring and logging
- [ ] Enable rate limiting
- [ ] Set up automated backups

## 🏆 Hackathon Pitch

**Problem**: Passengers wait weeks for flight delay compensation. Airlines lack transparency. Manual verification is slow and error-prone.

**Solution**: AeroTrust uses AI to automatically detect delays, prove liability with cryptographic evidence, and execute instant settlements.

**Innovation**:
- First platform to use computer vision for ground delay detection
- Blockchain-like immutable ledger for transparency
- One-click claims with instant verification
- Automated settlements via UPI

**Impact**:
- Passengers: Instant compensation (minutes vs weeks)
- Airlines: Reduced support costs, improved trust
- Industry: New standard for aviation transparency

## 📝 License

MIT License - See LICENSE file for details

## 👥 Team

Built for hackathon by [Your Team Name]

## 🤝 Contributing

Contributions welcome! Please read CONTRIBUTING.md first.

## 📧 Contact

For questions or support, contact: [your-email@example.com]

---

**AeroTrust - Replacing trust with proof. ✈️🔒**
