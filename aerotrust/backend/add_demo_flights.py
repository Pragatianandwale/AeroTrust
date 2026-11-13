from app.database.mongodb import flights_collection
from datetime import datetime, timedelta

# Clear existing flights
flights_collection.delete_many({})

# Add multiple demo flights
demo_flights = [
    {
        "flight_id": "AI202",
        "pnr_list": ["PNR123", "PNR456"],
        "scheduled_departure": datetime(2026, 3, 10, 14, 0),
        "actual_departure": datetime(2026, 3, 10, 15, 10),
        "gate_id": "G4",
        "status": "Delayed"
    },
    {
        "flight_id": "6E301",
        "pnr_list": ["PNR789", "PNR101"],
        "scheduled_departure": datetime(2026, 3, 11, 10, 30),
        "actual_departure": datetime(2026, 3, 11, 11, 45),
        "gate_id": "G7",
        "status": "Delayed"
    },
    {
        "flight_id": "SG502",
        "pnr_list": ["PNR202", "PNR303"],
        "scheduled_departure": datetime(2026, 3, 12, 16, 15),
        "actual_departure": datetime(2026, 3, 12, 17, 30),
        "gate_id": "G2",
        "status": "Delayed"
    },
    {
        "flight_id": "UK707",
        "pnr_list": ["PNR404", "PNR505"],
        "scheduled_departure": datetime(2026, 3, 13, 8, 0),
        "actual_departure": datetime(2026, 3, 13, 9, 20),
        "gate_id": "G5",
        "status": "Delayed"
    },
    {
        "flight_id": "AI505",
        "pnr_list": ["PNR606", "PNR707"],
        "scheduled_departure": datetime(2026, 3, 14, 12, 45),
        "actual_departure": datetime(2026, 3, 14, 12, 50),
        "gate_id": "G1",
        "status": "On Time"
    }
]

# Insert flights
result = flights_collection.insert_many(demo_flights)

print("=" * 60)
print("DEMO FLIGHTS ADDED")
print("=" * 60)
print(f"✅ Added {len(result.inserted_ids)} flights")
print()

for flight in demo_flights:
    delay_mins = (flight["actual_departure"] - flight["scheduled_departure"]).total_seconds() / 60
    print(f"Flight {flight['flight_id']}:")
    print(f"  PNRs: {', '.join(flight['pnr_list'])}")
    print(f"  Delay: {int(delay_mins)} minutes")
    print(f"  Status: {flight['status']}")
    print()

print("=" * 60)
print("You can now use these PNRs in the passenger dashboard:")
for flight in demo_flights:
    print(f"  {flight['pnr_list'][0]} - Flight {flight['flight_id']}")
print("=" * 60)
