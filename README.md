# Fraud Detection System

A PHP-based web application for detecting fraudulent financial transactions. Users can upload CSV files for bulk analysis or check individual transactions manually.

## Features

- User authentication (login/register) with role-based access (admin/user)
- Upload CSV files for bulk fraud analysis
- Single transaction fraud check
- Dashboard with real-time stats (total, fraudulent, legitimate transactions)
- Fraud detection based on transaction type and balance rules

## Tech Stack

- **Backend:** PHP 8.x
- **Database:** MySQL / MariaDB
- **Frontend:** HTML, CSS, Font Awesome
- **Server:** Apache (XAMPP recommended)

## Requirements

- PHP >= 8.0
- MySQL / MariaDB
- Apache (or any PHP-compatible web server)
- XAMPP (recommended for local setup)

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/NiceMomehKanemsoft/fraud-detection.git
   ```

2. **Move to your web server directory**
   ```
   xampp/htdocs/fraud-detection/
   ```

3. **Set up the database**
   - Open phpMyAdmin (`http://localhost/phpmyadmin`)
   - Create a database named `fraud_detection`
   - Import `fraud_detection.sql`

4. **Configure database connection**
   ```bash
   cp db_connect.example.php db_connect.php
   ```
   Then edit `db_connect.php` with your credentials:
   ```php
   $host = 'localhost';
   $username = 'root';
   $password = 'your_password';
   $database = 'fraud_detection';
   ```

5. **Run the app**
   - Start Apache and MySQL in XAMPP
   - Visit `http://localhost/fraud-detection/`

## Default Login

| Username | Password | Role  |
|----------|----------|-------|
| admin    | admin123 | Admin |

> Change the default password after first login.

## CSV Format

Upload CSV files with the following columns:

```
transaction_type, amount, old_balance, new_balance
```

**Example:**
```
CASH_OUT, 1500000, 2000000, 500000
TRANSFER, 50000, 0, 50000
PAYMENT, 25000, 100000, 75000
```

Supported transaction types: `CASH_OUT`, `TRANSFER`, `PAYMENT`, `DEBIT`, `CASH_IN`

## Project Structure

```
fraud-detection/
├── index.php           # Dashboard
├── login.php           # Login page
├── register.php        # Registration page
├── logout.php          # Logout handler
├── upload.php          # CSV upload & analysis
├── process.php         # View results
├── check_single.php    # Single transaction check
├── auth.php            # Auth helper
├── db_connect.php      # DB connection (not committed)
├── db_connect.example.php  # DB config template
├── style.css           # Stylesheet
├── fraud_detection.sql # Database schema + seed data
└── sample_transactions.csv  # Sample CSV for testing
```

## License

MIT License
