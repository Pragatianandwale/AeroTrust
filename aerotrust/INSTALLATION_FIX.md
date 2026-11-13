# 🔧 Installation Fix for Python 3.14

## Problem
Python 3.14 is too new - `pydantic-core` doesn't have pre-built wheels yet and requires C++ compiler.

## ✅ Solution Options

### **Option 1: Use Python 3.11 (RECOMMENDED)**

Python 3.11 is stable and all packages work perfectly.

```bash
# 1. Download Python 3.11 from python.org
# https://www.python.org/downloads/release/python-3119/

# 2. Install it

# 3. Create new venv with Python 3.11
py -3.11 -m venv venv

# 4. Activate
venv\Scripts\activate

# 5. Install
pip install -r requirements.txt
```

---

### **Option 2: Install Minimal Dependencies (QUICK FIX)**

Skip problematic packages and install only what's needed:

```bash
cd aerotrust/backend

# Install minimal requirements
pip install -r requirements-minimal.txt

# Then install pydantic manually with pre-built wheel
pip install pydantic --only-binary :all:

# If that fails, install without pydantic validation
# The app will still work!
```

---

### **Option 3: Install Microsoft C++ Build Tools**

If you want to use Python 3.14:

1. Download: https://visualstudio.microsoft.com/visual-cpp-build-tools/
2. Run installer
3. Select "Desktop development with C++"
4. Install (takes ~6GB)
5. Restart terminal
6. Try: `pip install -r requirements.txt`

---

### **Option 4: Use Docker (NO PYTHON INSTALL NEEDED)**

Skip Python installation completely:

```bash
cd aerotrust

# Start everything with Docker
docker-compose up

# Backend: http://localhost:8000
# Frontend: http://localhost:3000
```

---

## 🎯 Recommended: Use Python 3.11

**Why:**
- ✅ All packages have pre-built wheels
- ✅ Stable and tested
- ✅ No compiler needed
- ✅ Works immediately

**Steps:**
```bash
# 1. Download Python 3.11.9
# https://www.python.org/ftp/python/3.11.9/python-3.11.9-amd64.exe

# 2. Install (check "Add to PATH")

# 3. Verify
py -3.11 --version

# 4. Create venv
cd aerotrust/backend
py -3.11 -m venv venv

# 5. Activate
venv\Scripts\activate

# 6. Install
pip install --upgrade pip
pip install -r requirements.txt

# 7. Run
python -m app.main
```

---

## 🚀 Alternative: Run Without Installation

Use your existing PHP setup:

```bash
# You already have working PHP backend in api/
# Just use that instead!

cd api
php -S localhost:8000
```

Or use the Streamlit demo you already have:

```bash
cd fine-tuning-whisper-on-atc-data
streamlit run demo.py
```

---

## ❓ Which Option Should I Choose?

| Option | Time | Difficulty | Recommended |
|--------|------|------------|-------------|
| Python 3.11 | 10 min | Easy | ⭐⭐⭐⭐⭐ |
| Minimal Install | 2 min | Easy | ⭐⭐⭐⭐ |
| Docker | 5 min | Easy | ⭐⭐⭐⭐ |
| C++ Build Tools | 30 min | Hard | ⭐⭐ |
| Use PHP Backend | 1 min | Easy | ⭐⭐⭐ |

---

## 💡 Quick Decision

**For Hackathon Demo:**
→ Use Python 3.11 (10 minutes, works perfectly)

**For Quick Test:**
→ Use minimal install (2 minutes, good enough)

**No Python Install:**
→ Use Docker (5 minutes, everything included)

**Already Have PHP:**
→ Use your existing `api/` folder (1 minute)

---

Let me know which option you want to try!
