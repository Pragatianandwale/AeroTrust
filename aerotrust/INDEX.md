# AeroTrust - Complete Project Index

**Quick Navigation Guide for the Complete Project**

---

## 📚 Documentation Files

### Getting Started
1. **[README.md](README.md)** - Main project overview and introduction
2. **[QUICK_START.md](QUICK_START.md)** - Get running in 5 minutes
3. **[SETUP_GUIDE.md](SETUP_GUIDE.md)** - Detailed installation guide
4. **[PROJECT_SUMMARY.md](PROJECT_SUMMARY.md)** - Complete project summary

### Hackathon Preparation
5. **[DEMO_SCRIPT.md](DEMO_SCRIPT.md)** - Step-by-step demo script for judges
6. **[PRESENTATION_SLIDES.md](PRESENTATION_SLIDES.md)** - Pitch deck content
7. **[HACKATHON_CHECKLIST.md](HACKATHON_CHECKLIST.md)** - Pre-demo checklist

### Technical Documentation
8. **[docs/architecture.md](docs/architecture.md)** - System architecture
9. **[docs/api_endpoints.md](docs/api_endpoints.md)** - Complete API reference
10. **[docs/database_schema.md](docs/database_schema.md)** - Database schema

### Contributing
11. **[CONTRIBUTING.md](CONTRIBUTING.md)** - Contribution guidelines
12. **[LICENSE](LICENSE)** - MIT License

---

## 🗂️ Project Structure

```
aerotrust/
│
├── 📄 Documentation (Root Level)
│   ├── README.md                    # Main overview
│   ├── QUICK_START.md               # 5-minute setup
│   ├── SETUP_GUIDE.md               # Detailed setup
│   ├── DEMO_SCRIPT.md               # Demo instructions
│   ├── PRESENTATION_SLIDES.md       # Pitch deck
│   ├── PROJECT_SUMMARY.md           # Complete summary
│   ├── HACKATHON_CHECKLIST.md       # Pre-demo checklist
│   ├── CONTRIBUTING.md              # How to contribute
│   ├── LICENSE                      # MIT License
│   └── INDEX.md                     # This file
│
├── 📁 docs/                         # Technical Documentation
│   ├── architecture.md              # System architecture
│   ├── api_endpoints.md             # API reference
│   └── database_schema.md           # Database schema
│
├── 🐍 backend/                      # FastAPI Backend
│   ├── app/
│   │   ├── main.py                  # ⭐ Entry point
│   │   ├── config.py                # Configuration
│   │   │
│   │   ├── models/                  # Data Models
│   │   │   ├── user_model.py
│   │   │   ├── flight_model.py
│   │   │   ├── claim_model.py
│   │   │   └── ledger_model.py
│   │   │
│   │   ├── routes/                  # API Endpoints
│   │   │   ├── auth_routes.py       # Authentication
│   │   │   ├── passenger_routes.py  # Passenger APIs
│   │   │   ├── claim_routes.py      # Claim APIs
│   │   │   ├── admin_routes.py      # Admin APIs
│   │   │   └── ledger_routes.py     # Ledger APIs
│   │   │
│   │   ├── services/                # Business Logic
│   │   │   ├── oracle_engine.py     # 🔥 Core AI Logic
│   │   │   ├── yolo_service.py      # Vision detection
│   │   │   ├── whisper_service.py   # Audio processing
│   │   │   ├── weather_service.py   # Weather API
│   │   │   ├── payment_service.py   # UPI QR generation
│   │   │   └── hash_service.py      # SHA-256 hashing
│   │   │
│   │   ├── database/                # Database Layer
│   │   │   └── mongodb.py           # MongoDB connection
│   │   │
│   │   ├── utils/                   # Utilities
│   │   │   ├── jwt_handler.py       # JWT tokens
│   │   │   └── logger.py            # Logging
│   │   │
│   │   └── schemas/                 # Request/Response
│   │       ├── auth_schema.py
│   │       ├── flight_schema.py
│   │       └── claim_schema.py
│   │
│   ├── requirements.txt             # Python dependencies
│   ├── .env                         # Environment variables
│   └── Dockerfile                   # Docker config
│
├── ⚛️ frontend/                     # React Frontend
│   ├── src/
│   │   ├── main.jsx                 # Entry point
│   │   ├── App.jsx                  # Main app component
│   │   │
│   │   ├── components/              # Reusable Components
│   │   │   ├── Navbar.jsx           # Navigation bar
│   │   │   ├── ClaimCard.jsx        # Claim display card
│   │   │   ├── Timeline.jsx         # AI timeline
│   │   │   └── QRModal.jsx          # QR code modal
│   │   │
│   │   ├── pages/                   # Main Pages
│   │   │   ├── Login.jsx            # Login page
│   │   │   ├── PassengerDashboard.jsx  # Passenger view
│   │   │   ├── AdminDashboard.jsx   # Admin view
│   │   │   └── LedgerView.jsx       # Ledger view
│   │   │
│   │   ├── services/                # API Services
│   │   │   ├── api.js               # Axios config
│   │   │   ├── authService.js       # Auth APIs
│   │   │   ├── claimService.js      # Claim APIs
│   │   │   └── adminService.js      # Admin APIs
│   │   │
│   │   ├── context/                 # State Management
│   │   │   └── AuthContext.jsx      # Auth context
│   │   │
│   │   ├── routes/                  # Routing
│   │   │   └── AppRoutes.jsx        # Route config
│   │   │
│   │   └── styles/                  # Styling
│   │       └── index.css            # Global styles
│   │
│   ├── index.html                   # HTML template
│   ├── package.json                 # Node dependencies
│   ├── tailwind.config.js           # Tailwind config
│   ├── vite.config.js               # Vite config
│   └── Dockerfile                   # Docker config
│
├── 🐳 DevOps
│   ├── docker-compose.yml           # Docker Compose
│   ├── start.sh                     # Linux/Mac startup
│   └── start.bat                    # Windows startup
│
└── 📝 Configuration
    └── .gitignore                   # Git ignore rules
```

