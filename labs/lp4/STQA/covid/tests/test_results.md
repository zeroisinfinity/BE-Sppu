# Test Results Record

No browser/database functional test is marked as passed by default. Record actual observations after execution. The standalone regex suite may be recorded separately from database-dependent testing.

## Execution environment

- Date/time:
- Windows version:
- PHP version (`php -v`):
- PHP extensions (`php -m`; confirm `PDO` and `pdo_mysql`):
- MySQL version/status:
- Database imported: Yes / No
- Browser:
- Project URL:

## Regex validation run

Run from the project root: `php tests/regex_test.php`

- Command exit code:
- Cases passed / total:
- Cases failed (IDs):
- Notes:

| Case ID | Expected | Actual | Status | Notes |
|---|---|---|---|---|
| Record any failing or unexpected case |  |  | Not run |  |

## Functional and database-dependent run

Database-backed registration, duplicate-email, login, logout, comments, database insertion, and SQL/XSS demonstration require MySQL to be running, `database/covidcare.sql` imported, credentials correct in `config/database.php`, and PHP's `pdo_mysql` extension enabled. Browser flows also require PHP's built-in server. Follow `test_cases.md`; copy its actual outcomes below and update status only after observing them.

| Test case IDs | Executed? | Result summary | Evidence/notes |
|---|---|---|---|
| TC01–TC24 | No | Not run | Fill in after local execution |

## Suggested evidence

Record the observed message, database row count, relevant screenshot, command output, or browser behavior. Never record a case as PASS solely because the feature is implemented.
