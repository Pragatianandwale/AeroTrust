from fastapi import APIRouter, HTTPException
from app.schemas.auth_schema import PassengerLoginRequest, AdminLoginRequest, PassengerRegisterRequest, AdminRegisterRequest, TokenResponse
from app.database.mongodb import users_collection
from app.utils.jwt_handler import create_access_token
import hashlib
import uuid

router = APIRouter(prefix="/auth", tags=["Authentication"])

def hash_password(password: str) -> str:
    """Simple password hashing using SHA-256"""
    return hashlib.sha256(password.encode()).hexdigest()

def verify_password(plain_password: str, hashed_password: str) -> bool:
    """Verify password against hash"""
    return hash_password(plain_password) == hashed_password

@router.post("/login/passenger", response_model=TokenResponse)
async def passenger_login(request: PassengerLoginRequest):
    """Passenger login using PNR + Phone Number"""
    
    user = users_collection.find_one({
        "pnr": request.pnr,
        "phone": request.phone,
        "role": "passenger"
    })
    
    if not user:
        raise HTTPException(status_code=401, detail="Invalid PNR or Phone Number")
    
    token = create_access_token({"user_id": user["user_id"], "role": "passenger"})
    
    return TokenResponse(
        access_token=token,
        user_id=user["user_id"],
        role="passenger"
    )

@router.post("/login/admin", response_model=TokenResponse)
async def admin_login(request: AdminLoginRequest):
    """Admin login using Employee ID + Organization"""
    
    # Debug logging
    print(f"🔍 Login attempt:")
    print(f"   Employee ID: '{request.employee_id}'")
    print(f"   Organization: '{request.organization}'")
    print(f"   Password length: {len(request.password)}")
    
    user = users_collection.find_one({
        "employee_id": request.employee_id,
        "organization": request.organization,
        "role": "admin"
    })
    
    if not user:
        print(f"❌ User not found with employee_id='{request.employee_id}' and organization='{request.organization}'")
        # Show what users exist
        all_admins = list(users_collection.find({"role": "admin"}, {"employee_id": 1, "organization": 1}))
        print(f"   Available admins: {all_admins}")
        raise HTTPException(status_code=401, detail="Invalid credentials")
    
    print(f"✅ User found: {user.get('name')}")
    
    # Verify password
    if not verify_password(request.password, user["password_hash"]):
        print(f"❌ Password verification failed")
        raise HTTPException(status_code=401, detail="Invalid credentials")
    
    print(f"✅ Password verified successfully")
    
    token = create_access_token({"user_id": user["user_id"], "role": "admin"})
    
    return TokenResponse(
        access_token=token,
        user_id=user["user_id"],
        role="admin"
    )

@router.post("/register/passenger", response_model=TokenResponse)
async def passenger_register(request: PassengerRegisterRequest):
    """Register new passenger"""
    
    # Check if user already exists
    existing_user = users_collection.find_one({
        "$or": [
            {"pnr": request.pnr},
            {"phone": request.phone}
        ]
    })
    
    if existing_user:
        raise HTTPException(status_code=400, detail="User with this PNR or phone already exists")
    
    # Create new user
    user_id = f"USR{uuid.uuid4().hex[:6].upper()}"
    new_user = {
        "user_id": user_id,
        "name": request.name,
        "pnr": request.pnr,
        "phone": request.phone,
        "email": request.email,
        "role": "passenger"
    }
    
    users_collection.insert_one(new_user)
    
    token = create_access_token({"user_id": user_id, "role": "passenger"})
    
    return TokenResponse(
        access_token=token,
        user_id=user_id,
        role="passenger"
    )

@router.post("/register/admin", response_model=TokenResponse)
async def admin_register(request: AdminRegisterRequest):
    """Register new admin"""
    
    # Check if admin already exists
    existing_admin = users_collection.find_one({
        "$or": [
            {"employee_id": request.employee_id},
            {"email": request.email}
        ]
    })
    
    if existing_admin:
        raise HTTPException(status_code=400, detail="Admin with this Employee ID or email already exists")
    
    # Hash password
    password_hash = hash_password(request.password)
    
    # Create new admin
    user_id = f"ADM{uuid.uuid4().hex[:6].upper()}"
    new_admin = {
        "user_id": user_id,
        "name": request.name,
        "employee_id": request.employee_id,
        "organization": request.organization,
        "email": request.email,
        "password_hash": password_hash,
        "role": "admin"
    }
    
    users_collection.insert_one(new_admin)
    
    token = create_access_token({"user_id": user_id, "role": "admin"})
    
    return TokenResponse(
        access_token=token,
        user_id=user_id,
        role="admin"
    )
