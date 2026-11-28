# TESTING.md – Manual Test Plan and Results

Run the tests in the local XAMPP environment and replace `Not run` with the actual result and evidence (for example, screenshot filename or a short note). Do not mark a test as passed unless it was performed on the current project version.

## Environment record

| Item | Value |
|---|---|
| OS | Windows (version to confirm) |
| Local server | XAMPP (version to record) |
| PHP version | Record from `phpinfo()` or XAMPP |
| MySQL/MariaDB version | Record from phpMyAdmin server information |
| MySQL port | 3307 |
| Database | `cravecircle_db` |
| Browser | Chrome (version to record) |
| Local URL | `http://localhost/CraveCircle/` |

## Functional test cases

| ID | Test | Expected result | Evidence/status |
|---|---|---|---|
| T01 | Register with valid name, email and password of at least 8 characters | Customer account is created and dashboard opens | Not run in this test log |
| T02 | Register again with the same email | Duplicate email is rejected | Not run |
| T03 | Log in with correct customer credentials | Customer dashboard opens | Observed in user-provided screenshot; retest on final ZIP |
| T04 | Log in with incorrect customer password | Login is rejected with a safe message | Not run |
| T05 | Open customer dashboard without login | Redirects to customer login | Not run |
| T06 | Log in to admin using a created admin account | Admin dashboard opens | Admin area was reached in user-provided screenshots; retest on final ZIP |
| T07 | Open admin page without admin login | Redirects to admin login | Not run |
| T08 | Add a product with an active category and points value | Product is saved and appears in product list | Not run; earlier screenshot showed the code generator's product list empty before products were added |
| T09 | Generate a batch of codes for an active product | Requested number of unique codes is created | Not run on final ZIP |
| T10 | Enter a valid unused product code as a customer | Code is marked redeemed and configured points are added once | Not run on final ZIP |
| T11 | Enter the same code again | Reuse is rejected; no extra points are added | Not run |
| T12 | Enter a random/non-existent code | “Code not found” message; invalid attempt is logged | Invalid-code message observed in user-provided screenshot; verify scan-monitor entry |
| T13 | Try to redeem a reward with insufficient points | Request is rejected and no points are deducted | “Not enough points” message observed in user-provided screenshot |
| T14 | Redeem a reward with sufficient points | Redemption row is created as pending and points are deducted | Dashboard history showed a Beverage Combo redemption of -800 points; retest on final ZIP |
| T15 | Review admin scan monitor | Recent valid/invalid/used attempts are listed | Not run |
| T16 | Check database connection | App connects to `localhost:3307` and `cravecircle_db` | User's phpMyAdmin screenshot showed server `127.0.0.1:3307`; retest with final config |

## Security / edge-case tests still required

- Try a malformed or very long code input.
- Try multiple rapid submissions of the same code from separate sessions.
- Verify inactive products/codes cannot award points.
- Verify inactive customer/admin accounts cannot log in.
- Verify a customer cannot access admin pages and an admin cannot access customer-only pages without the correct session.
- Review session handling, CSRF protection and rate limiting; these protections are not fully implemented in the current prototype.

## Test evidence to capture before submission

1. Customer registration and login.
2. Admin product creation.
3. Generated codes list.
4. Successful code redemption and updated points balance.
5. Reuse attempt rejected.
6. Admin scan monitor showing attempts.
7. Reward request and customer history.

## Overall Testing Status

Testing is being performed manually using the local XAMPP environment.
The test cases marked as "Not run" are still pending and should be completed before final submission.
Screenshots and test observations will be added as evidence after testing the final version of the application.
No test is marked as passed unless it has been performed and verified.

**Important:** Screenshots shared during development are useful progress evidence, but run the complete test set again after the final code and CSS updates. Update the table to match what actually happens.
