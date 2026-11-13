from pydantic import BaseModel, Field
from typing import Optional, Literal

class UserBase(BaseModel):
    user_id: str
    role: Literal["passenger", "admin"]

class PassengerUser(UserBase):
    role: Literal["passenger"] = "passenger"
    pnr: str
    phone: str

class AdminUser(UserBase):
    role: Literal["admin"] = "admin"
    employee_id: str
    organization: str
    password_hash: str

class UserInDB(BaseModel):
    user_id: str
    role: str
    pnr: Optional[str] = None
    phone: Optional[str] = None
    employee_id: Optional[str] = None
    organization: Optional[str] = None
    password_hash: Optional[str] = None
