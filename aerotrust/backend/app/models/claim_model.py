from pydantic import BaseModel
from typing import Optional
from datetime import datetime

class Claim(BaseModel):
    claim_id: str
    pnr: str
    flight_id: str
    fault_type: str
    payout: int
    status: str
    upi_qr: Optional[str] = None
    transaction_hash: Optional[str] = None
    created_at: datetime
