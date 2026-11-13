"""
Test login with your credentials
"""

import requests
import json

print("=" * 70)
print("TESTING LOGIN")
print("=" * 70)

# Test your credentials
credentials = {
    "employee_id": "209",
    "organization": "IndioGo",
    "password": "Pragati@05"
}

print("\n📤 Sending login request with:")
print(json.dumps(credentials, indent=2))

try:
    response = requests.post(
        "http://localhost:8000/auth/login/admin",
        json=credentials
    )
    
    print(f"\n📥 Response Status: {response.status_code}")
    print(f"Response Body: {response.text}")
    
    if response.status_code == 200:
        print("\n✅ LOGIN SUCCESSFUL!")
        data = response.json()
        print(f"Token: {data['access_token'][:50]}...")
        print(f"User ID: {data['user_id']}")
        print(f"Role: {data['role']}")
    else:
        print("\n❌ LOGIN FAILED!")
        print("\nTrying with different variations...")
        
        # Try with "IndiGo" instead
        credentials2 = {
            "employee_id": "209",
            "organization": "IndiGo",
            "password": "Pragati@05"
        }
        
        print("\n📤 Trying with 'IndiGo' (instead of 'IndioGo'):")
        response2 = requests.post(
            "http://localhost:8000/auth/login/admin",
            json=credentials2
        )
        print(f"Response Status: {response2.status_code}")
        
        if response2.status_code == 200:
            print("✅ This worked! Use 'IndiGo' not 'IndioGo'")
        
except Exception as e:
    print(f"\n❌ Error: {e}")

print("\n" + "=" * 70)
print("CORRECT CREDENTIALS:")
print("=" * 70)
print("Employee ID: 209")
print("Organization: IndioGo")
print("Password: Pragati@05")
print("\nMake sure you type them EXACTLY as shown above!")
