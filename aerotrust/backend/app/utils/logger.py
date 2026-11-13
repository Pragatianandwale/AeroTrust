import logging
from datetime import datetime

logging.basicConfig(
    level=logging.INFO,
    format='%(asctime)s - %(name)s - %(levelname)s - %(message)s'
)

logger = logging.getLogger("AeroTrust")

def log_event(event_type: str, message: str):
    logger.info(f"[{event_type}] {message}")
