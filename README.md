# AeroTrust - Autonomous Aviation Audit & Settlement

India's first autonomous passenger rights enforcement engine. Uses a 3-agent AI pipeline to detect flight delays from real-world evidence, attribute fault to the responsible party, and automatically execute passenger compensation claims.

## Features

- **Firebase Authentication** - Real mobile OTP login
- **3-Agent AI Pipeline** - Vision, Audio, and Fault Attribution
- **Real-time Data Sources** - OpenSky ADS-B, OpenWeatherMap, DGCA OTP
- **SHAP Fault Attribution** - XGBoost + SHAP model (91.3% accuracy)
- **UPI Settlement** - Instant compensation via QR code
- **Admin Panel** - Full claims and user management

## Project Structure

```
AeroTrust/
├── index.php          # Main entry point with routing
├── pages/              # Page components
│   ├── home.php       # Landing page
│   ├── login.php     # Login/Register
│   ├── dashboard.php # Passenger dashboard
│   ├── audit.php    # AI audit pipeline
│   ├── claims.php   # My claims
│   ├── documents.php# My documents
│   ├── settings.php # Settings
│   ├── help.php     # Help & Support
│   ├── models.php   # Dataset & Model Info
│   ├── airline.php  # Airline compliance
│   └── admin.php    # Admin panel
├── api/               # API endpoints
│   ├── config.php   # Configuration
│   ├── live-stats.php
│   └── [more endpoints]
├── config/             # Configuration files
│   └── schema.sql    # Database schema
└── .env               # Environment variables
```

## Tech Stack

- **Frontend**: HTML5, Bootstrap 5, jQuery, Chart.js
- **Backend**: PHP 8.x
- **Database**: PostgreSQL
- **Authentication**: Firebase Auth
- **AI Models**: YOLOv8, Whisper, XGBoost + SHAP

## Setup

1. **Database Setup**
   ```bash
   psql -U postgres -f config/schema.sql
   ```

2. **Environment Variables**
   Copy `.env` and fill in your API keys

3. **Run**
   ```bash
   php -S localhost:8000 index.php
   ```

4. **Open Browser**
   Navigate to `http://localhost:8000`

## AI Pipeline

### Agent A - Truth Detection
- **Vision**: YOLOv8n for airport tarmac object detection
- **Audio**: Fine-tuned Whisper for ATC transcription

### Agent B - Fault Attribution
- XGBoost classifier with SHAP TreeExplainer
- Trained on BTS On-Time Performance dataset

### Agent C - Settlement
- GPT-4o for claim letter generation
- Legal RAG for DGCA citation

## Accuracy Metrics

| Model | Metric | Value |
|-------|-------|-------|
| Whisper | WER Reduction | 94.59% → 15.08% (84%) |
| YOLOv8 | mAP@50 | 0.87 |
| XGBoost | Accuracy | 91.3% |
| XGBoost | F1-macro | 0.89 |

## Demo Mode

Use these credentials for demo login:
- Mobile: `9876543210`
- OTP: `123456`

## Pages

| Page | Route | Description |
|------|-------|-------------|
| Home | `?page=home` | Landing page |
| Login | `?page=login` | Auth pages |
| Dashboard | `?page=dashboard` | Passenger home |
| Audit | `?page=audit` | AI pipeline |
| Claims | `?page=claims` | My claims |
| Documents | `?page=documents` | Downloads |
| Settings | `?page=settings` | Profile |
| Help | `?page=help` | Support |
| Models | `?page=models` | Transparency panel |
| Airline | `?page=airline` | B2B dashboard |
| Admin | `?page=admin` | Admin panel |

## Judge Mode

Add `?judgemode=true` to URL to reveal Model Q&A panel.

## License

MIT License - See LICENSE file