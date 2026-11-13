from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from app.routes import auth_routes, passenger_routes, claim_routes, admin_routes, ledger_routes
from app.utils.logger import log_event

app = FastAPI(
    title="AeroTrust API",
    description="AI-Powered Aviation Compensation Platform",
    version="1.0.0"
)

# CORS middleware
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Include routers
app.include_router(auth_routes.router)
app.include_router(passenger_routes.router)
app.include_router(claim_routes.router)
app.include_router(admin_routes.router)
app.include_router(ledger_routes.router)

@app.get("/")
async def root():
    return {
        "message": "AeroTrust API - Aviation Compensation Platform",
        "version": "1.0.0",
        "status": "operational"
    }

@app.get("/health")
async def health_check():
    log_event("HEALTH_CHECK", "API health check performed")
    return {"status": "healthy"}

if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="0.0.0.0", port=8000)
