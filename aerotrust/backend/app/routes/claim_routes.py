from fastapi import APIRouter, HTTPException
from app.schemas.claim_schema import ClaimGenerateRequest, ClaimResponse, AuthorizePaymentRequest
from app.database.mongodb import flights_collection, evidence_ledger_collection, settlements_collection
from app.services.oracle_engine import OracleEngine
from app.services.payment_service import generate_upi_qr, create_transaction_hash
from datetime import datetime
import uuid

router = APIRouter(prefix="/claim", tags=["Claims"])

@router.post("/generate", response_model=ClaimResponse)
async def generate_claim(request: ClaimGenerateRequest):
    """One-Click Claim Generation"""
    
    # Find flight by PNR
    flight = flights_collection.find_one({"pnr_list": request.pnr})
    
    if not flight:
        raise HTTPException(status_code=404, detail="Flight not found for this PNR")
    
    # Run Oracle Engine
    oracle_result = OracleEngine.analyze_delay(
        flight["flight_id"],
        flight["scheduled_departure"],
        flight["actual_departure"]
    )
    
    # Generate unique IDs
    case_uuid = f"AT-{uuid.uuid4().hex[:8].upper()}"
    claim_id = f"CLM{uuid.uuid4().hex[:6].upper()}"
    
    # Store evidence in ledger (immutable)
    evidence_ledger_collection.insert_one({
        "case_uuid": case_uuid,
        "flight_id": flight["flight_id"],
        "yolo_log": oracle_result["yolo_log"],
        "whisper_hash": oracle_result["whisper_hash"],
        "weather": oracle_result["weather"],
        "fault_type": oracle_result["fault_type"],
        "verified": oracle_result["verified"],
        "timestamp": datetime.utcnow()
    })
    
    # Create settlement record
    settlement = {
        "claim_id": claim_id,
        "pnr": request.pnr,
        "flight_id": flight["flight_id"],
        "fault_type": oracle_result["fault_type"],
        "payout": oracle_result["payout"],
        "status": "Pending" if oracle_result["verified"] else "Rejected",
        "upi_qr": None,
        "transaction_hash": None,
        "created_at": datetime.utcnow()
    }
    
    settlements_collection.insert_one(settlement)
    
    return ClaimResponse(
        claim_id=claim_id,
        flight_id=flight["flight_id"],
        fault_type=oracle_result["fault_type"],
        payout=oracle_result["payout"],
        status=settlement["status"],
        timeline=oracle_result["timeline"],
        upi_qr=None,
        created_at=settlement["created_at"]
    )

@router.post("/authorize")
async def authorize_payment(request: AuthorizePaymentRequest):
    """Admin authorizes payment - generates UPI QR"""
    
    claim = settlements_collection.find_one({"claim_id": request.claim_id})
    
    if not claim:
        raise HTTPException(status_code=404, detail="Claim not found")
    
    if claim["status"] != "Pending":
        raise HTTPException(status_code=400, detail="Claim already processed")
    
    # Generate UPI QR
    upi_qr = generate_upi_qr(claim["payout"], claim["pnr"], claim["claim_id"])
    transaction_hash = create_transaction_hash(claim["claim_id"], claim["payout"], claim["pnr"])
    
    # Update settlement
    settlements_collection.update_one(
        {"claim_id": request.claim_id},
        {"$set": {
            "status": "Approved",
            "upi_qr": upi_qr,
            "transaction_hash": transaction_hash
        }}
    )
    
    return {
        "message": "Payment authorized successfully",
        "claim_id": request.claim_id,
        "upi_qr": upi_qr,
        "transaction_hash": transaction_hash
    }
