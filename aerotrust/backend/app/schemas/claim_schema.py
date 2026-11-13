from pydantic import BaseModel
from typing import List, Optional
from datetime import datetime

class ClaimGenerateRequest(BaseModel):
    pnr: str

class ClaimResponse(BaseModel):
    claim_id: str
    flight_id: str
    fault_type: str
    payout: int
    status: str
    timeline: List[dict]
    upi_qr: Optional[str] = None
    created_at: datetime

class AuthorizePaymentRequest(BaseModel):
    claim_id: str
