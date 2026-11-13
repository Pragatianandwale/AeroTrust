from fastapi import APIRouter
from app.database.mongodb import evidence_ledger_collection, settlements_collection
from typing import List

router = APIRouter(prefix="/admin", tags=["Admin"])

@router.get("/claims")
async def get_all_claims():
    """Get all claims for admin dashboard"""
    
    claims = list(settlements_collection.find({}, {"_id": 0}))
    
    return {"claims": claims}

@router.get("/evidence-feed")
async def get_evidence_feed():
    """Live evidence feed - YOLO + Whisper logs"""
    
    evidence = list(evidence_ledger_collection.find({}, {"_id": 0}).sort("timestamp", -1).limit(50))
    
    return {"evidence": evidence}
