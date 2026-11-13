import random
from app.services.hash_service import generate_sha256_hash

def generate_upi_qr(amount: int, pnr: str, claim_id: str) -> str:
    """Generate UPI QR code string"""
    # UPI payment URL format
    upi_id = "aerotrust@paytm"  # Mock UPI ID
    
    upi_string = f"upi://pay?pa={upi_id}&pn=AeroTrust&am={amount}&cu=INR&tn=Claim-{claim_id}-PNR-{pnr}"
    
    return upi_string

def create_transaction_hash(claim_id: str, amount: int, pnr: str) -> str:
    """Create transaction hash for payment proof"""
    transaction_data = {
        "claim_id": claim_id,
        "amount": amount,
        "pnr": pnr,
        "status": "completed"
    }
    return generate_sha256_hash(transaction_data)
