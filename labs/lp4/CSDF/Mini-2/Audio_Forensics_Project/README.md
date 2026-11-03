# Audio Forensics and Comparison Tool

A simple college mini project using Python and Streamlit.

## Features
- Upload a WAV audio file
- Display duration, sample rate and number of channels
- Calculate MD5 and SHA256 hashes
- Display audio waveform
- Create a modified copy by reducing volume, trimming the beginning, or adding low-level noise
- Compare original and modified audio
- Download modified audio and a text forensic report

## Structure
Audio_Forensics_Project/
- app.py
- requirements.txt
- README.md

## Setup and execution

Python 3.9 or later is recommended.

### Windows
```bash
py -m venv venv
venv\\Scripts\\activate
pip install -r requirements.txt
streamlit run app.py
```

### macOS / Linux
```bash
python3 -m venv venv
source venv/bin/activate
pip install -r requirements.txt
streamlit run app.py
```

Open the local URL shown in the terminal, usually http://localhost:8501.

## Demo
1. Upload a WAV file.
2. Inspect its properties, hashes and waveform.
3. Choose a modification and click Create Modified Audio.
4. Listen to and download the modified file.
5. Compare hashes, sample differences and waveforms.
6. Download the forensic report.

## Limitation
This project accepts WAV files to keep installation simple. Different hashes show that file bytes differ. They do not prove malicious tampering, identify who changed the file, or establish when it was changed.
