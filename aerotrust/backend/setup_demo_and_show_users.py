"""
Setup demo users and show all existing users with their login credentials
"""

from pymongo import MongoClient
import hashlib

# MongoDB connection
client = MongoClient("mongodb://localhost:27017")
db = client["aerotrust"]
users_collection = db["users"]
flights_collection = db["flights"]

def hash_password(password: str) -> str:
    """Simple password hashing using SHA-256"""
    return hashlib.sha256(password.encode()).hexdigest()

print("=" * 70)
print("AEROTRUST - USER SETUP & CREDENTIALS")
print("=" * 70)

# Show existing users first
print("\n📋 EXISTING USERS IN DATABASE:")
print("-" * 70)

existing_users = list(users_collection.find({}))

if existing_users:
    for i, user in enumerate(existing_users, 1):
        print(f"\n  User #{i}:")
        print(f"    Name: {user.get('name', 'N/A')}")
        print(f"    Role: {user.get('role', 'N/A')}")
        
        if user.get('role') == 'passenger':
            print(f"    Login with:")
            print(f"      PNR: {user.get('pnr', 'N/A')}")
            print(f"      Phone: {user.get('phone', 'N/A')}")
        else:  # admin
            print(f"    Login with:")
            print(f"      Employee ID: {user.get('employee_id', 'N/A')}")
            print(f"      Organization: {user.get('organization', 'N/A')}")
            print(f"      Password: (hashed - use the password you registered with)")
else:
    print("  No users found in database")

# Ask if user wants to add demo accounts
print("\n" + "=" * 70)
print("ADDING DEMO ACCOUNTS")
print("=" * 70)

# Check if demo accounts already exist
demo_passenger = users_collection.find_one({"pnr": "PNR123"})
demo_admin = users_collection.find_one({"employee_id": "EMP778"})

if not demo_passenger:
    demo_passenger = {
        "user_id": "USR001",
        "name": "Demo Passenger",
        "pnr": "PNR123",
        "phone": "9876543210",
        "email": "passenger@demo.com",
        "role": "passenger"
    }
    users_collection.insert_one(demo_passenger)
    print("✅ Demo Passenger created")
else:
    print("✅ Demo Passenger already exists")

if not demo_admin:
    demo_admin = {
        "user_id": "ADM001",
        "name": "Demo Admin",
        "employee_id": "EMP778",
        "organization": "IndiGo",
        "email": "admin@indigo.com",
        "password_hash": hash_password("admin123"),
        "role": "admin"
    }
    users_collection.insert_one(demo_admin)
    print("✅ Demo Admin created")
else:
    print("✅ Demo Admin already exists")

# Add demo flight if not exists
demo_flight = flights_collection.find_one({"flight_id": "AI202"})
if not demo_flight:
    from datetime import datetime, timedelta
    
    demo_flight = {
        "flight_id": "AI202",
        "pnr_list": ["PNR123", "PNR456"],
        "scheduled_departure": datetime(2026, 3, 10, 14, 0, 0),
        "actual_departure": datetime(2026, 3, 10, 15, 10, 0),
        "gate_id": "G4",
        "status": "Delayed"
    }
    flights_collection.insert_one(demo_flight)
    print("✅ Demo Flight created")
else:
    print("✅ Demo Flight already exists")

# Show all login credentials
print("\n" + "=" * 70)
print("🔑 ALL LOGIN CREDENTIALS")
print("=" * 70)

all_users = list(users_collection.find({}))

for i, user in enumerate(all_users, 1):
    print(f"\n  Account #{i}: {user.get('name', 'Unknown')}")
    print(f"  Role: {user.get('role', 'N/A').upper()}")
    print(f"  " + "-" * 66)
    
    if user.get('role') == 'passenger':
        print(f"  Login at: http://localhost:3000")
        print(f"  Select: Passenger")
        print(f"  PNR: {user.get('pnr', 'N/A')}")
        print(f"  Phone: {user.get('phone', 'N/A')}")
    else:  # admin
        print(f"  Login at: http://localhost:3000")
        print(f"  Select: Admin")
        print(f"  Employee ID: {user.get('employee_id', 'N/A')}")
        print(f"  Organization: {user.get('organization', 'N/A')}")
        if user.get('employee_id') == 'EMP778':
            print(f"  Password: admin123")
        elif user.get('employee_id') == '209':
            print(f"  Password: (the password you used during registration)")
        else:
            print(f"  Password: (the password you used during registration)")

print("\n" + "=" * 70)
print("✅ SETUP COMPLETE!")
print("=" * 70)
print("\nYou can now login at: http://localhost:3000")
print("\nRecommended: Use Demo Passenger (PNR123 / 9876543210) for quick testing")
