# CraveCircle – Customer Loyalty Rewards System

CraveCircle is a PHP/MySQL web application prototype for a packaged food and beverage factory. It allows customers to earn loyalty points by entering unique codes printed inside eligible product packs.

Customers can create an account, enter a product code, earn points, view their points history and request rewards. The factory owner can use the admin panel to manage products, generate product codes, manage rewards and monitor customer scan attempts.

> **Project Type:** Local educational prototype. This application does not sell or deliver physical products. Product purchases and packaging are handled through the factory's offline process.

## Technology Stack

- **Front end:** HTML5, CSS3 and Vanilla JavaScript
- **Back end:** PHP
- **Database:** MySQL / MariaDB
- **Database connection:** PDO
- **Local server:** XAMPP
- **Version control:** Git and GitHub

No PHP framework or external package manager is required.

## Project Setup – XAMPP

Follow these steps to run the project on your local computer.

### 1. Extract the Project

Extract the project folder into:

```text
C:\xampp\htdocs\CraveCircle
```

### 2. Start XAMPP

Open XAMPP Control Panel and start:

- Apache
- MySQL

### 3. Create the Database

1. Open phpMyAdmin:

   `http://localhost/phpmyadmin/`

2. Select the Import option.
3. Choose `database/schema.sql`.
4. Click Import or Go.

The SQL file is expected to create the `cravecircle_db` database and its required tables and sample data.

### 4. Configure the Database Connection

Open:

`config/db.php`

The local database configuration used in my project is:

```php
$host = "127.0.0.1";
$port = 3307;
$dbname = "cravecircle_db";
$username = "root";
$password = "";
```

Update these values according to your local MySQL configuration.

### 5. MySQL Port Configuration

My local XAMPP setup uses MySQL port **3307**.

Most XAMPP installations use the default MySQL port **3306**.

If your MySQL server uses port 3306 or another port, update the port value in your local `config/db.php` file.

For example, if your MySQL port is 3306:

```php
$host = "127.0.0.1";
$port = 3306;
$dbname = "cravecircle_db";
$username = "root";
$password = "";
```

**How to check your MySQL port:**

1. Open XAMPP Control Panel.
2. Find the MySQL row.
3. Click Config.
4. Open `my.ini`.
5. Find the `port` setting under the `[mysqld]` section.
6. Use the same port in `config/db.php`.

Always use the port on which your MySQL server is actually running.

### 6. Open the Application

Open the following URL in your browser:

`http://localhost/CraveCircle/`

Register a new customer account to start using the application.

## Admin Account Setup

There is no public admin registration. The first admin account must be created manually in the database.

For the local demonstration, use these credentials:

| Field | Value |
|---|---|
| Username | admin |
| Password | password |

First, generate a password hash using PHP:

```bash
php -r "echo password_hash('password', PASSWORD_DEFAULT), PHP_EOL;"
```

Copy the generated hash.

Open phpMyAdmin, select the `cravecircle_db` database, open the SQL tab and execute:

```sql
INSERT INTO admins (name, username, password_hash, status)
VALUES ('Factory Owner', 'admin', 'PASTE_GENERATED_HASH_HERE', 'active');
```

Replace `PASTE_GENERATED_HASH_HERE` with the generated password hash.

Now open the admin login page:

`http://localhost/CraveCircle/admin/login.php`

Enter the demo username and password.

**Note:** The demo credentials are for local educational use only. Change the password before any public deployment. If an admin account with the same username already exists, do not insert a duplicate; use the existing account or update its password hash.

## Implemented Features

### Customer Module

- Customer registration and login
- Password hashing for account security
- Customer dashboard
- Points balance
- Manual product code entry
- One-time product code verification
- Points awarded after successful code validation
- Points transaction history
- Rewards catalogue
- Reward redemption requests

### Factory Owner / Admin Module

- Separate admin login
- Admin dashboard
- Customer and product-related summary information
- Product creation and management
- Product code generation
- Unique product codes
- Reward creation and management
- Scan attempt monitoring

## How the System Works

1. The factory owner creates a product through the admin panel.
2. The admin generates unique product codes.
3. These codes are intended to be printed inside product packaging.
4. A customer purchases a product and finds the code inside the pack.
5. The customer registers or logs in to CraveCircle.
6. The customer manually enters the product code.
7. The system checks whether the code is valid and unused.
8. If the code is valid, loyalty points are added to the customer's account.
9. The customer can view their points and request available rewards.

## Important Assumptions and Limitations

- The project is designed for a food and beverage factory.
- Product codes are intended to be placed inside sealed or scratch-covered packaging.
- Customers manually enter product codes. QR camera scanning is not implemented.
- QR generation and printable code sheets are not implemented.
- A code proves possession of the code, but does not independently prove that a purchase occurred.
- A copied code claimed first may disadvantage the genuine customer.
- Sealed or scratch-covered packaging can reduce early code exposure but cannot completely prevent code sharing.
- There is no online shopping, payment, checkout or delivery integration.
- Reward redemption requests are recorded as pending and points are deducted. A complete admin approval, rejection and delivery workflow is not implemented.
- Product image upload, email verification, password reset and customer profile editing are not implemented.
- Product packaging and physical code printing are handled outside the application.

### Security Improvements for Future Development

Before using the application in a real business environment, the following improvements should be considered:

- CSRF protection
- Login rate limiting
- Stronger authorization checks
- HTTPS
- Secure session cookie settings
- Audit logging
- Security testing

This project is intended for local coursework demonstration and is not a production-ready application.

## Repository Documentation

The repository contains the following documentation files:

| File | Description |
|---|---|
| `README.md` | Project overview and setup instructions |
| `ASSUMPTIONS.md` | Assumptions made during development |
| `AI_LOG.md` | Important AI interactions, mistakes and corrections |
| `ARCHITECTURE.md` | Technology choices, data model and system flow |
| `TESTING.md` | Manual testing plan and test results |
| `.env.example` | Placeholder database configuration reference |

### Environment Configuration Note

The current PHP application reads database settings from `config/db.php`. It does not automatically load `.env` or `.env.example`.

The `.env.example` file is included only as a placeholder reference. Never add real passwords or database secrets to this file.

The actual `config/db.php` file is excluded from Git using `.gitignore`.

## Demo Flow

The following steps can be used to demonstrate the application:

1. Open the customer website.
2. Register and log in as a customer.
3. Open the admin login page in another browser or an incognito window.
4. Log in as the factory owner.
5. Add a product.
6. Generate a small batch of product codes.
7. Copy one generated unused code.
8. Enter that code in the customer account.
9. Check whether loyalty points are added.
10. Try entering the same code again and check whether the system rejects it.
11. Review the customer's points history.
12. Open the admin scan monitor and review the scan attempts.
13. Submit a reward redemption request if the customer has enough points.

## Testing

A manual testing plan is available in `TESTING.md`.

The test results should be updated after running the application and checking each feature.

## Deployment

No public deployment is currently available.

The project is designed to run locally using XAMPP. A deployed URL can be added here after the application has been hosted and tested.

## Author

Developed as a college assignment to understand PHP, MySQL, database management, customer loyalty systems and AI-assisted software development.
