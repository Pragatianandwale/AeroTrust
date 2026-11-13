from fastapi import APIRouter
from app.database.mongodb import evidence_ledger_collection, settlements_collection

router = APIRouter(prefix="/ledger", tags=["Ledger"])

@router.get("/view")
async def view_ledger():
    """View immutable blockchain-like ledger"""
    
    evidence = list(evidence_ledger_collection.find({}, {"_id": 0}))
    settlements = list(settlements_collection.find({}, {"_id": 0}))
    
    return {
        "evidence_ledger": evidence,
        "settlements": settlements
    }
