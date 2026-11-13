"""
Fix password for existing user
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

print("=" * 70)
print("PASSWORD CHECKER & FIXER")
print("=" * 70)

# Get your account
your_account = users_collection.find_one({"employee_id": "209"})

if not your_account:
    print("❌ Account with Employee ID 209 not found!")
    exit(1)

print(f"\n✅ Found your account:")
print(f"   Name: {your_account['name']}")
print(f"   Employee ID: {your_account['employee_id']}")
print(f"   Organization: {your_account['organization']}")
print(f"   Current password hash: {your_account['password_hash']}")

# Test the password you're trying to use
test_password = "Pragati@05"
test_hash = hash_password(test_password)

print(f"\n🔍 Testing password: {test_password}")
print(f"   Generated hash: {test_hash}")

if test_hash == your_account['password_hash']:
    print("   ✅ Password matches! Login should work.")
else:
    print("   ❌ Password does NOT match!")
    print("\n   This means you registered with a different password.")
    print("\n   Options:")
    print("   1. Try to remember the password you used during registration")
    print("   2. Let me reset it to 'Pragati@05'")
    
    choice = input("\n   Reset password to 'Pragati@05'? (yes/no): ").strip().lower()
    
    if choice == 'yes' or choice == 'y':
        # Update password
        users_collection.update_one(
            {"employee_id": "209"},
            {"$set": {"password_hash": test_hash}}
        )
        print("\n   ✅ Password reset successfully!")
        print(f"\n   You can now login with:")
        print(f"      Employee ID: 209")
        print(f"      Organization: IndioGo")
        print(f"      Password: Pragati@05")
    else:
        print("\n   Password not changed.")
        print("   Try using the Demo Admin account instead:")
        print("      Employee ID: EMP778")
        print("      Organization: IndiGo")
        print("      Password: admin123")

print("\n" + "=" * 70)
