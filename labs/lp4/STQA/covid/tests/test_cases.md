# STQA Test Cases

These are executable test procedures, not pre-recorded claims. Set the **Actual result** and **Status** after running each case against your local setup. Database cases require the configured MySQL server and imported schema; browser feature cases additionally require PHP's built-in server.

| ID | Feature | Test scenario | Preconditions | Test input | Steps | Expected result | Actual result | Status |
|---|---|---|---|---|---|---|---|---|
| TC01 | Registration | Create valid account | MySQL ready; email unused | Name: Anita Sharma; valid email/phone/password | Submit registration form | Account saved; login success notice | Record on run | Not run |
| TC02 | Registration | Reject blank name | MySQL ready | Name blank; other fields valid | Submit registration | Required/name validation; no insert | Record on run | Not run |
| TC03 | Registration | Reject invalid name characters | MySQL ready | Name `User123` | Submit registration | Name error; no insert | Record on run | Not run |
| TC04 | Registration | Reject malformed email | MySQL ready | `student.example.com` | Submit registration | Email error; no insert | Record on run | Not run |
| TC05 | Registration | Reject invalid phone | MySQL ready | `1234567890` | Submit registration | Phone error; no insert | Record on run | Not run |
| TC06 | Registration | Reject weak password | MySQL ready | `weakpass` | Submit registration | Password-policy error; no insert | Record on run | Not run |
| TC07 | Registration | Reject mismatching confirmation | MySQL ready | Different password and confirmation | Submit registration | Mismatch error; no insert | Record on run | Not run |
| TC08 | Database | Reject duplicate email | A user with email exists | Same email again | Submit registration | Duplicate email message; one row only | Record on run | Not run |
| TC09 | Database | Verify password hashing | Successful registration | Any valid password | Inspect only the `password_hash` column in MySQL | Stored value is a hash and not plaintext | Record on run | Not run |
| TC10 | Login | Accept correct credentials | Registered account; MySQL ready | Correct email/password | Submit login form | Session established; community page opens | Record on run | Not run |
| TC11 | Login | Reject incorrect password | Registered account; MySQL ready | Correct email, wrong password | Submit login form | Generic credential error; no session | Record on run | Not run |
| TC12 | Login | Reject missing fields | PHP server available | Blank email/password | Submit login form | Validation message; no session | Record on run | Not run |
| TC13 | Logout | End authenticated session | Logged in | Click Log out | Visit comments page after redirect | Session cleared; comments requires login | Record on run | Not run |
| TC14 | Access control | Block anonymous comments page | Logged out | Open `/comments.php` | Observe redirect | Redirect to login with notice | Record on run | Not run |
| TC15 | Comments | Reject empty comment | Logged in; MySQL ready | Empty input | Submit comment | Validation error; no row inserted | Record on run | Not run |
| TC16 | Comments | Accept valid comment | Logged in; MySQL ready | `Helpful information.` | Submit and refresh | Comment stored with user ID and shown once | Record on run | Not run |
| TC17 | Comments | Boundary minimum length | Logged in; MySQL ready | One non-space character | Submit comment | Accepted and displayed | Record on run | Not run |
| TC18 | Comments | Boundary maximum length | Logged in; MySQL ready | Exactly 1000 characters | Submit comment | Accepted | Record on run | Not run |
| TC19 | Comments | Reject above maximum | Logged in; MySQL ready | 1001 characters (e.g. bypass browser limit) | Submit crafted request | Server rejects; no insert | Record on run | Not run |
| TC20 | Security | SQL injection resistance | MySQL ready | Email/comment containing SQL syntax | Submit through forms | Input is parameterized data; no query structure/data loss | Record on run | Not run |
| TC21 | Security | XSS output escaping | Logged in; MySQL ready | Comment `<script>alert(1)</script>` | Submit; view comment | Text is rendered as text, script does not execute | Record on run | Not run |
| TC22 | Validation | Regex suite | PHP CLI available | Predefined dataset | Run `php tests/regex_test.php` | Case-by-case output; nonzero exit only on failures | Record on run | Not run |
| TC23 | CSRF | Reject missing/invalid token | PHP server available | Submit form without valid token | Use browser tools/request interception | Request rejected with HTTP 405 on logout or a form-session error on other POSTs | Record on run | Not run |
| TC24 | Regression | Recheck information routes | PHP built-in server running | Home/About/Prevention | Open each navigation link | Pages render and navigation works | Record on run | Not run |

## Test technique notes

- **Functional testing:** confirms a feature behaves according to its requirements (for example registration persists a user).
- **Black-box testing:** provides inputs and checks observable outputs without relying on internal implementation details.
- **Positive and negative testing:** checks both accepted valid inputs and rejected invalid/unexpected inputs.
- **Equivalence partitioning:** groups inputs expected to behave alike, such as valid versus malformed email formats.
- **Boundary-value analysis:** focuses on edge values such as comment lengths 0, 1, 1000, and 1001.
- **Regression testing:** reruns relevant tests after changes to ensure existing behavior still works.
- **Verification versus validation:** verification asks whether implementation meets its specification; validation asks whether it meets user needs in its intended use.
