# AeroTrust API Endpoints

Base URL: `http://localhost:8000`

## Authentication

### POST /auth/login/passenger
Passenger login using PNR and phone number.

**Request:**
```json
{
  "pnr": "PNR123",
  "phone": "9876543210"
}
```

**Response:**
```json
{
  "access_token": "eyJhbGciOiJIUzI1NiIs...",
  "token_type": "bearer",
  "user_id": "USR001",
  "role": "passenger"
}
```

### POST /auth/login/admin
Admin login using employee ID, organization, and password.

**Request:**
```json
{
  "employee_id": "EMP778",
  "organization": "IndiGo",
  "password": "admin123"
}
```

**Response:**
```json
{
  "access_token": "eyJhbGciOiJIUzI1NiIs...",
  "token_type": "bearer",
  "user_id": "ADM001",
  "role": "admin"
}
```

## Passenger

### GET /passenger/flight/{pnr}
Get flight details by PNR.

**Response:**
```json
{
  "flight_id": "AI202",
  "pnr_list": ["PNR123", "PNR456"],
  "scheduled_departure": "2026-03-10T14:00:00",
  "actual_departure": "2026-03-10T15:10:00",
  "gate_id": "G4",
  "status": "Delayed"
}
```

## Claims

### POST /claim/generate
Generate a new claim (One-Click Claim).

**Request:**
```json
{
  "pnr": "PNR123"
}
```

**Response:**
```json
{
  "claim_id": "CLM1001",
  "flight_id": "AI202",
  "fault_type": "Crew Late",
  "payout": 10000,
  "status": "Pending",
  "timeline": [
    {
      "step": "YOLO Detection",
      "result": "Ground crew delay detected for 52 mins"
    },
    {
      "step": "Whisper Analysis",
      "result": "Tower, this is flight AI202. We have a crew delay situation."
    },
    {
      "step": "Weather Check",
      "result": "Clear"
    },
    {
      "step": "Fault Determination",
      "result": "Crew Late"
    },
    {
      "step": "Payout Calculation",
      "result": "₹10000"
    }
  ],
  "upi_qr": null,
  "created_at": "2026-03-10T15:20:00"
}
```

### POST /claim/authorize
Admin authorizes payment and generates UPI QR.

**Request:**
```json
{
  "claim_id": "CLM1001"
}
```

**Response:**
```json
{
  "message": "Payment authorized successfully",
  "claim_id": "CLM1001",
  "upi_qr": "upi://pay?pa=aerotrust@paytm&pn=AeroTrust&am=10000&cu=INR&tn=Claim-CLM1001-PNR-PNR123",
  "transaction_hash": "7f8abc123def456..."
}
```

## Admin

### GET /admin/claims
Get all claims for admin dashboard.

**Response:**
```json
{
  "claims": [
    {
      "claim_id": "CLM1001",
      "pnr": "PNR123",
      "flight_id": "AI202",
      "fault_type": "Crew Late",
      "payout": 10000,
      "status": "Pending",
      "upi_qr": null,
      "transaction_hash": null,
      "created_at": "2026-03-10T15:20:00"
    }
  ]
}
```

### GET /admin/evidence-feed
Get live evidence feed (YOLO + Whisper logs).

**Response:**
```json
{
  "evidence": [
    {
      "case_uuid": "AT-8921",
      "flight_id": "AI202",
      "yolo_log": "Ground crew delay detected for 52 mins",
      "whisper_hash": "0xABC123...",
      "weather": "Clear",
      "fault_type": "Crew Late",
      "verified": true,
      "timestamp": "2026-03-10T14:30:00"
    }
  ]
}
```

## Ledger

### GET /ledger/view
View immutable blockchain-like ledger.

**Response:**
```json
{
  "evidence_ledger": [
    {
      "case_uuid": "AT-8921",
      "flight_id": "AI202",
      "yolo_log": "Ground crew delay detected for 52 mins",
      "whisper_hash": "0xABC123...",
      "weather": "Clear",
      "fault_type": "Crew Late",
      "verified": true,
      "timestamp": "2026-03-10T14:30:00"
    }
  ],
  "settlements": [
    {
      "claim_id": "CLM1001",
      "pnr": "PNR123",
      "flight_id": "AI202",
      "fault_type": "Crew Late",
      "payout": 10000,
      "status": "Approved",
      "upi_qr": "upi://pay?...",
      "transaction_hash": "0x7F8ABC...",
      "created_at": "2026-03-10T15:20:00"
    }
  ]
}
```

## Health Check

### GET /
Root endpoint.

**Response:**
```json
{
  "message": "AeroTrust API - Aviation Compensation Platform",
  "version": "1.0.0",
  "status": "operational"
}
```

### GET /health
Health check endpoint.

**Response:**
```json
{
  "status": "healthy"
}
```

## Authentication
All protected endpoints require JWT token in header:
```
Authorization: Bearer <token>
```
