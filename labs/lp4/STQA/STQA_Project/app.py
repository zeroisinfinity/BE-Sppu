
import streamlit as st
import pandas as pd
from logic import calculate_results, validate_roll_number

st.set_page_config(
    page_title="Student Result Management System",
    layout="wide"
)

# Initialize student records
if "students" not in st.session_state:
    st.session_state.students = []

st.title("Student Result Management System")
st.subheader("Enter Student Details")

with st.form("student_entry_form", clear_on_submit=False):

    student_name = st.text_input("Student Name")
    roll_number = st.text_input("Roll Number")

    st.markdown("**Enter marks for each subject (0 to 100):**")

    col1, col2, col3 = st.columns(3)

    with col1:
        python_marks = st.text_input("Python Marks", value="0")

    with col2:
        dbms_marks = st.text_input("DBMS Marks", value="0")

    with col3:
        st_marks = st.text_input("Software Testing Marks", value="0")

    submitted = st.form_submit_button("Calculate and Save Result")

if submitted:

    # Validate student details
    if not student_name.strip():
        st.error("Student name is required.")

    elif not roll_number.strip():
        st.error("Roll number is required.")

    elif not validate_roll_number(roll_number):
        st.error("Enter a valid positive whole roll number.")

    else:
        normalized_roll = str(int(roll_number.strip()))

        # Validate marks
        try:
            m1 = float(python_marks)
            m2 = float(dbms_marks)
            m3 = float(st_marks)

            if not all(0 <= mark <= 100 for mark in [m1, m2, m3]):
                st.error("Marks must be between 0 and 100.")

            elif any(
                s["Roll Number"] == normalized_roll
                for s in st.session_state.students
            ):
                st.error("This roll number already exists.")

            else:
                total, percentage, grade = calculate_results(m1, m2, m3)

                st.session_state.students.append({
                    "Student Name": student_name.strip(),
                    "Roll Number": normalized_roll,
                    "Python": m1,
                    "DBMS": m2,
                    "Software Testing": m3,
                    "Total": total,
                    "Percentage": f"{percentage:.2f}%",
                    "_pct_num": percentage,
                    "Grade": grade
                })

                st.success("Student result saved successfully!")

        except ValueError:
            st.error("Marks must contain valid numbers only.")

# Display student results
st.markdown("---")
st.subheader("Student Results")

if st.session_state.students:

    display_df = pd.DataFrame(
        st.session_state.students
    ).drop(columns=["_pct_num"])

    st.dataframe(display_df, use_container_width=True)

    total_count = len(st.session_state.students)

    avg_percentage = sum(
        student["_pct_num"]
        for student in st.session_state.students
    ) / total_count

    col1, col2 = st.columns(2)

    with col1:
        st.metric("Total Students", total_count)

    with col2:
        st.metric(
            "Average Percentage",
            f"{avg_percentage:.2f}%"
        )

    if st.button("Clear All Results"):
        st.session_state.students = []
        st.rerun()

else:
    st.info("No student records available yet. Enter details above to populate results.")
