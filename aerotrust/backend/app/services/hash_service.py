import hashlib
import json
from datetime import datetime

def generate_sha256_hash(data: dict) -> str:
    """Generate SHA-256 hash for immutable ledger"""
    data_string = json.dumps(data, sort_keys=True, default=str)
    return hashlib.sha256(data_string.encode()).hexdigest()

def create_evidence_hash(yolo_log: str, whisper_transcript: str, weather: str, timestamp: datetime) -> str:
    """Create combined hash for evidence"""
    evidence_data = {
        "yolo_log": yolo_log,
        "whisper_transcript": whisper_transcript,
        "weather": weather,
        "timestamp": timestamp.isoformat()
    }
    return generate_sha256_hash(evidence_data)
