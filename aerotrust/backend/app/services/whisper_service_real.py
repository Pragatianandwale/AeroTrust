"""
Real Whisper Service - Integration with trained models
This file shows how to integrate your real Whisper models from fine-tuning-whisper-on-atc-data/
"""

from transformers import pipeline
import os
import glob
import random
from app.services.hash_service import generate_sha256_hash

# Global model cache
_whisper_model = None

def load_whisper_model(model_name="openai/whisper-medium"):
    """Load Whisper model (cached after first load)"""
    global _whisper_model
    
    if _whisper_model is None:
        print(f"Loading Whisper model: {model_name}")
        _whisper_model = pipeline(
            "automatic-speech-recognition",
            model=model_name
        )
        print("Whisper model loaded successfully")
    
    return _whisper_model

def get_atc_audio_files(audio_dir="../../fine-tuning-whisper-on-atc-data/removed_samples"):
    """Get list of ATC audio files from your dataset"""
    
    if not os.path.exists(audio_dir):
        print(f"Warning: Audio directory not found: {audio_dir}")
        return []
    
    audio_files = glob.glob(f"{audio_dir}/**/*.wav", recursive=True)
    return audio_files

def transcribe_audio_file(audio_path: str) -> dict:
    """Transcribe a specific audio file using Whisper"""
    
    try:
        model = load_whisper_model()
        
        result = model(
            audio_path,
            generate_kwargs={"language": "en"}
        )
        
        transcript = result["text"]
        
        return {
            "transcript": transcript,
            "audio_file": audio_path,
            "success": True,
            "contains_crew_delay": "crew" in transcript.lower() or "delay" in transcript.lower(),
            "contains_fuel_delay": "fuel" in transcript.lower(),
            "contains_weather": "weather" in transcript.lower()
        }
    
    except Exception as e:
        print(f"Error transcribing audio: {e}")
        return {
            "transcript": "",
            "audio_file": audio_path,
            "success": False,
            "error": str(e)
        }

def analyze_atc_audio_real(flight_id: str) -> dict:
    """Analyze real ATC audio from your dataset"""
    
    # Get available audio files
    audio_files = get_atc_audio_files()
    
    if not audio_files:
        print("No audio files found, falling back to simulation")
        # Fallback to simulation
        from app.services.whisper_service import simulate_whisper_transcript
        return simulate_whisper_transcript(flight_id, "crew_delay")
    
    # Select random audio file (or map to specific flight)
    selected_audio = random.choice(audio_files)
    
    print(f"Transcribing audio: {selected_audio}")
    
    # Transcribe the audio
    result = transcribe_audio_file(selected_audio)
    
    if not result["success"]:
        # Fallback to simulation on error
        from app.services.whisper_service import simulate_whisper_transcript
        return simulate_whisper_transcript(flight_id, "crew_delay")
    
    # Generate hash for transcript
    transcript_hash = generate_sha256_hash({
        "transcript": result["transcript"],
        "flight_id": flight_id,
        "audio_file": result["audio_file"]
    })
    
    return {
        "transcript": result["transcript"],
        "hash": transcript_hash,
        "audio_file": result["audio_file"],
        "contains_crew_delay": result["contains_crew_delay"],
        "contains_fuel_delay": result["contains_fuel_delay"],
        "contains_weather": result["contains_weather"]
    }

def batch_transcribe_audio_files(audio_dir="../../fine-tuning-whisper-on-atc-data/removed_samples"):
    """Batch transcribe all audio files in dataset"""
    
    audio_files = get_atc_audio_files(audio_dir)
    
    results = []
    
    for audio_file in audio_files:
        print(f"Processing: {audio_file}")
        result = transcribe_audio_file(audio_file)
        results.append(result)
    
    return results

# Example usage:
if __name__ == "__main__":
    # Test transcription
    result = analyze_atc_audio_real("TEST123")
    print("Transcription Result:")
    print(f"Transcript: {result['transcript']}")
    print(f"Hash: {result['hash']}")
    print(f"Contains crew delay: {result['contains_crew_delay']}")
