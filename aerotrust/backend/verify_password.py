import hashlib

def hash_password(password: str) -> str:
    """Hash password using SHA-256"""
    return hashlib.sha256(password.encode()).hexdigest()

# Your password
password = "Pragati@05"
hashed = hash_password(password)

print("=" * 60)
print("PASSWORD VERIFICATION")
print("=" * 60)
print(f"Password: {password}")
print(f"Hashed:   {hashed}")
print()

# Database hash
db_hash = "75ad52b43456e886728fc31539014ca1620ac2fcc2fe2bbbf77630ab2e16f683"
print(f"DB Hash:  {db_hash}")
print()

# Compare
if hashed == db_hash:
    print("✅ PASSWORD MATCHES!")
else:
    print("❌ PASSWORD DOES NOT MATCH!")
    print()
    print("Difference:")
    print(f"  Generated: {hashed}")
    print(f"  Database:  {db_hash}")

print("=" * 60)

# Test all possible variations
print("\nTesting variations:")
variations = [
    "Pragati@05",
    "pragati@05",
    "Pragati@5",
    "Pragati@005",
]

for var in variations:
    h = hash_password(var)
    match = "✅" if h == db_hash else "❌"
    print(f"{match} '{var}' -> {h[:20]}...")