---

## 🚀 Quick Access by Task

### I want to...

#### Run the Application
→ [QUICK_START.md](QUICK_START.md) - 5-minute setup  
→ [SETUP_GUIDE.md](SETUP_GUIDE.md) - Detailed setup  
→ `start.sh` or `start.bat` - Startup scripts

#### Prepare for Demo
→ [DEMO_SCRIPT.md](DEMO_SCRIPT.md) - Demo walkthrough  
→ [HACKATHON_CHECKLIST.md](HACKATHON_CHECKLIST.md) - Pre-demo checklist  
→ [PRESENTATION_SLIDES.md](PRESENTATION_SLIDES.md) - Pitch deck

#### Understand the System
→ [README.md](README.md) - Overview  
→ [PROJECT_SUMMARY.md](PROJECT_SUMMARY.md) - Complete summary  
→ [docs/architecture.md](docs/architecture.md) - Architecture

#### Use the API
→ [docs/api_endpoints.md](docs/api_endpoints.md) - API reference  
→ `backend/app/routes/` - Route implementations

#### Understand the Database
→ [docs/database_schema.md](docs/database_schema.md) - Schema  
→ `backend/app/models/` - Data models

#### Modify the Code
→ [CONTRIBUTING.md](CONTRIBUTING.md) - Guidelines  
→ `backend/app/services/oracle_engine.py` - Core logic  
→ `frontend/src/pages/` - UI pages

---

## 🎯 Key Files to Review

### Must Read (5 files)
1. **[README.md](README.md)** - Start here
2. **[QUICK_START.md](QUICK_START.md)** - Get it running
3. **[DEMO_SCRIPT.md](DEMO_SCRIPT.md)** - Demo preparation
4. **[backend/app/services/oracle_engine.py](backend/app/services/oracle_engine.py)** - Core AI logic
5. **[frontend/src/pages/PassengerDashboard.jsx](frontend/src/pages/PassengerDashboard.jsx)** - Main UI

