# 🔑 AeroTrust Login Credentials

## Your Accounts

### 1. Your Personal Admin Account
**Login at:** http://localhost:3000  
**Select:** Admin  
**Credentials:**
- Employee ID: `209`
- Organization: `IndioGo` (note the spelling!)
- Password: `(whatever password you used during registration)`

---

### 2. Demo Passenger Account (Easy Testing)
**Login at:** http://localhost:3000  
**Select:** Passenger  
**Credentials:**
- PNR: `PNR123`
- Phone: `9876543210`

**This account has a demo flight ready for claims!**

---

### 3. Demo Admin Account
**Login at:** http://localhost:3000  
**Select:** Admin  
**Credentials:**
- Employee ID: `EMP778`
- Organization: `IndiGo`
- Password: `admin123`

---

## 🎯 Quick Test Flow

### Test as Passenger:
1. Login with: `PNR123` / `9876543210`
2. Click "One-Click Claim"
3. View AI timeline and payout

### Test as Admin:
1. Login with: `EMP778` / `IndiGo` / `admin123`
2. View evidence feed
3. Authorize payments

---

## ⚠️ Common Login Issues

### "Invalid credentials" error?

**For your personal admin account:**
- Make sure Employee ID is: `209` (not EMP209)
- Make sure Organization is: `IndioGo` (not IndiGo)
- Use the exact password you entered during registration

**For demo accounts:**
- Use the exact credentials shown above
- Make sure you select the correct role (Passenger/Admin)

---

## 🔧 Reset Your Password

If you forgot your password, you can create a new admin account:

1. Click "Register"
2. Select "Admin"
3. Use a different Employee ID (e.g., `210`)
4. Complete registration

---

## 📊 Current Database Status

**Total Users:** 3
- 1 Passenger (Demo)
- 2 Admins (Your account + Demo)

**Demo Flight Available:** Yes (AI202 - Delayed)

---

## 🚀 Recommended for Demo

Use **Demo Passenger** account for the easiest experience:
- PNR: `PNR123`
- Phone: `9876543210`

This account has everything set up and ready to test!

---

**Need help? Run this command to see all accounts:**
```bash
cd aerotrust/backend
venv\Scripts\python.exe view_database.py
```
