import soundfile as sf
from transformers import pipeline

audio_path = "removed_samples/sample_0b791ec7/audio_0b791ec7.wav"

audio, rate = sf.read(audio_path)

pipe = pipeline("automatic-speech-recognition", model="openai/whisper-medium")

result = pipe({"array": audio, "sampling_rate": rate})

print("Transcription:")
print(result["text"])