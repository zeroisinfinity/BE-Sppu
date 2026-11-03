import os
import datetime
from selenium import webdriver
from selenium.webdriver.common.by import By

URL = "file://" + os.path.abspath(os.path.join(os.path.dirname(__file__), "app", "index.html"))
results = []

def make_driver():
    options = webdriver.ChromeOptions()
    options.add_argument("--headless=new")
    options.add_argument("--no-sandbox")
    options.add_argument("--disable-dev-shm-usage")
    options.add_argument("--window-size=1440,1000")
    return webdriver.Chrome(options=options)

def text(driver, element_id):
    return driver.find_element(By.ID, element_id).text

def fill(driver, name="", email="", age="", pwd=""):
    values = (("name", name), ("email", email), ("age", age), ("password", pwd))
    for field_id, value in values:
        element = driver.find_element(By.ID, field_id)
        element.clear()
        element.send_keys(value)
    driver.find_element(By.ID, "submitBtn").click()

def record(tc_id, title, expected, passed, actual):
    results.append((tc_id, title, expected, "PASS" if passed else "FAIL", str(actual)))

def fresh(driver):
    driver.get(URL)

def run():
    driver = make_driver()
    try:
        # TC01 VALID REGISTRATION
        fresh(driver)
        fill(driver, "Rahul Patil", "rahul@gmail.com", "21", "Secret123!")
        msg = text(driver, "successMsg")
        record("TC01", "Valid registration", "Success message shown", "Registration successful" in msg, msg)

        # TC02 EMPTY NAME
        fresh(driver)
        fill(driver, "", "rahul@gmail.com", "21", "Secret123!")
        error = text(driver, "nameError")
        record("TC02", "Empty name rejected", "Name error shown", bool(error), error or "No error")

        # TC03 EMAIL WITHOUT @
        fresh(driver)
        fill(driver, "Rahul Patil", "rahulgmail.com", "21", "Secret123!")
        error = text(driver, "emailError")
        record("TC03", "Email without @ rejected", "Email error shown", bool(error), error or "Accepted")

        # TC04 INCOMPLETE EMAIL
        fresh(driver)
        fill(driver, "Rahul Patil", "abc@", "21", "Secret123!")
        error = text(driver, "emailError")
        record("TC04", "Incomplete email rejected", "Email error shown", bool(error), error or "Accepted")

        # TC05 NEGATIVE AGE
        fresh(driver)
        fill(driver, "Rahul Patil", "rahul@gmail.com", "-5", "Secret123!")
        error = text(driver, "ageError")
        record("TC05", "Negative age rejected", "Age error shown", bool(error), error or "Accepted")

        # TC06 ZERO AGE
        fresh(driver)
        fill(driver, "Rahul Patil", "rahul@gmail.com", "0", "Secret123!")
        error = text(driver, "ageError")
        record("TC06", "Zero age rejected", "Age error shown", bool(error), error or "Accepted")

        # TC07 AGE ABOVE 100
        fresh(driver)
        fill(driver, "Rahul Patil", "rahul@gmail.com", "150", "Secret123!")
        error = text(driver, "ageError")
        record("TC07", "Age above 100 rejected", "Age error shown", bool(error), error or "Accepted")

        # TC08 DECIMAL AGE
        fresh(driver)
        fill(driver, "Rahul Patil", "rahul@gmail.com", "21.5", "Secret123!")
        error = text(driver, "ageError")
        record("TC08", "Decimal age rejected", "Age error shown", bool(error), error or "Accepted")

        # TC09 SHORT PASSWORD
        fresh(driver)
        fill(driver, "Rahul Patil", "rahul@gmail.com", "21", "abc1234")
        error = text(driver, "passwordError")
        record("TC09", "7-character password rejected", "Password error shown", bool(error), error or "Accepted")

        # TC10 PASSWORD SHOW/HIDE
        fresh(driver)
        password = driver.find_element(By.ID, "password")
        driver.find_element(By.ID, "togglePassword").click()
        shown = password.get_attribute("type") == "text"
        driver.find_element(By.ID, "togglePassword").click()
        hidden = password.get_attribute("type") == "password"
        record("TC10", "Password visibility toggle", "Show and hide work", shown and hidden, f"shown={shown}, hidden={hidden}")

        # TC11 RESET FUNCTIONALITY
        fresh(driver)
        fill(driver, "Rahul Patil", "rahul@gmail.com", "21", "Secret123!")
        driver.find_element(By.ID, "resetBtn").click()
        cleared = (driver.find_element(By.ID, "name").get_attribute("value") == "")
        msg = text(driver, "successMsg")
        record("TC11", "Reset clears form and message", "Fields empty and message cleared", cleared and msg == "", f"fields_cleared={cleared}, message='{msg}'")

        # TC12 LIVE EMAIL VALIDATION
        fresh(driver)
        email = driver.find_element(By.ID, "email")
        email.send_keys("wrong-email")
        driver.find_element(By.ID, "submitBtn").click()
        first_error = bool(text(driver, "emailError"))
        email.clear()
        email.send_keys("valid@example.com")
        email.send_keys("\t")
        corrected = (text(driver, "emailError") == "")
        record("TC12", "Email error clears after correction", "Error removed after valid email", first_error and corrected, f"initial_error={first_error}, corrected={corrected}")
    finally:
        driver.quit()

def report():
    passed = sum(1 for result in results if result[3] == "PASS")
    failed = len(results) - passed
    lines = [
        "SELENIUM TEST REPORT - CampusFlow",
        f"Executed on: {datetime.datetime.now():%Y-%m-%d %H:%M:%S}",
        f"Total: {len(results)}  Passed: {passed}  Failed: {failed}",
        "",
        f"{'ID':5} {'Result':6} {'Test Case':42} Actual"
    ]
    for tc, title, expected, result, actual in results:
        lines.append(f"{tc:5} {result:6} {title:42} {actual}")
    output = "\n".join(lines)
    print(output)
    with open("test_report.txt", "w", encoding="utf-8") as file:
        file.write(output)

if __name__ == "__main__":
    run()
    report()