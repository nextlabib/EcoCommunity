# EcoCommunity — Waste Management & Recycling Reward System

A PHP + MySQL academic project starter built with HTML5, CSS3 and vanilla JavaScript.

## Requirements
- XAMPP (Apache, PHP 8+ recommended, MySQL/MariaDB)
- Browser

## Installation
1. Extract this folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin`.
4. Import `database/waste_management.sql`.
5. Check MySQL settings in `config/database.php` (default XAMPP root user with blank password).
6. Open `http://localhost/waste-management/`.
7. Register a resident account.

## Create the first administrator
For safety, admin accounts are not publicly registerable. Register a resident, then run this SQL in phpMyAdmin, replacing the email with the registered account email:

```sql
UPDATE users SET role='admin' WHERE email='your-email@example.com';
```

Sign out and sign in again. Use Admin > User management to create collector accounts.

## Included workflows
- Resident registration and login
- Role-based dashboards (resident, collector, admin)
- Waste collection request submission and collector assignment
- Waste problem reports with optional image upload and admin status updates
- Recycling request submission, assignment and collector verification
- Points calculated from verified weight and category rate
- Points history
- Reward catalogue and redemption requests
- Admin approval/rejection of redemptions with transactional balance and stock updates
- Basic category and reward management
- Recycling summary report

## Important notes
- This is a locally runnable academic project baseline, not a production deployment.
- Change default database credentials before deployment.
- Configure HTTPS, backups, stricter rate limiting, audit logs, privacy policy and production upload isolation before public hosting.
- The database import script resets tables with the same names. Do not import it into a database containing data you need.
- No real SMS/email notifications, maps, payment processing or external collection scheduling are included.
- Points are calculated using `floor(verified_weight * points_per_kg)`.
