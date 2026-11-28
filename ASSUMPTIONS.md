# ASSUMPTIONS.md – CraveCircle

The assignment describes a factory that makes physical products sold in boxes, but it does not specify the product range, point rules, customer identity process, code format, redemption logistics or reporting detail. The following assumptions were selected to make a small demonstrable prototype.

1. **Product category:** The factory sells packaged food and beverage products. This gives the prototype a focused sample catalogue; the database can hold other product categories too.
2. **Eligible pack:** Each eligible physical pack contains one unique code. The code is printed on an insert or under a sealed/scratch-covered area so it is not immediately visible before purchase.
3. **Purchase proof:** The customer proves possession of a pack-specific code by entering it after purchase. The application does not integrate with a retailer's point-of-sale system or payment gateway. This is a practical low-cost assumption, but it is weaker than independently verifying a receipt or transaction.
4. **Code uniqueness:** Codes are generated randomly by the admin and stored with a database unique constraint. Each code can be redeemed only once.
5. **Points:** Each product has a points value configured by the admin. One successful code redemption awards that product's configured points.
6. **Customer account:** A customer registers with a name, email address and password. Email verification and password reset are outside the current prototype.
7. **Admin account:** Only the factory owner/admin can access management pages. There is no public admin registration; the first admin is inserted manually with a PHP password hash.
8. **Rewards:** The factory defines rewards and their fixed points cost. Customers can submit a redemption request if their ledger balance is sufficient.
9. **Fulfilment:** A redemption is initially recorded as `pending`. Physical delivery/collection is handled outside the current application because fulfilment addresses, delivery partners and approval rules were not specified. The admin workflow to approve/reject/mark delivered remains future work.
10. **Customer interface:** Customers manually enter codes. QR camera scanning, QR image generation and printable code sheets are not included in this version.
11. **Fraud limitation:** One-time use, random codes, a unique database constraint, a conditional status update and a transaction reduce code reuse. They cannot stop a person sharing an unused code or guarantee that the person entering it is the original purchaser. A stronger production design would combine concealed codes with rate limits, anomaly detection and optional receipt/POS validation.
12. **Points ledger:** The balance is calculated from `points_transactions` rather than stored as a separately editable total, so earned and spent points can be audited as ledger entries.
13. **Local environment:** The project is developed on XAMPP using `localhost`, MySQL port `3307`, database `cravecircle_db`, local `root` user and a blank password. These are local setup assumptions, not production credentials.
14. **Language and currency:** The prototype interface is in English and uses points rather than a cash-equivalent conversion. The sample voucher title uses the ₹ symbol.
