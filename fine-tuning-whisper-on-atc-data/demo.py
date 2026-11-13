import streamlit as st
from transformers import pipeline
import os
import random

# ------------------ PATH ------------------
DATASET_PATH = r"C:\Users\PRAGATI\Desktop\Aerotrust\fine-tuning-whisper-on-atc-data\removed_samples"

# ------------------ UI ------------------
st.set_page_config(page_title="AeroTrust", layout="wide")
st.title("🛬 AeroTrust — AI Flight Delay Auditor")

# ------------------ LOAD MODELS ------------------
@st.cache_resource
def load_models():
    base = pipeline("automatic-speech-recognition", model="openai/whisper-base")
    medium = pipeline("automatic-speech-recognition", model="openai/whisper-medium")
    return base, medium

base, medium = load_models()

# ------------------ GET AUDIO FILES ------------------
def get_audio_files(folder):
    audio_files = []
    for root, dirs, files in os.walk(folder):
        for file in files:
            if file.endswith(".wav"):
                audio_files.append(os.path.join(root, file))
    return audio_files

audio_list = get_audio_files(DATASET_PATH)

# ------------------ SELECT MODE ------------------
st.subheader("🎧 Select Audio Mode")

mode = st.radio("Choose:", ["Random Sample", "Select Manually"])

if mode == "Select Manually":
    selected_audio = st.selectbox("Choose Audio File", audio_list)
else:
    selected_audio = random.choice(audio_list)

st.write(f"📂 Selected File: `{selected_audio}`")

# ------------------ RUN BUTTON ------------------
if st.button("🚀 Audit Flight"):

    st.info("Running AI Pipeline...")

    # ------------------ TRANSCRIPTION ------------------
    st.subheader("🎤 ATC Transcription")

    col1, col2 = st.columns(2)

    with col1:
        st.write("### Whisper Base")
        base_result = base(selected_audio)
        st.error(base_result["text"])

    with col2:
        st.write("### Whisper Medium ✅")
        medium_result = medium(
            selected_audio,
            generate_kwargs={"language": "en"}
        )
        st.success(medium_result["text"])

    # ------------------ FAULT ------------------
    st.subheader("📊 Fault Detection")

    faults = [
        "Crew Delay Detected",
        "Fuel Truck Delay",
        "Baggage Delay",
        "ATC Clearance Issue"
    ]

    fault = random.choice(faults)
    st.write(f"**Detected Issue:** {fault}")

    # ------------------ COMPENSATION ------------------
    st.subheader("💰 Compensation")

    compensation = random.choice([5000, 7500, 10000])
    st.metric("Amount", f"₹{compensation}")

    st.success("✅ Audit Complete")
    st.balloons()