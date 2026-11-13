# AeroTrust Architecture

## Overview
AeroTrust is a full-stack AI-powered aviation compensation platform that automates delay compensation using computer vision, speech recognition, and blockchain-like immutable ledgers.

## Tech Stack

### Frontend
- **Framework**: React.js 18
- **Styling**: Tailwind CSS
- **Routing**: React Router v6
- **HTTP Client**: Axios
- **QR Code**: qrcode.react
- **Build Tool**: Vite

### Backend
- **Framework**: FastAPI (Python)
- **Database**: MongoDB
- **Authentication**: JWT (JSON Web Tokens)
- **Password Hashing**: bcrypt
- **Cryptography**: SHA-256 for immutable hashing

### AI Simulation
- **Vision**: YOLOv8 (simulated ground activity detection)
- **Audio**: Whisper AI (simulated transcript processing)
- **Weather**: Weather API integration

## Architecture Diagram

```
┌─────────────────┐
│  React Frontend │
│  (Port 3000)    │
└────────┬────────┘
         │
         │ HTTP/REST
         │
┌────────▼────────┐
│  FastAPI Backend│
│  (Port 8000)    │
└────────┬────────┘
         │
    ┌────┴────┐
    │         │
┌───▼───┐ ┌──▼──────────┐
│MongoDB│ │Oracle Engine│
│       │ │  (AI Logic) │
└───────┘ └──┬──────────┘
             │
    ┌────────┼────────┐
    │        │        │
┌───▼───┐┌──▼───┐┌──▼──────┐
│ YOLO  ││Whisper││Weather  │
│Service││Service││Service  │
└───────┘└───────┘└─────────┘
```

## Core Components

### 1. Oracle Engine
The brain of the system that determines fault and payout:
- Analyzes YOLO ground activity logs
- Processes Whisper audio transcripts
- Cross-checks weather conditions
- Applies business logic rules
- Calculates compensation amount

**Logic Rules:**
- Ground activity > 45 min → Logistics Failure
- Whisper contains "crew delay" → Crew Late
- Bad weather → Override → No payout

**Payout Map:**
- Crew Late: ₹10,000
- Fuel Delay: ₹7,500
- Gate Block: ₹5,500
- Weather: ₹0

### 2. Immutable Ledger
Blockchain-inspired evidence storage:
- SHA-256 hashing for all evidence
- No update/delete operations allowed
- Cryptographic proof of authenticity
- Transparent audit trail

### 3. Authentication System
- **Passenger**: PNR + Phone Number
- **Admin**: Employee ID + Organization + Password
- JWT tokens for session management

## Data Flow

### Claim Generation Flow
1. Passenger enters PNR
2. System fetches flight details
3. Passenger clicks "One-Click Claim"
4. Oracle Engine analyzes:
   - YOLO detects ground delay
   - Whisper processes ATC transcript
   - Weather API checks conditions
5. Fault determined + Payout calculated
6. Evidence hash generated (SHA-256)
7. Stored in immutable ledger
8. Claim created with status "Pending"

### Payment Authorization Flow
1. Admin reviews claim in dashboard
2. Verifies AI evidence feed
3. Clicks "Authorize Payment"
4. UPI QR code generated
5. Transaction hash created
6. Claim status → "Approved"
7. Passenger receives QR code
8. Payment completed

## Security Features
- JWT-based authentication
- Password hashing with bcrypt
- SHA-256 cryptographic hashing
- Immutable ledger (no updates)
- CORS protection
- Input validation

## Scalability Considerations
- MongoDB for horizontal scaling
- FastAPI async support
- Stateless JWT authentication
- Microservices-ready architecture
- Docker containerization support

## Future Enhancements
- Real YOLO model integration
- Real Whisper model integration
- Blockchain integration (Ethereum/Polygon)
- Real-time WebSocket updates
- Mobile app (React Native)
- Multi-language support
