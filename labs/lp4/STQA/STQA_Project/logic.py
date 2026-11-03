def calculate_grade(percentage: float) -> str:
    """Calculates grade based on percentage boundaries."""
    if percentage >= 90:
        return "A+"
    elif percentage >= 80:
        return "A"
    elif percentage >= 70:
        return "B"
    elif percentage >= 60:
        return "C"
    elif percentage >= 40:
        return "D"
    else:
        return "Fail"


def calculate_results(m1: float, m2: float, m3: float):
    """Calculates total marks, average percentage, and final grade."""
    total = m1 + m2 + m3
    percentage = round(total / 3.0, 2)
    grade = calculate_grade(percentage)
    return total, percentage, grade

def validate_roll_number(roll):
    if roll is None:
        return False

    value = str(roll).strip()
    return value.isdigit() and int(value) >= 1