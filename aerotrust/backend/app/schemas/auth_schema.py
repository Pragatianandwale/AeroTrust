from pydantic import BaseModel
from typing import Optional

class PassengerLoginRequest(BaseModel):
    pnr: str
    phone: str

class AdminLoginRequest(BaseModel):
    employee_id: str
    organization: str
    password: str

class PassengerRegisterRequest(BaseModel):
    name: str
    pnr: str
    phone: str
    email: Optional[str] = None

class AdminRegisterRequest(BaseModel):
    name: str
    employee_id: str
    organization: str
    email: str
    password: str

class TokenResponse(BaseModel):
    access_token: str
    token_type: str = "bearer"
    user_id: str
    role: str
