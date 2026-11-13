# 🚀 Direct Access to Dashboards

## No Login Required!

I've disabled authentication so you can access the dashboards directly.

## 📍 Direct URLs

### Admin Dashboard
**URL:** http://localhost:3000/admin

**Features:**
- View all claims
- See live evidence feed (YOLO, Whisper logs)
- Authorize payments
- View blockchain-like ledger

### Passenger Dashboard
**URL:** http://localhost:3000/passenger

**Features:**
- View flight details (PNR: PNR123)
- Generate one-click claim
- See AI verification timeline
- Get UPI QR code for payment

### Ledger View
**URL:** http://localhost:3000/ledger

**Features:**
- View immutable blockchain-like records
- See SHA-256 hashes
- Audit trail of all transactions

## 🎯 Quick Start

1. **Make sure servers are running:**
   - Backend: http://localhost:8000
   - Frontend: http://localhost:3000

2. **Open any dashboard directly:**
   - Admin: http://localhost:3000/admin
   - Passenger: http://localhost:3000/passenger

3. **No login needed!** Just click the links above.

## 🎮 Demo Flow

### As Passenger:
1. Go to http://localhost:3000/passenger
2. See flight AI202 details (delayed flight)
3. Click "🚀 One-Click Claim"
4. Watch AI verification happen
5. Get payout amount (₹10,000 for crew delay)
6. View UPI QR code for payment

### As Admin:
1. Go to http://localhost:3000/admin
2. Click "Claims" tab to see all claims
3. Click "Live Evidence Feed" to see AI logs
4. Click "Authorize Payment" on any claim
5. See real-time YOLO and Whisper evidence

## 📊 What You'll See

### Passenger Dashboard
- Flight details with delay information
- One-click claim generation
- AI timeline showing:
  - YOLO ground activity detection
  - Whisper crew communication analysis
  - Weather API cross-check
  - Oracle Engine fault determination
- Payout calculation
- UPI QR code

### Admin Dashboard
- All pending/approved claims
- Live evidence feed with:
  - YOLO detection logs
  - Whisper transcript hashes
  - Weather conditions
  - Fault types
  - Verification status
- Authorize payment buttons
- Real-time updates

## 🔧 Technical Details

**What I Changed:**
- Removed `PrivateRoute` wrapper from all routes
- Disabled `useAuth()` requirement in dashboards
- Set default route to `/admin` instead of `/login`
- All pages now accessible without authentication

**Backend Still Works:**
- All API endpoints functional
- Demo data available
- Real-time processing active

## 🎉 Ready to Demo!

Just open:
- **Admin:** http://localhost:3000/admin
- **Passenger:** http://localhost:3000/passenger

No login, no hassle, just the full platform experience! 🚀
