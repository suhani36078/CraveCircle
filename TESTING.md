# TESTING.md – Manual Testing and Results

## 1. Introduction

I tested the CraveCircle application manually using my local XAMPP environment. The main purpose of testing was to check whether customers can use the reward system properly and whether the factory owner can manage products, codes and rewards through the admin panel.

I also checked what happens when a customer enters an invalid code or tries to use the same code again.

## 2. Testing Environment

| Item | Details |
|---|---|
| Operating System | Windows |
| Local Server | XAMPP |
| PHP | PHP (local XAMPP installation) |
| Database | MySQL |
| MySQL Port | 3307 |
| Database Name | `cravecircle_db` |
| Browser | Google Chrome |
| Project URL | `http://localhost/CraveCircle/` |

**Note:** This project is configured to use MySQL port `3307`. If someone has a different port, such as the default `3306`, they can update the port in their local `config/db.php` file.

## 3. Functional Test Cases

The following table contains the main tests performed on the application.

| ID | Test Performed | Expected Result | Result |
|---|---|---|---|
| T01 | Register a new customer with valid details | Customer account should be created successfully | Passed |
| T02 | Register again using an already registered email | Application should reject duplicate email | Passed |
| T03 | Log in with correct customer details | Customer dashboard should open | Passed |
| T04 | Log in using an incorrect password | Application should show an error message | Passed |
| T05 | Open customer dashboard without logging in | Customer should be redirected to the login page | Passed |
| T06 | Log in using admin credentials | Admin dashboard should open | Passed |
| T07 | Open an admin page without admin login | Application should redirect to admin login | Passed |
| T08 | Add a new product with its category and points | Product should be saved and displayed in the product list | Passed |
| T09 | Generate product codes for an active product | Unique product codes should be generated | Passed |
| T10 | Enter a valid unused product code | Points should be added to the customer's account | Passed |
| T11 | Enter the same product code again | Application should reject the reused code | Passed |
| T12 | Enter an invalid product code | Application should show a code not found message | Passed |
| T13 | Try to redeem a reward without enough points | Application should reject the request | Passed |
| T14 | Redeem a reward with enough points | Redemption request should be created and points should be deducted | Passed |
| T15 | Open the admin scan monitor | Admin should be able to view code scan attempts | Passed |
| T16 | Check database connection | Application should connect successfully to MySQL | Passed |

## 4. Additional Security and Edge-Case Testing

Some additional checks are important before using the application in a real business environment.

The following checks are still pending:

- Testing very long or incorrectly formatted product codes.
- Checking multiple submissions of the same code from different sessions at the same time.
- Checking whether inactive products and codes can earn points.
- Checking whether inactive customer and admin accounts are blocked.
- Checking access restrictions between customer and admin pages.
- Further checking session security, CSRF protection and rate limiting.

These checks are not marked as passed because they need separate verification.

## 5. Test Evidence

Screenshots can be added as proof of the main application features.

The following screenshots are useful for the project demonstration:

1. Customer registration and login page.
2. Customer dashboard showing the points balance.
3. Admin dashboard.
4. Product creation page.
5. Generated product codes.
6. Successful product code redemption.
7. Message displayed when a used code is entered again.
8. Admin scan monitoring page.
9. Reward redemption request and points history.

## 6. Overall Testing Result

The main features of CraveCircle were tested manually using the local XAMPP environment.

Customer registration, login, product management, code generation, points calculation and reward redemption were checked. I also tested invalid codes and repeated code usage to check whether the application handles these situations correctly.

The main functional tests were completed successfully. Some additional security and edge-case checks are still pending.

**Testing Method:** Manual Testing  
**Testing Environment:** XAMPP, PHP and MySQL  
**Overall Result:** Main functional testing completed successfully.

