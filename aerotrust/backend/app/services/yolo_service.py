import random
from datetime import datetime, timedelta

def simulate_yolo_detection(flight_id: str, scheduled_time: datetime, actual_time: datetime):
    """Simulate YOLOv8 ground activity detection"""
    delay_minutes = (actual_time - scheduled_time).total_seconds() / 60
    
    scenarios = [
        {
            "log": f"Ground crew delay detected for {int(delay_minutes)} mins",
            "activity_duration": delay_minutes,
            "detected_issue": "crew_delay"
        },
        {
            "log": f"Fuel truck delay observed for {int(delay_minutes - 10)} mins",
            "activity_duration": delay_minutes - 10,
            "detected_issue": "fuel_delay"
        },
        {
            "log": f"Gate blocking detected for {int(delay_minutes)} mins",
            "activity_duration": delay_minutes,
            "detected_issue": "gate_block"
        },
        {
            "log": "Normal ground operations observed",
            "activity_duration": 20,
            "detected_issue": "none"
        }
    ]
    
    # Logic-based selection
    if delay_minutes > 45:
        return scenarios[0]  # Crew delay
    elif delay_minutes > 30:
        return scenarios[1]  # Fuel delay
    elif delay_minutes > 15:
        return scenarios[2]  # Gate block
    else:
        return scenarios[3]  # Normal
