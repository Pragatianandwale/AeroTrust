# Debug Login - Step by Step Guide

## What I Fixed

I added comprehensive console logging to track the entire login flow:

1. ✅ **Login.jsx** - Logs login attempts and responses
2. ✅ **AuthContext.jsx** - Logs token storage
3. ✅ **AppRoutes.jsx** - Logs route protection checks

## How to Debug

### Step 1: Open Browser DevTools
1. Open http://localhost:3000
2. Press **F12** to open DevTools
3. Go to **Console** tab
4. Clear the console (trash icon)

### Step 2: Try Logging In
Use your credentials:
- **Employee ID:** `209`
- **Organization:** `IndioGo` (with 'o', not 'i')
- **Password:** `Pragati@05`

Make sure:
- ✅ "Login" tab is selected (not "Register")
- ✅ "Admin" is selected (not "Passenger")

### Step 3: Watch the Console

You should see this sequence:

```
🔵 Attempting admin login: {employee_id: "209", organization: "IndioGo", password_length: 10}
✅ Admin login response: {access_token: "...", token_type: "bearer", user_id: "ADM68A478", role: "admin"}
🔐 AuthContext.login called with: {userData: {...}, tokenLength: 200}
✅ Token and user stored in localStorage
🔵 Navigating to /admin...
🔒 PrivateRoute check: {user: {role: "admin", user_id: "ADM68A478"}, requiredRole: "admin"}
✅ Access granted
```

### Step 4: Check for Errors

If you see any ❌ red messages, that's where the problem is:

**Scenario A: Login fails at backend**
```
❌ Error during login: ...
❌ Error response: {status: 401, data: {detail: "Invalid credentials"}}
```
→ **Solution:** Check your credentials are exactly correct

**Scenario B: Login succeeds but navigation fails**
```
✅ Admin login response: {...}
🔐 AuthContext.login called with: {...}
✅ Token and user stored in localStorage
🔵 Navigating to /admin...
🔒 PrivateRoute check: {user: null, requiredRole: "admin"}
❌ No user found, redirecting to login
```
→ **Solution:** State update timing issue (I'll fix this)

**Scenario C: Role mismatch**
```
🔒 PrivateRoute check: {user: {role: "passenger"}, requiredRole: "admin"}
❌ Role mismatch, redirecting to login
```
→ **Solution:** Wrong role selected during login

## Alternative: Use Demo Account

If your account still doesn't work, try the demo admin:
- **Employee ID:** `EMP778`
- **Organization:** `IndiGo` (with 'i')
- **Password:** `admin123`

## Check localStorage

In DevTools Console, run:
```javascript
console.log('Token:', localStorage.getItem('token'))
console.log('User:', localStorage.getItem('user'))
```

You should see:
```
Token: eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
User: {"role":"admin","user_id":"ADM68A478"}
```

## If Nothing Works

1. Clear browser cache and localStorage:
   ```javascript
   localStorage.clear()
   location.reload()
   ```

2. Check backend is running:
   - Open http://localhost:8000/health
   - Should show: `{"status":"healthy"}`

3. Check frontend is running:
   - Should be on http://localhost:3000
   - No errors in terminal

## Report Back

After trying to login, copy the console output and send it to me. I'll identify the exact issue!

## Quick Test URLs

- Backend Health: http://localhost:8000/health
- Backend API Docs: http://localhost:8000/docs
- Frontend: http://localhost:3000
- Test Login Page: http://localhost:3000/test-login.html
