from datetime import datetime
from app.services.yolo_service import simulate_yolo_detection
from app.services.whisper_service import simulate_whisper_transcript
from app.services.weather_service import get_weather_data, check_weather_override
from app.services.hash_service import create_evidence_hash
from app.utils.logger import log_event

class OracleEngine:
    """Core AI Logic Engine - Determines fault and payout"""
    
    PAYOUT_MAP = {
        "Crew Late": 10000,
        "Fuel Delay": 7500,
        "Gate Block": 5500,
        "Logistics Failure": 8000,
        "Weather": 0,
        "No Fault": 0
    }
    
    @staticmethod
    def analyze_delay(flight_id: str, scheduled_time: datetime, actual_time: datetime, location: str = "Delhi"):
        """Main oracle logic - analyzes delay and determines fault"""
        
        log_event("ORACLE_START", f"Analyzing flight {flight_id}")
        
        # Step 1: Get YOLO detection
        yolo_result = simulate_yolo_detection(flight_id, scheduled_time, actual_time)
        log_event("YOLO_DETECTION", yolo_result["log"])
        
        # Step 2: Get Whisper transcript
        delay_type = yolo_result["detected_issue"]
        whisper_result = simulate_whisper_transcript(flight_id, delay_type)
        log_event("WHISPER_TRANSCRIPT", whisper_result["transcript"])
        
        # Step 3: Get weather data
        weather_data = get_weather_data(location)
        log_event("WEATHER_CHECK", f"Weather: {weather_data['condition']}")
        
        # Step 4: Apply Oracle Logic
        fault_type = "No Fault"
        verified = False
        
        # Check ground activity duration
        if yolo_result["activity_duration"] > 45:
            fault_type = "Logistics Failure"
            verified = True
        
        # Check Whisper transcript for crew delay
        if whisper_result["contains_crew_delay"]:
            fault_type = "Crew Late"
            verified = True
        
        # Check specific delay types
        if "fuel" in yolo_result["detected_issue"]:
            fault_type = "Fuel Delay"
            verified = True
        elif "gate" in yolo_result["detected_issue"]:
            fault_type = "Gate Block"
            verified = True
        
        # Weather override - if bad weather, no payout
        if check_weather_override(weather_data["condition"]):
            fault_type = "Weather"
            verified = False
            log_event("WEATHER_OVERRIDE", "Bad weather detected - No payout")
        
        # Step 5: Calculate payout
        payout = OracleEngine.PAYOUT_MAP.get(fault_type, 0)
        
        # Step 6: Create evidence hash
        evidence_hash = create_evidence_hash(
            yolo_result["log"],
            whisper_result["transcript"],
            weather_data["condition"],
            datetime.utcnow()
        )
        
        log_event("ORACLE_COMPLETE", f"Fault: {fault_type}, Payout: ₹{payout}, Verified: {verified}")
        
        return {
            "fault_type": fault_type,
            "payout": payout,
            "verified": verified,
            "yolo_log": yolo_result["log"],
            "whisper_transcript": whisper_result["transcript"],
            "whisper_hash": whisper_result["hash"],
            "weather": weather_data["condition"],
            "evidence_hash": evidence_hash,
            "timeline": [
                {"step": "YOLO Detection", "result": yolo_result["log"]},
                {"step": "Whisper Analysis", "result": whisper_result["transcript"]},
                {"step": "Weather Check", "result": weather_data["condition"]},
                {"step": "Fault Determination", "result": fault_type},
                {"step": "Payout Calculation", "result": f"₹{payout}"}
            ]
        }
