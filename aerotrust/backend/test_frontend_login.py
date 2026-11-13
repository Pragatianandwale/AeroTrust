import requests
import json

print("=" * 70)
print("FRONTEND LOGIN SIMULATION - DETAILED TEST")
print("=" * 70)

# Test data
test_cases = [
    {
        "name": "Your Account - Correct Data",
        "data": {
            "employee_id": "209",
            "organization": "IndioGo",
            "password": "Pragati@05"
        }
    },
    {
        "name": "Your Account - With Email (Browser Autofill Bug)",
        "data": {
            "employee_id": "209",
            "organization": "walepragati05@gmail.com",
            "password": "Pragati@05"
        }
    },
    {
        "name": "Demo Admin Account",
        "data": {
            "employee_id": "EMP778",
            "organization": "IndiGo",
            "password": "admin123"
        }
    }
]

url = "http://localhost:8000/auth/login/admin"
headers = {
    "Content-Type": "application/json"
}

for i, test in enumerate(test_cases, 1):
    print(f"\n{'=' * 70}")
    print(f"TEST {i}: {test['name']}")
    print(f"{'=' * 70}")
    
    data = test['data']
    print(f"📤 Sending:")
    print(f"   Employee ID:  '{data['employee_id']}'")
    print(f"   Organization: '{data['organization']}'")
    print(f"   Password:     '{data['password']}'")
    print()
    
    try:
        response = requests.post(url, json=data, headers=headers)
        
        print(f"📥 Response:")
        print(f"   Status Code: {response.status_code}")
        
        if response.status_code == 200:
            print(f"   ✅ SUCCESS!")
            result = response.json()
            print(f"   Token: {result['access_token'][:50]}...")
            print(f"   User ID: {result['user_id']}")
            print(f"   Role: {result['role']}")
        else:
            print(f"   ❌ FAILED!")
            try:
                error = response.json()
                print(f"   Error: {error.get('detail', 'Unknown error')}")
            except:
                print(f"   Error: {response.text}")
    
    except Exception as e:
        print(f"   ❌ EXCEPTION: {str(e)}")

print(f"\n{'=' * 70}")
print("SUMMARY")
print(f"{'=' * 70}")
print()
print("If Test 1 passes but Test 2 fails:")
print("  → Browser autofill is putting email in Organization field")
print("  → Solution: Clear the field and type 'IndioGo' manually")
print()
print("If all tests fail:")
print("  → Backend might not be running")
print("  → Check: http://localhost:8000/health")
print()
print("If Test 1 fails:")
print("  → Check database has correct data")
print("  → Run: python view_database.py")
print(f"{'=' * 70}")
