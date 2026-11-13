# AeroTrust Database Schema

Database: MongoDB

## Collections

### 1. users
Stores passenger and admin user information.

**Schema:**
```json
{
  "user_id": "USR001",
  "role": "passenger",
  "pnr": "PNR123",
  "phone": "9876543210"
}
```

**Admin Example:**
```json
{
  "user_id": "ADM001",
  "role": "admin",
  "employee_id": "EMP778",
  "organization": "IndiGo",
  "password_hash": "$2b$12$..."
}
```

**Indexes:**
- `user_id` (unique)
- `pnr` (for passengers)
- `employee_id` (for admins)

---

### 2. flights
Stores flight information and delay data.

**Schema:**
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

**Indexes:**
- `flight_id` (unique)
- `pnr_list` (array index for PNR lookup)

---

### 3. evidence_ledger
Immutable ledger storing AI-verified evidence.

**Schema:**
```json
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
```

**Indexes:**
- `case_uuid` (unique)
- `flight_id`
- `timestamp`

**Important:** This collection is **immutable** - no updates or deletes allowed.

---

### 4. settlements
Stores claim and payment information.

**Schema:**
```json
{
  "claim_id": "CLM1001",
  "pnr": "PNR123",
  "flight_id": "AI202",
  "fault_type": "Crew Late",
  "payout": 10000,
  "status": "Approved",
  "upi_qr": "upi://pay?pa=aerotrust@paytm&pn=AeroTrust&am=10000&cu=INR&tn=Claim-CLM1001-PNR-PNR123",
  "transaction_hash": "0x7F8ABC...",
  "created_at": "2026-03-10T15:20:00"
}
```

**Indexes:**
- `claim_id` (unique)
- `pnr`
- `flight_id`
- `status`

**Status Values:**
- `Pending` - Awaiting admin approval
- `Approved` - Payment authorized
- `Rejected` - Claim denied

---

## Relationships

```
users (passenger)
    └── pnr → flights.pnr_list
                └── flight_id → evidence_ledger.flight_id
                                    └── case_uuid → settlements.claim_id
```

## Sample Data

### Insert Sample Users
```javascript
db.users.insertMany([
  {
    user_id: "USR001",
    role: "passenger",
    pnr: "PNR123",
    phone: "9876543210"
  },
  {
    user_id: "ADM001",
    role: "admin",
    employee_id: "EMP778",
    organization: "IndiGo",
    password_hash: "$2b$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5NU7qL.Ry7Oi2"
  }
])
```

### Insert Sample Flight
```javascript
db.flights.insertOne({
  flight_id: "AI202",
  pnr_list: ["PNR123", "PNR456"],
  scheduled_departure: new Date("2026-03-10T14:00:00"),
  actual_departure: new Date("2026-03-10T15:10:00"),
  gate_id: "G4",
  status: "Delayed"
})
```

## Data Integrity Rules

1. **Immutability**: `evidence_ledger` collection is append-only
2. **Cryptographic Hashing**: All evidence uses SHA-256
3. **No Cascading Deletes**: Preserve audit trail
4. **Timestamp All Records**: For audit purposes
5. **Unique Identifiers**: UUID-based IDs for claims and cases

## Backup Strategy

- Daily full backups
- Real-time replication
- Point-in-time recovery
- Immutable ledger never purged
