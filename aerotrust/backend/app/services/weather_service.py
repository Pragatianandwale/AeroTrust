import random
import requests
from app.config import settings

def get_weather_data(location: str = "Delhi"):
    """Get weather data - mock or real API"""
    
    # Mock weather data for demo - weighted towards good weather for better demo
    weather_conditions = ["Clear", "Clear", "Clear", "Cloudy", "Cloudy", "Light Rain"]
    
    # Simulate weather API call
    weather = random.choice(weather_conditions)
    
    return {
        "condition": weather,
        "is_bad_weather": weather in ["Heavy Rain", "Thunderstorm", "Fog"],
        "location": location
    }

def check_weather_override(weather_condition: str) -> bool:
    """Check if weather should override fault detection"""
    bad_weather_conditions = ["Heavy Rain", "Thunderstorm", "Fog", "Severe Weather"]
    return weather_condition in bad_weather_conditions
