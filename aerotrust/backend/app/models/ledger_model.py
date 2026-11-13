from pydantic import BaseModel
from datetime import datetime

class EvidenceLedger(BaseModel):
    case_uuid: str
    flight_id: str
    yolo_log: str
    whisper_hash: str
    weather: str
    fault_type: str
    verified: bool
    timestamp: datetime
