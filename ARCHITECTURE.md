# ARCHITECTURE.md – CraveCircle

## 1. Application overview

CraveCircle is a server-rendered PHP application. The browser displays customer and admin pages. PHP validates sessions and form submissions, applies business rules and reads/writes data through PDO. MySQL stores accounts, products, codes, point transactions, rewards and redemption requests.

## 2. Technology choices

| Technology | Use | Reason for this coursework prototype |
|---|---|---|
| HTML5 | Page structure and forms | Directly supports accessible forms and tables |
| CSS3 | Layout, responsive styling and visual effects | No framework dependency; easy to inspect and explain |
| Vanilla JavaScript | Small client-side interactions | Keeps browser behaviour lightweight |
| PHP | Server-side routes, sessions and business logic | Works directly with the chosen XAMPP environment |
| MySQL / MariaDB | Persistent relational storage | Supports unique constraints, foreign keys and transactions |
| PDO | Database access | Prepared statements and exception-based error handling |
| XAMPP | Local Apache/PHP/MySQL environment | Simple local setup for development and demonstration |

## 3. Main data model

- `users`: customer profile, unique email, password hash and account status.
- `admins`: factory-owner/admin profile, unique username, password hash and status.
- `categories`: product categories.
- `products`: product name, category, points per pack and status.
- `product_codes`: unique generated code linked to a product; tracks unused/redeemed/inactive state, redeemer and redemption time.
- `points_transactions`: append-style record of points earned, spent or adjusted. Customer balance is the sum of `points_change` for that user.
- `rewards`: reward catalogue and required points.
- `redemptions`: customer reward requests, points spent and redemption status. Currently, redemption requests are recorded as pending.
- `scan_attempts`: valid, invalid, used or inactive code attempts for monitoring.

```mermaid
erDiagram
    USERS ||--o{ POINTS_TRANSACTIONS : has
    USERS ||--o{ PRODUCT_CODES : redeems
    USERS ||--o{ REDEMPTIONS : requests
    CATEGORIES ||--o{ PRODUCTS : groups
    PRODUCTS ||--o{ PRODUCT_CODES : has
    PRODUCT_CODES ||--o{ POINTS_TRANSACTIONS : earns
    REWARDS ||--o{ REDEMPTIONS : requested_as
    USERS ||--o{ SCAN_ATTEMPTS : makes
```

## 4. Main workflows

```mermaid
flowchart TD
    C[Customer registers / logs in] --> P[Customer dashboard]
    P --> E[Enter code from purchased pack]
    E --> Q{Code exists and is unused?}
    Q -->|Yes| U[Mark code redeemed]
    U --> L[Write points transaction]
    L --> B[Updated points balance]
    Q -->|No| F[Reject code and record scan attempt]
    A[Factory owner logs in] --> M[Manage products and points]
    M --> G[Generate random unique codes]
    G --> PK[Place concealed code inside physical pack]
    A --> R[Manage rewards]
    A --> S[Review scan attempts and dashboard totals]
    B --> RR[Customer requests reward]
    RR --> RD[Create pending redemption and deduct points]
```

## 5. Fraud and code-reuse controls currently implemented

- Product codes are generated using PHP's cryptographically secure `random_bytes()` function.
- `product_codes.unique_code` has a database `UNIQUE` constraint.
- Code validation selects the code row inside a database transaction using `FOR UPDATE`.
- The update changes status only when it is still `unused`; points are added only if exactly one row was updated.
- The same transaction records a scan attempt and commits the code state and points ledger together.
- Customer and admin passwords are stored using PHP `password_hash()` and checked with `password_verify()`.
- Database queries use PDO prepared statements for user-supplied values.
- Database transactions and row locking help prevent two simultaneous requests from successfully redeeming the same code.

These controls help prevent accidental/double redemption. They do not independently prove a retail purchase and do not prevent sharing an unused code before it is claimed.

## 6. Current architecture boundaries / future work

The current app has no external retailer/POS integration, payment processing, email service, QR scanning, image upload workflow or completed admin redemption-fulfilment workflow. CSRF protection, rate limiting, stronger authorization/session hardening and production deployment controls should be added before public use.
