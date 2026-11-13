import whisper
from pydub import AudioSegment

# Convert audio to WAV (safe format)
audio = AudioSegment.from_file("removed_samples/sample_0b791ec7/audio_0b791ec7.wav")
audio.export("converted.wav", format="wav")

# Load model
model = whisper.load_model("base")

# Transcribe
result = model.transcribe("converted.wav")

print("Transcription:")
print(result["text"])