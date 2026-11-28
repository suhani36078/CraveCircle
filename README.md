# CraveCircle – Customer Loyalty Rewards System

CraveCircle is a PHP/MySQL web application prototype for a packaged food and beverage factory. Customers create an account, enter a one-time code printed inside an eligible product pack, earn points, view their points history and request rewards. The factory owner uses the admin area to manage products, generate codes and rewards, and review scan attempts.

> **Project type:** local educational prototype. It does not sell or deliver physical products. Product purchase and packaging are represented by the factory's offline process; the customer manually enters the code found inside a purchased pack.

## Technology stack

- Front end: HTML5, CSS3 and vanilla JavaScript
- Back end: PHP (PDO)
- Database: MySQL / MariaDB
- Local environment: XAMPP
- No framework or external package manager is required.

## Local setup (XAMPP – this project is configured for port 3307)

1. Extract the project folder into `C:\xampp\htdocs\CraveCircle`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin/`.
4. Import `database/schema.sql`. It creates `cravecircle_db`, the tables, sample categories and sample rewards.
5. Check `config/db.php`. The current local settings are:
   - Host: `localhost`
   - Port: `3307`
   - Database: `cravecircle_db`
   - Username: `root`
   - Password: blank (typical local XAMPP setup; change if your MySQL account has a password)
6. Open `http://localhost/CraveCircle/` and register a customer account.
7. Create the first admin account. Generate a password hash using PHP from a terminal where PHP is available:

   ```bash
   php -r "echo password_hash('ChooseYourAdminPassword', PASSWORD_DEFAULT), PHP_EOL;"
   ```

   Copy the resulting hash and run this query in phpMyAdmin → `cravecircle_db` → SQL (replace the hash):

   ```sql
   INSERT INTO admins (name, username, password_hash, status)
   VALUES ('Factory Owner', 'admin', 'PASTE_GENERATED_HASH_HERE', 'active');
   ```

   Then sign in at `http://localhost/CraveCircle/admin/login.php` with username `admin` and the password you chose.
8. In Admin → Products, add at least one active product. Then open Generate Codes, select the product and generate codes.
9. For customer testing, use one of the generated unused codes at Customer → Scan. In a real factory process, the code would be printed inside a sealed or scratch-covered area of the purchased pack.

### Database configuration

`config/db.php` contains local credentials and is excluded from Git. `config/db.example.php` is a safe template. If your MySQL port or credentials differ, update your local `config/db.php`. `.env.example` is supplied as a placeholder reference only; the current PHP application reads `config/db.php`, not `.env`.

## Implemented features

### Customer
- Customer registration and login with password hashing
- Customer dashboard and points balance calculated from the points transaction ledger
- Manual one-time product code entry
- Points awarded after successful validation of an unused code
- Rewards catalogue and reward redemption request
- Points transaction history

### Factory owner / Admin
- Admin login (admin account is created manually; there is no public admin registration)
- Admin dashboard summary: customer count, generated code count, redemption count and failed/used scan count
- Product creation with category and points value
- Unique product-code generation (up to 500 codes per request)
- Reward creation
- Scan-attempt monitoring

## Important business and security limitations

- There is no online shop, checkout, payment, delivery or order integration. The factory sells physical packs through its normal channels. The product code is placed inside the pack; the customer enters it on CraveCircle.
- Code entry is manual. QR camera scanning, QR generation and printable code sheets are not implemented.
- A code proves possession of the code, not independently that a purchase occurred. A copied code claimed first may disadvantage the genuine buyer. Sealed/scratch-covered packaging reduces early exposure but does not eliminate code sharing or first-claim risk.
- Reward redemption is recorded as `pending` and points are deducted; a complete admin approval, rejection, fulfilment and delivery workflow is not implemented yet.
- Product/reward image upload, email verification, password reset and customer profile editing are not implemented.
- Before any public deployment, add CSRF protection, rate limiting, stronger authorization checks, HTTPS, secure session cookie settings, audit logging and security testing. This prototype is intended for local coursework demonstration, not production use.

## Repository documents

- `ASSUMPTIONS.md` – requirements gaps and selected assumptions
- `ARCHITECTURE.md` – technology choices, data model and system flow
- `AI_LOG.md` – actual AI interactions, observed mistakes and corrections; review and personalize before submission
- `TESTING.md` – manual test plan and evidence/status tracker

## Demo flow

1. Register and log in as a customer.
2. Log in as the factory owner in another browser/incognito session.
3. Add a product and generate a small batch of codes.
4. Copy one generated code for the demonstration (in a real pack it would be concealed inside the package).
5. Enter that code as the customer and verify that points are awarded.
6. Try the same code again and confirm that it is rejected.
7. Review customer history and the admin scan monitor.
8. If the customer has enough points, submit a reward redemption request.

## Deployment

No public deployment is currently configured. Add a deployed URL here only after deploying and testing the application.
