from pymongo import MongoClient
from app.config import settings

client = MongoClient(settings.MONGODB_URL)
db = client[settings.DATABASE_NAME]

# Collections
users_collection = db["users"]
flights_collection = db["flights"]
evidence_ledger_collection = db["evidence_ledger"]
settlements_collection = db["settlements"]

def get_database():
    return db
