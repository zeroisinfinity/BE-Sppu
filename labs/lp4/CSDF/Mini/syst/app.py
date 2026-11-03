import hashlib
from io import BytesIO

import streamlit as st
from PIL import Image, ExifTags

st.set_page_config(
    page_title="DIGITAL IMAGE FORENSICS AND METADATA ANALYZER",
    layout="centered"
)

st.title("DIGITAL IMAGE FORENSICS AND METADATA ANALYZER")

st.write("Upload an image for forensic analysis:")
uploaded_file = st.file_uploader(
    "Choose an image",
    type=["png", "jpg", "jpeg", "tif", "tiff", "bmp", "webp", "gif"]
)

if uploaded_file is not None:
    filename = uploaded_file.name
    image_data = uploaded_file.getvalue()

    # 2. Calculate file properties
    file_size = len(image_data)
    md5_hash = hashlib.md5(image_data).hexdigest()
    sha256_hash = hashlib.sha256(image_data).hexdigest()

    # 3. Open and analyze image
    try:
        img = Image.open(BytesIO(image_data))

        st.subheader("========== IMAGE ANALYSIS ==========")

        st.write("File Name:", filename)
        st.write("File Size:", file_size, "bytes")
        st.write("Image Format:", img.format)
        st.write("Dimensions:", img.width, "x", img.height)
        st.write("Color Mode:", img.mode)

        # Display image
        st.write("Image Preview:")
        st.image(img.copy(), use_container_width=True)

        # 4. Extract EXIF metadata
        st.subheader("========== EXIF METADATA ==========")

        exif_data = img.getexif()
        metadata = []

        if exif_data:
            for tag_id, value in exif_data.items():
                tag = ExifTags.TAGS.get(tag_id, tag_id)
                metadata.append(f"{tag}: {value}")
                st.write(f"{tag}: {value}")
        else:
            metadata.append("No EXIF metadata found")
            st.write("No EXIF metadata found.")

        # 5. Display file hashes
        st.subheader("========== FILE INTEGRITY HASHES ==========")
        st.write("MD5:", md5_hash)
        st.write("SHA-256:", sha256_hash)

        # 6. Generate forensic report
        report = f"""
DIGITAL IMAGE FORENSICS REPORT
================================

File Name: {filename}
File Size: {file_size} bytes
Image Format: {img.format}
Dimensions: {img.width} x {img.height}
Color Mode: {img.mode}

MD5 HASH:
{md5_hash}

SHA-256 HASH:
{sha256_hash}

EXIF METADATA:
{chr(10).join(metadata)}

================================
Analysis Completed Successfully.
"""

        # 7. Save report
        report_name = "forensic_analysis_report.txt"

        st.success("Report generated successfully!")
        st.subheader("DIGITAL IMAGE FORENSICS REPORT")
        st.code(report, language=None)

        # 8. Download report
        st.download_button(
            label="Download forensic_analysis_report.txt",
            data=report.encode("utf-8"),
            file_name=report_name,
            mime="text/plain"
        )

    except Exception as e:
        st.write("Error: Unable to analyze this image.")
        st.write("Details:", e)

else:
    st.write("No image selected.")

