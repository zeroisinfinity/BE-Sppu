import io
import hashlib
from datetime import datetime

import matplotlib.pyplot as plt
import numpy as np
import soundfile as sf
import streamlit as st

st.set_page_config(page_title="Audio Forensics Tool", layout="wide")
st.title("Audio Forensics and Comparison Tool")
st.write("Upload a WAV file, inspect its properties, create a modified copy, and compare both files.")
st.info("Educational demonstration only. Differences do not by themselves prove malicious tampering.")


def hashes(data):
    return hashlib.md5(data).hexdigest(), hashlib.sha256(data).hexdigest()


def read_audio(data):
    audio, rate = sf.read(io.BytesIO(data), dtype="float32", always_2d=True)
    if audio.size == 0:
        raise ValueError("The audio file is empty.")
    return audio, rate


def wav_bytes(audio, rate):
    output = io.BytesIO()
    sf.write(output, audio, rate, format="WAV", subtype="PCM_16")
    return output.getvalue()


def waveform(audio, rate, title):
    mono = audio.mean(axis=1)
    step = max(1, len(mono) // 20000)
    times = np.arange(0, len(mono), step) / rate
    fig, ax = plt.subplots(figsize=(9, 2.4))
    ax.plot(times, mono[::step], linewidth=0.6)
    ax.set_title(title)
    ax.set_xlabel("Time (seconds)")
    ax.set_ylabel("Amplitude")
    ax.grid(True, alpha=0.3)
    st.pyplot(fig)
    plt.close(fig)


def details(label, data, audio, rate):
    md5, sha = hashes(data)
    duration = len(audio) / rate
    st.subheader(label)
    a, b, c = st.columns(3)
    a.metric("Duration", f"{duration:.2f} sec")
    b.metric("Sample rate", f"{rate} Hz")
    c.metric("Channels", str(audio.shape[1]))
    st.write(f"File size: {len(data):,} bytes")
    st.write(f"MD5: `{md5}`")
    st.write(f"SHA256: `{sha}`")
    return md5, sha, duration


uploaded = st.file_uploader("Upload original audio (WAV only)", type=["wav"])

if uploaded:
    original_bytes = uploaded.getvalue()
    try:
        original, rate = read_audio(original_bytes)
    except Exception as exc:
        st.error(f"Unable to read audio: {exc}")
        st.stop()

    st.audio(original_bytes, format="audio/wav")
    st.header("1. Original Audio Analysis")
    original_md5, original_sha, original_duration = details(
        "Original Audio Details", original_bytes, original, rate
    )
    waveform(original, rate, "Original Audio Waveform")

    st.header("2. Create a Modified Audio Sample")
    operation = st.selectbox(
        "Choose a demonstration modification",
        ["Reduce volume", "Trim beginning", "Add low-level noise"]
    )

    if operation == "Reduce volume":
        amount = st.slider("Volume multiplier", 0.10, 0.90, 0.50, 0.05)
        st.caption("0.50 means the audio amplitude is reduced to 50%.")
    elif operation == "Trim beginning":
        max_trim = max(0.1, min(5.0, original_duration / 2))
        amount = st.slider("Seconds to remove", 0.1, float(max_trim),
                           float(min(1.0, max_trim)), 0.1)
    else:
        amount = st.slider("Noise level", 0.001, 0.05, 0.01, 0.001)

    if st.button("Create Modified Audio"):
        changed = original.copy()
        if operation == "Reduce volume":
            changed *= amount
        elif operation == "Trim beginning":
            count = int(rate * amount)
            if count >= len(changed):
                st.error("Trim duration is too long.")
                st.stop()
            changed = changed[count:]
        else:
            rng = np.random.default_rng(42)
            changed += rng.normal(0, amount, changed.shape).astype(np.float32)

        changed = np.clip(changed, -1.0, 1.0)
        st.session_state["changed_bytes"] = wav_bytes(changed, rate)
        st.session_state["operation"] = operation

    changed_bytes = st.session_state.get("changed_bytes")

    if changed_bytes:
        changed, changed_rate = read_audio(changed_bytes)
        st.subheader("Modified Audio")
        st.audio(changed_bytes, format="audio/wav")
        st.download_button("Download Modified WAV", changed_bytes,
                           "modified_audio.wav", "audio/wav")

        st.header("3. Compare Original and Modified Audio")
        changed_md5, changed_sha, changed_duration = details(
            "Modified Audio Details", changed_bytes, changed, changed_rate
        )

        if original_sha == changed_sha:
            st.success("SHA256 hashes match: file bytes are identical.")
        else:
            st.warning("SHA256 hashes differ: file bytes are different.")

        common = min(len(original), len(changed))
        left = original[:common].astype(np.float64)
        right = changed[:common].astype(np.float64)
        mad = float(np.mean(np.abs(left - right)))
        rms = float(np.sqrt(np.mean((left - right) ** 2)))
        x, y = st.columns(2)
        x.metric("Mean absolute sample difference", f"{mad:.6f}")
        y.metric("RMS sample difference", f"{rms:.6f}")
        st.write(f"Common samples compared: {common:,}")
        st.write("Decoded samples identical: " +
                 ("Yes" if len(original) == len(changed) and
                  np.array_equal(original, changed) else "No"))

        p, q = st.columns(2)
        with p:
            waveform(original, rate, "Original Waveform")
        with q:
            waveform(changed, changed_rate, "Modified Waveform")

        report = f"""AUDIO FORENSICS ANALYSIS REPORT
Generated: {datetime.now().strftime('%Y-%m-%d %H:%M:%S')}

ORIGINAL AUDIO
File name: {uploaded.name}
File size: {len(original_bytes)} bytes
Duration: {original_duration:.4f} seconds
Sample rate: {rate} Hz
Channels: {original.shape[1]}
MD5: {original_md5}
SHA256: {original_sha}

MODIFIED AUDIO
Modification: {st.session_state.get('operation', 'Not specified')}
File size: {len(changed_bytes)} bytes
Duration: {changed_duration:.4f} seconds
Sample rate: {changed_rate} Hz
Channels: {changed.shape[1]}
MD5: {changed_md5}
SHA256: {changed_sha}

COMPARISON
File bytes identical: {original_sha == changed_sha}
Mean absolute sample difference: {mad:.8f}
RMS sample difference: {rms:.8f}

NOTE: Differences do not prove malicious tampering or identify who made a change.
"""
        st.download_button("Download Forensic Report", report,
                           "audio_forensic_report.txt", "text/plain")

else:
    st.info("Upload a WAV file to begin.")
