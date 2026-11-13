import random
from app.services.hash_service import generate_sha256_hash

def simulate_whisper_transcript(flight_id: str, delay_type: str):
    """Simulate Whisper AI audio transcript processing"""
    
    transcripts = {
        "crew_delay": [
            "Tower, this is flight {flight_id}. We have a crew delay situation. First officer is running late.",
            "Ground control, {flight_id} here. Cabin crew member delayed due to traffic. Requesting gate hold.",
            "ATC, {flight_id}. We're experiencing crew scheduling issues. Standby crew en route."
        ],
        "fuel_delay": [
            "Tower, {flight_id}. Fuel truck is delayed. Requesting revised departure slot.",
            "Ground, this is {flight_id}. Fueling operation taking longer than expected.",
        ],
        "gate_block": [
            "Tower, {flight_id}. Previous aircraft still at our assigned gate. Requesting alternate gate.",
            "Ground control, {flight_id}. Gate blocked by maintenance vehicle. Awaiting clearance.",
        ],
        "weather": [
            "ATC, {flight_id}. Holding due to weather conditions. Awaiting clearance.",
            "Tower, {flight_id}. Severe weather reported on departure route. Requesting delay.",
        ],
        "normal": [
            "Tower, {flight_id}. Ready for pushback. All systems normal.",
            "Ground, {flight_id}. Boarding complete. Requesting taxi clearance.",
        ]
    }
    
    transcript_list = transcripts.get(delay_type, transcripts["normal"])
    selected_transcript = random.choice(transcript_list).format(flight_id=flight_id)
    
    # Generate hash for transcript
    transcript_hash = generate_sha256_hash({"transcript": selected_transcript, "flight_id": flight_id})
    
    return {
        "transcript": selected_transcript,
        "hash": transcript_hash,
        "contains_crew_delay": "crew delay" in selected_transcript.lower() or "crew" in selected_transcript.lower()
    }
