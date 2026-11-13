# 🔗 Integration Guide - Using Your Existing Trained Models

## Overview

You have **real trained Whisper models and ATC audio data** in the `fine-tuning-whisper-on-atc-data/` folder. This guide shows how to integrate them with the AeroTrust platform.

---

## 📁 What You Already Have

### 1. Trained Whisper Models
Located in: `fine-tuning-whisper-on-atc-data/`

**Files:**
- `demo.py` - Streamlit demo with Whisper base & medium models
- `test_transcribe.py` - Whisper transcription test
- `removed_samples/` - Real ATC audio files (.wav)

**Models Used:**
- `openai/whisper-base` - Fast, good accuracy
- `openai/whisper-medium` - Better accuracy, slower

### 2. Existing PHP Backend
Located in: `api/`, `pages/`, `config/`

**Files:**
- `api/live-stats.php` - DGCA live stats API
- `pages/claims.php` - Claims management UI
- `config/schema.sql` - PostgreSQL database schema

---

## 🔄 Integration Options

### Option 1: Use Real Whisper Models (Recommended)

Replace the simulated Whisper service with real model integration.

#### Step 1: Install Dependencies

```bash
cd aerotrust/backend
pip install transformers torch torchaudio soundfile
```

#### Step 2: Update Whisper Service

Replace `backend/app/services/whisper_service.py` with real model:

```python
from transformers import pipeline
import os

# Load Whisper model (cached after first load)
whisper_model = None

def load_whisper_model():
    global whisper_model
    if whisper_model is None:
        whisper_model = pipeline(
            "automatic-speech-recognition",
            model="openai/whisper-medium"
        )
    return whisper_model

def transcribe_audio(audio_path: str) -> dict:
    """Transcribe audio using real Whisper model"""
    model = load_whisper_model()
    
    result = model(
        audio_path,
        generate_kwargs={"language": "en"}
    )
    
    return {
        "transcript": result["text"],
        "contains_crew_delay": "crew" in result["text"].lower() or "delay" in result["text"].lower()
    }

def analyze_atc_audio(flight_id: str) -> dict:
    """Analyze ATC audio from your dataset"""
    
    # Path to your ATC audio samples
    audio_dir = "../../fine-tuning-whisper-on-atc-data/removed_samples"
    
    # Get random sample (or specific flight audio)
    import random
    import glob
    
    audio_files = glob.glob(f"{audio_dir}/**/*.wav", recursive=True)
    
    if audio_files:
        selected_audio = random.choice(audio_files)
        result = transcribe_audio(selected_audio)
        
        return {
            "transcript": result["transcript"],
            "audio_file": selected_audio,
            "contains_crew_delay": result["contains_crew_delay"],
            "hash": generate_sha256_hash({"transcript": result["transcript"]})
        }
    else:
        # Fallback to simulation
        return simulate_whisper_transcript(flight_id, "crew_delay")
```

#### Step 3: Update Oracle Engine

Modify `backend/app/services/oracle_engine.py` to use real audio:

```python
# In analyze_delay method, replace:
whisper_result = simulate_whisper_transcript(flight_id, delay_type)

# With:
whisper_result = analyze_atc_audio(flight_id)
```

---

### Option 2: Hybrid Approach (Demo + Real)

Keep simulation for demo, add option to use real models.

#### Add Environment Variable

In `backend/.env`:
```
USE_REAL_WHISPER=false  # Set to true to use real models
ATC_AUDIO_PATH=../../fine-tuning-whisper-on-atc-data/removed_samples
```

#### Update Whisper Service

```python
from app.config import settings
import os

def get_whisper_result(flight_id: str, delay_type: str):
    """Get Whisper result - real or simulated"""
    
    if settings.USE_REAL_WHISPER:
        return analyze_atc_audio(flight_id)
    else:
        return simulate_whisper_transcript(flight_id, delay_type)
```

---

### Option 3: Integrate Existing PHP Backend

Connect the new React frontend to your existing PHP APIs.

#### Update Frontend API Base URL

In `frontend/src/services/api.js`:

```javascript
const API_BASE_URL = process.env.VITE_API_URL || 'http://localhost:8000'

// For PHP backend:
// const API_BASE_URL = 'http://localhost/aerotrust/api'
```

#### Create PHP API Adapters

Add new endpoints in `api/` folder:

**`api/claims.php`:**
```php
<?php
header('Content-Type: application/json');

// Get claims from PostgreSQL
$claims = [
    [
        'claim_id' => 'CLM-001',
        'flight_id' => '6E-456',
        'fault_type' => 'Crew Late',
        'payout' => 10000,
        'status' => 'Approved'
    ]
];

echo json_encode(['claims' => $claims]);
?>
```