### Important (5 files)
6. **[docs/architecture.md](docs/architecture.md)** - System design
7. **[docs/api_endpoints.md](docs/api_endpoints.md)** - API docs
8. **[backend/app/main.py](backend/app/main.py)** - Backend entry
9. **[frontend/src/App.jsx](frontend/src/App.jsx)** - Frontend entry
10. **[PROJECT_SUMMARY.md](PROJECT_SUMMARY.md)** - Complete overview

---

## 📊 File Statistics

### Backend
- **Total Files**: 26 Python files
- **Lines of Code**: ~2,000 lines
- **Key Services**: 6 (Oracle, YOLO, Whisper, Weather, Payment, Hash)
- **API Endpoints**: 8 routes

### Frontend
- **Total Files**: 15 JavaScript/JSX files
- **Lines of Code**: ~1,500 lines
- **Components**: 4 reusable components
- **Pages**: 4 main pages

### Documentation
- **Total Files**: 12 markdown files
- **Total Words**: ~15,000 words
- **Guides**: 3 (Quick Start, Setup, Demo)
- **Technical Docs**: 3 (Architecture, API, Database)

---

## 🔍 Search Guide

### Find by Feature

**Authentication**
- Backend: `backend/app/routes/auth_routes.py`
- Frontend: `frontend/src/pages/Login.jsx`
- Service: `frontend/src/services/authService.js`

**Claim Generation**
- Backend: `backend/app/routes/claim_routes.py`
- Frontend: `frontend/src/pages/PassengerDashboard.jsx`
- Service: `frontend/src/services/claimService.js`
- Logic: `backend/app/services/oracle_engine.py`

**Admin Dashboard**
- Backend: `backend/app/routes/admin_routes.py`
- Frontend: `frontend/src/pages/AdminDashboard.jsx`
- Service: `frontend/src/services/adminService.js`

**Payment**
- Backend: `backend/app/services/payment_service.py`
- Frontend: `frontend/src/components/QRModal.jsx`

**Ledger**
- Backend: `backend/app/routes/ledger_routes.py`
- Frontend: `frontend/src/pages/LedgerView.jsx`

---

## 🎓 Learning Path

### For Beginners
1. Read [README.md](README.md)
2. Follow [QUICK_START.md](QUICK_START.md)
3. Explore frontend pages
4. Review [docs/architecture.md](docs/architecture.md)

### For Developers
1. Read [PROJECT_SUMMARY.md](PROJECT_SUMMARY.md)
2. Review [docs/api_endpoints.md](docs/api_endpoints.md)
3. Study `backend/app/services/oracle_engine.py`
4. Read [CONTRIBUTING.md](CONTRIBUTING.md)

### For Presenters
1. Read [DEMO_SCRIPT.md](DEMO_SCRIPT.md)
2. Review [PRESENTATION_SLIDES.md](PRESENTATION_SLIDES.md)
3. Check [HACKATHON_CHECKLIST.md](HACKATHON_CHECKLIST.md)
4. Practice with [QUICK_START.md](QUICK_START.md)

---

## 📞 Support

- **Issues**: Check [SETUP_GUIDE.md](SETUP_GUIDE.md) troubleshooting
- **Questions**: See [CONTRIBUTING.md](CONTRIBUTING.md)
- **Demo Help**: Follow [DEMO_SCRIPT.md](DEMO_SCRIPT.md)

---

## 🏆 Quick Stats

- **Total Project Files**: 50+
- **Documentation Pages**: 12
- **Code Files**: 41
- **API Endpoints**: 8
- **Database Collections**: 4
- **React Components**: 8
- **Services**: 10

---

**AeroTrust: Replacing Trust with Proof ✈️🔒**

*Last Updated: April 15, 2026*
