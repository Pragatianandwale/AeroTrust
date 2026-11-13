"""
View all data stored in AeroTrust MongoDB database
"""

from pymongo import MongoClient
import json
from datetime import datetime

# MongoDB connection
try:
    client = MongoClient("mongodb://localhost:27017", serverSelectionTimeoutMS=2000)
    client.server_info()  # Test connection
    db = client["aerotrust"]
    print("✅ Connected to MongoDB successfully!\n")
except Exception as e:
    print(f"❌ MongoDB connection failed: {e}")
    print("\nMake sure MongoDB is running:")
    print("  Run: mongod")
    exit(1)

# Get all collections
collections = db.list_collection_names()

print("=" * 60)
print("AEROTRUST DATABASE - ALL STORED DATA")
print("=" * 60)
print(f"\nDatabase: aerotrust")
print(f"Collections found: {len(collections)}")
print(f"Collections: {', '.join(collections) if collections else 'None'}\n")

# Function to convert ObjectId to string for JSON serialization
def convert_objectid(obj):
    if isinstance(obj, dict):
        return {k: convert_objectid(v) for k, v in obj.items()}
    elif isinstance(obj, list):
        return [convert_objectid(item) for item in obj]
    elif hasattr(obj, '__str__') and type(obj).__name__ == 'ObjectId':
        return str(obj)
    elif isinstance(obj, datetime):
        return obj.isoformat()
    return obj

# Display data from each collection
for collection_name in collections:
    collection = db[collection_name]
    count = collection.count_documents({})
    
    print("=" * 60)
    print(f"📦 COLLECTION: {collection_name}")
    print("=" * 60)
    print(f"Total documents: {count}\n")
    
    if count == 0:
        print("  (empty)\n")
        continue
    
    # Get all documents
    documents = list(collection.find({}))
    
    for i, doc in enumerate(documents, 1):
        print(f"  Document #{i}:")
        print("  " + "-" * 56)
        
        # Convert ObjectId to string
        doc_clean = convert_objectid(doc)
        
        # Pretty print each field
        for key, value in doc_clean.items():
            if key == '_id':
                continue  # Skip MongoDB internal ID
            
            if isinstance(value, dict):
                print(f"    {key}:")
                for sub_key, sub_value in value.items():
                    print(f"      {sub_key}: {sub_value}")
            elif isinstance(value, list):
                print(f"    {key}: {value}")
            else:
                print(f"    {key}: {value}")
        print()

# Summary
print("=" * 60)
print("SUMMARY")
print("=" * 60)

total_docs = 0
for collection_name in collections:
    count = db[collection_name].count_documents({})
    total_docs += count
    print(f"  {collection_name}: {count} documents")

print(f"\nTotal documents across all collections: {total_docs}")

# Check if demo data exists
print("\n" + "=" * 60)
print("DEMO ACCOUNTS STATUS")
print("=" * 60)

users_collection = db["users"]

demo_passenger = users_collection.find_one({"pnr": "PNR123"})
demo_admin = users_collection.find_one({"employee_id": "EMP778"})

if demo_passenger:
    print("✅ Demo Passenger exists (PNR123 / 9876543210)")
else:
    print("❌ Demo Passenger NOT found")

if demo_admin:
    print("✅ Demo Admin exists (EMP778 / IndiGo / admin123)")
else:
    print("❌ Demo Admin NOT found")

print("\n" + "=" * 60)
print("END OF DATABASE VIEW")
print("=" * 60)
