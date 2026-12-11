# FuelPay System

## Design and Development of a Web-Based Fuel Payment Recording System

FuelPay is a web-based system developed to improve the recording and management of M-Pesa fuel payment transactions at a petrol station. It replaces manual recordkeeping in physical books with a centralized digital system that allows authorized users to record, view, search, update and delete transaction records.

The system also provides a dashboard with sales summaries and visual reports to support transaction monitoring and record management.

**Note:** FuelPay is a transaction recording and management system. It does not directly process M-Pesa payments.

## Features

- Administrator login and session management.
- Dashboard displaying total sales and transaction summaries.
- Separate petrol and diesel sales summaries.
- Daily sales report.
- Recording new fuel payment transactions.
- Viewing transaction history.
- Searching transactions using M-Pesa codes.
- Editing existing transaction records.
- Deleting transaction records.
- Dashboard visualizations using Chart.js.
- Currency displayed in Kenyan Shillings (KES).

## Technologies Used

- PHP – Server-side application logic.
- MySQL – Database management.
- HTML, CSS and JavaScript – Frontend development.
- Bootstrap 5.3.3 – Responsive user interface.
- Chart.js – Dashboard visualizations.
- XAMPP – Local development environment.
- phpMyAdmin – Database administration.
- Git and GitHub – Version control and project hosting.

## Database Structure

The system uses a MySQL database named `fuel pay_db`, containing the following tables:

### 1. users

Stores user account information, including:

- user_id
- full_name
- username
- password
- role

### 2. transactions

Stores fuel payment transaction records, including:

- transaction_id
- mpesa_code
- amount
- fuel_type
- pump_number
- vehicle_plate
- attendant
- transaction_time

The database setup file is provided as `fuel_pay_db.sql`.

## Requirements

Before installing FuelPay, ensure that you have:

- XAMPP installed.
- PHP enabled through XAMPP.
- MySQL or MariaDB.
- A modern web browser.
- Visual Studio Code or another code editor (optional).

## Installation and Setup

### 1. Clone the Repository

Open Terminal and navigate to your XAMPP `htdocs` directory.

```bash
cd /Applications/XAMPP/xamppfiles/htdocs
```

Clone the repository:

```bash
git clone https://github.com/abdirahimahmed42-cmyk/FuelPay-System.git
```

### 2. Create the Database

1. Start Apache and MySQL from the XAMPP Control Panel.
2. Open phpMyAdmin at `http://localhost/phpmyadmin`.
3. Create a database named `fuel pay_db`.
4. Select the newly created database.
5. Open the Import tab.
6. Select the `fuel_pay_db.sql` file from the cloned project folder.
7. Click Import.

### 3. Configure the Database Connection

The database connection file is located at:

`config/db.php`

This file is excluded from the public repository because it contains local database credentials.

Create your own `config/db.php` file and configure the following connection variables:

- `$host` – MySQL server hostname.
- `$user` – MySQL username.
- `$password` – MySQL password.
- `$database` – Database name (`fuel pay_db`).

The application uses MySQLi to establish the database connection through `$conn`.

### 4. Run the Application

1. Ensure Apache and MySQL are running in XAMPP.
2. Open your web browser.
3. Navigate to:

`http://localhost/FuelPay-System/`

4. Log in using an account configured in the database.

## Dashboard Statistics

FuelPay retrieves dashboard statistics directly from the MySQL database through PHP and MySQLi queries.

The dashboard calculates and displays:

- Total sales.
- Total number of transactions.
- Petrol sales.
- Diesel sales.
- Daily sales and transaction counts.
- Recent transaction records.

Chart.js is used to display visual representations of transaction and sales information.

The current implementation does not use a separate REST API endpoint. Dashboard statistics are retrieved through server-side PHP database queries.

## Project Structure

```text
FuelPay-System/
│
├── config/
│   └── db.php                 # Local database connection (not tracked)
│
├── includes/
│   └── session.php            # Session management
│
├── add_transaction.php        # Record new transactions
├── dashboard.php              # Dashboard and sales summaries
├── delete_transaction.php    # Delete transactions
├── edit_transaction.php      # Update transactions
├── index.php                   # Login page
├── logout.php                  # Logout functionality
├── transactions.php           # Transaction history
├── fuel_pay_db.sql             # Database structure
├── FEATURE_NOTES.md            # Feature development notes
└── README.md                   # Project documentation
```

## Limitations

- The system records M-Pesa fuel payments that have been confirmed externally; it does not process payments directly.
- The application is designed for local deployment using XAMPP.
- Integration with the M-Pesa Daraja API is not included.
- The system does not directly control fuel dispensers.

## Author

**Abdirahim Ahmed**

Final Year Project

**Project:** FuelPay System