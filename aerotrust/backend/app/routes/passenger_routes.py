from fastapi import APIRouter, HTTPException
from app.schemas.flight_schema import FlightResponse
from app.database.mongodb import flights_collection

router = APIRouter(prefix="/passenger", tags=["Passenger"])

@router.get("/flight/{pnr}", response_model=FlightResponse)
async def get_flight_details(pnr: str):
    """Get flight details using PNR"""
    
    flight = flights_collection.find_one({"pnr_list": pnr})
    
    if not flight:
        raise HTTPException(status_code=404, detail="Flight not found for this PNR")
    
    return FlightResponse(**flight)