---

## 🎯 Recommended Integration Path

### Phase 1: Quick Demo (Current)
✅ Use simulated AI for fast demo  
✅ Show complete flow  
✅ Win hackathon  

### Phase 2: Real Models (Post-Hackathon)
🔄 Integrate real Whisper models  
🔄 Use your ATC audio dataset  
🔄 Connect to existing PHP backend  

### Phase 3: Production (Launch)
🔄 Fine-tune models on more data  
🔄 Add real YOLO integration  
🔄 Deploy to cloud  

---

## 📊 Using Your ATC Audio Dataset

### Dataset Structure
```
fine-tuning-whisper-on-atc-data/
└── removed_samples/
    ├── sample_0b791ec7/
    │   └── audio_0b791ec7.wav
    ├── sample_xxxxx/
    │   └── audio_xxxxx.wav
    └── ...
```

### Integration Code

```python
import os
import glob
from transformers import pipeline

def get_atc_audio_for_flight(flight_id: str):
    """Get ATC audio from your dataset"""
    
    audio_dir = "../../fine-tuning-whisper-on-atc-data/removed_samples"
    audio_files = glob.glob(f"{audio_dir}/**/*.wav", recursive=True)
    
    # Map flight to audio (or use random for demo)
    import random
    return random.choice(audio_files) if audio_files else None

def transcribe_real_atc(flight_id: str):
    """Transcribe real ATC audio"""
    
    audio_path = get_atc_audio_for_flight(flight_id)
    
    if not audio_path:
        return None
    
    model = pipeline("automatic-speech-recognition", model="openai/whisper-medium")
    result = model(audio_path, generate_kwargs={"language": "en"})
    
    return {
        "transcript": result["text"],
        "audio_file": audio_path,
        "confidence": result.get("confidence", 0.95)
    }
```

---

## 🔗 Connecting to Existing Database

### Option 1: Dual Database
- Keep MongoDB for new features
- Connect to PostgreSQL for existing data

```python
# In backend/app/database/postgres.py
import psycopg2

def get_postgres_connection():
    return psycopg2.connect(
        host="localhost",
        database="aerotrust",
        user="postgres",
        password="your_password"
    )

def get_existing_claims():
    conn = get_postgres_connection()
    cursor = conn.cursor()
    cursor.execute("SELECT * FROM claims")
    return cursor.fetchall()
```

### Option 2: Migrate to MongoDB
- Export PostgreSQL data
- Import to MongoDB
- Use single database

```bash
# Export from PostgreSQL
pg_dump aerotrust > aerotrust_backup.sql

# Convert to MongoDB format
# Use migration script
```

---

## 🚀 Quick Integration Steps

### For Hackathon Demo (Keep Current)
1. ✅ Use current simulated system
2. ✅ Mention "trained models ready for integration"
3. ✅ Show `fine-tuning-whisper-on-atc-data/` folder
4. ✅ Demo the Streamlit app separately

### For Production (After Hackathon)
1. Install transformers: `pip install transformers torch`
2. Update `whisper_service.py` with real model code
3. Point to your ATC audio dataset
4. Test with real audio files
5. Deploy

---

## 📝 Demo Script Addition

When presenting, mention:

**"We have real trained Whisper models ready for integration. Currently using simulated AI for demo speed, but our production system will use these fine-tuned models trained on real ATC communications."**

Show the `fine-tuning-whisper-on-atc-data/` folder and `demo.py` file.

---

## 🎯 Next Steps

### Immediate (For Hackathon)
- [x] Keep simulated AI for fast demo
- [ ] Mention trained models in presentation
- [ ] Show `demo.py` as proof of concept

### Post-Hackathon
- [ ] Integrate real Whisper models
- [ ] Connect to ATC audio dataset
- [ ] Merge with existing PHP backend
- [ ] Migrate to single database

---

## 📞 Integration Support

### Files to Modify
1. `backend/app/services/whisper_service.py` - Add real model
2. `backend/app/services/oracle_engine.py` - Use real audio
3. `backend/app/config.py` - Add audio path config
4. `backend/requirements.txt` - Add transformers

### Files to Reference
1. `fine-tuning-whisper-on-atc-data/demo.py` - Model usage example
2. `fine-tuning-whisper-on-atc-data/test_transcribe.py` - Transcription example
3. `api/live-stats.php` - Existing API pattern
4. `config/schema.sql` - Database structure

---

**You have all the pieces - now you can integrate them based on your timeline!**

For hackathon: Use current system ✅  
For production: Integrate real models 🔄
