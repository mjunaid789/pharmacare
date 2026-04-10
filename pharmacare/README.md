# Pharmacy Management System

A web-based pharmacy management system built as a final year project.

## Features
- Secure user login and role-based access control
- Medicine inventory management with stock and expiry tracking
- Supplier and purchase management
- Sales billing module with automatic stock updates
- Employee management and activity tracking
- Reporting-ready structure for daily/monthly sales and stock views

## Project Structure
- `index.php` — login page
- `dashboard.php` — summary dashboard
- `inventory.php` — medicine inventory management
- `sales.php` — sales and billing module
- `purchase.php` — purchase entry and stock update
- `suppliers.php` — supplier CRUD module
- `employees.php` — employee management
- `config.php` — database connection and auth helpers
- `auth.php` — login handler
- `logout.php` — logout handler
- `sql/schema.sql` — database schema and sample seed data
- `assets/style.css` — layout styles

## Setup Instructions
1. Install XAMPP or similar PHP/MySQL stack.
2. Place this project folder inside the `htdocs` directory or configure your web root accordingly.
3. Create a MySQL database named `pharmacare`.
4. Import `sql/schema.sql` into the database.
5. Update credentials in `config.php` if needed.
6. Open `http://localhost/pharmacare/index.php` in your browser.

## Default User
- Username: `admin`
- Password: `admin123`
