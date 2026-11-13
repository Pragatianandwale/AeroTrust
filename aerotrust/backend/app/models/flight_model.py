from pydantic import BaseModel
from typing import List
from datetime import datetime

class Flight(BaseModel):
    flight_id: str
    pnr_list: List[str]
    scheduled_departure: datetime
    actual_departure: datetime
    gate_id: str
    status: str
