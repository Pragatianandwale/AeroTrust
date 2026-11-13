"""
Setup demo users in MongoDB for AeroTrust
Run this script to create demo passenger and admin accounts
"""

from pymongo import MongoClient
import hashlib

# MongoDB connection
client = MongoClient("mongodb://localhost:27017")
db = client["aerotrust"]
users_collection = db["users"]

def hash_password(password: str) -> str:
    """Simple password hashing using SHA-256"""
    return hashlib.sha256(password.encode()).hexdigest()

# Clear existing demo users
users_collection.delete_many({"user_id": {"$in": ["USR001", "ADM001"]}})

# Create demo passenger
demo_passenger = {
    "user_id": "USR001",
    "name": "Demo Passenger",
    "pnr": "PNR123",
    "phone": "9876543210",
    "email": "passenger@demo.com",
    "role": "passenger"
}

# Create demo admin
demo_admin = {
    "user_id": "ADM001",
    "name": "Demo Admin",
    "employee_id": "EMP778",
    "organization": "IndiGo",
    "email": "admin@indigo.com",
    "password_hash": hash_password("admin123"),
    "role": "admin"
}

# Insert demo users
users_collection.insert_one(demo_passenger)
users_collection.insert_one(demo_admin)

print("✅ Demo users created successfully!")
print("\nPassenger Login:")
print("  PNR: PNR123")
print("  Phone: 9876543210")
print("\nAdmin Login:")
print("  Employee ID: EMP778")
print("  Organization: IndiGo")
print("  Password: admin123")
