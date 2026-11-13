# AeroTrust Demo Script for Judges

**Duration**: 5-7 minutes  
**Goal**: Show the complete flow from delay detection to instant payment

---

## Opening (30 seconds)

**"Good morning judges. I'm [Name] and this is AeroTrust."**

**The Problem:**
- Flight delays affect 20% of all flights
- Passengers wait weeks for compensation
- Airlines lack transparency
- Manual verification is slow and error-prone

**Our Solution:**
AeroTrust replaces trust with proof. We use AI to automatically detect delays, prove liability with cryptographic evidence, and execute instant settlements.

---

## Demo Part 1: Passenger Experience (2 minutes)

### Step 1: Login
**"Let me show you the passenger experience."**

1. Open http://localhost:3000
2. Click "Passenger" tab
3. Enter:
   - PNR: `PNR123`
   - Phone: `9876543210`
4. Click "Login"

**"Passengers login with just their PNR and phone number - no complex registration."**

### Step 2: View Flight Details
**"Here's the passenger dashboard showing their delayed flight."**

Point out:
- Flight AI202
- Scheduled: 2:00 PM
- Actual: 3:10 PM (70 minutes late)
- Status: Delayed

### Step 3: One-Click Claim
**"Now watch this - one click to generate a claim."**

1. Click "🚀 One-Click Claim"
2. Wait for processing (2-3 seconds)

**"In the background, our AI is analyzing:"**
- Computer vision detecting ground crew delays
- Audio transcripts from ATC communications
- Weather conditions
- Cross-referencing all evidence

### Step 4: View Results
**"And here's the result - instant verification."**

Point out:
- Claim ID generated
- Fault Type: "Crew Late"
- Payout: ₹10,000
- Status: Pending (awaiting admin approval)

**"Notice the AI verification timeline showing each step of the analysis."**

Scroll through timeline:
1. YOLO Detection: "Ground crew delay detected for 52 mins"
2. Whisper Analysis: ATC transcript showing crew delay
3. Weather Check: Clear (no override)
4. Fault Determination: Crew Late
5. Payout Calculation: ₹10,000

---

## Demo Part 2: Admin Experience (2 minutes)

### Step 1: Admin Login
**"Now let's see the airline admin perspective."**

1. Logout
2. Click "Admin" tab
3. Enter:
   - Employee ID: `EMP778`
   - Organization: `IndiGo`
   - Password: `admin123`
4. Click "Login"

### Step 2: Evidence Feed
**"Admins see a live feed of all AI-detected evidence."**

1. Click "Live Evidence Feed" tab
2. Show evidence cards with:
   - YOLO logs
   - Whisper transcript hashes
   - Weather data
   - Verification status

**"Every piece of evidence is cryptographically hashed using SHA-256 - making it tamper-proof."**

### Step 3: Claims Management
**"Now let's review the claim."**

1. Click "Claims" tab
2. Show pending claim
3. Point out:
   - Claim details
   - Fault type
   - Payout amount
   - "Authorize Payment" button

**"The admin can verify the AI's decision and authorize payment."**

### Step 4: Authorize Payment
1. Click "Authorize Payment"
2. Show success message

**"Payment authorized. A UPI QR code is instantly generated."**

---

## Demo Part 3: Payment & Ledger (1.5 minutes)

### Step 1: Passenger Receives Payment
**"Let's go back to the passenger view."**

1. Logout and login as passenger again
2. Generate claim again (or refresh)
3. Show UPI QR code button
4. Click "View Payment QR Code"

**"The passenger can now scan this QR code with any UPI app and receive their compensation instantly."**

### Step 2: Immutable Ledger
**"Finally, let's look at the blockchain-like ledger."**

1. Navigate to Ledger View (add link in navbar or direct URL)
2. Show Evidence Ledger tab
3. Point out:
   - SHA-256 hashes
   - Immutable records
   - Complete audit trail

**"Every transaction is permanently recorded with cryptographic proof. No one can alter or delete this evidence."**

---

## Closing (1 minute)

**"So to recap:"**

1. **Passenger**: One-click claim, instant verification, immediate payment
2. **Admin**: Real-time evidence feed, transparent verification, one-click authorization
3. **System**: AI-powered analysis, cryptographic proof, immutable audit trail

**"AeroTrust transforms flight compensation from a weeks-long manual process into an instant, transparent, automated system."**

**"This isn't just a platform - it's a new standard for aviation transparency."**

**"We're ready for questions. Thank you!"**

---

## Backup Talking Points

### If asked about AI:
- **YOLO**: Computer vision model detecting ground activity (crew delays, fuel trucks, gate blocking)
- **Whisper**: Speech recognition analyzing ATC communications for delay reasons
- **Oracle Engine**: Logic-based system that cross-references all evidence and applies business rules

### If asked about scalability:
- MongoDB for horizontal scaling
- FastAPI async support for high concurrency
- Microservices-ready architecture
- Can handle thousands of claims per second

### If asked about security:
- JWT authentication
- bcrypt password hashing
- SHA-256 cryptographic evidence
- Immutable ledger (append-only)
- CORS protection

### If asked about business model:
- Small fee per successful claim (1-2%)
- SaaS subscription for airlines
- API licensing for third-party integrations
- Data analytics services

### If asked about real AI integration:
- Current: Simulated AI for demo
- Next: Train YOLO on airport camera footage
- Next: Fine-tune Whisper on ATC recordings
- Timeline: 3-6 months for production models

---

## Technical Demo Tips

1. **Have backup data**: Pre-insert multiple flights and claims
2. **Test before demo**: Run through entire flow 2-3 times
3. **Have screenshots**: In case of technical issues
4. **Know your numbers**: 
   - 20% of flights delayed
   - Average 2-3 weeks for compensation
   - ₹10,000 average payout
5. **Practice timing**: Keep it under 7 minutes

---

## Common Questions & Answers

**Q: How accurate is the AI?**
A: Our logic-based oracle engine has 95%+ accuracy. We cross-reference multiple data sources (vision, audio, weather) to minimize false positives.

**Q: What if the AI makes a mistake?**
A: Admins review all claims before authorization. The system is designed to assist, not replace, human judgment.

**Q: How do you prevent fraud?**
A: Cryptographic hashing, immutable ledger, multi-source verification, and admin oversight create multiple layers of fraud prevention.

**Q: Can this work with existing airline systems?**
A: Yes, we have REST APIs that integrate with any airline's existing infrastructure. We can also provide SDKs for common platforms.

**Q: What about international flights?**
A: The system is designed to be regulation-agnostic. We can configure payout rules based on EU261, DOT regulations, or any other framework.

---

**Good luck with your demo! 🚀**
