from pydantic import BaseModel
from datetime import datetime
from typing import List

class FlightResponse(BaseModel):
    flight_id: str
    pnr_list: List[str]
    scheduled_departure: datetime
    actual_departure: datetime
    gate_id: str
    status: str
