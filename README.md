# B-REST POS

**Offline-First Point of Sale and Inventory Management System for Retail Businesses**

B-REST POS is a retail management application designed to simplify daily shop operations, sales processing, inventory tracking, customer management, and business reporting.

Built with Laravel, PHP, and MySQL, the system is designed to operate locally without requiring an internet connection for routine shop operations.

## Key Features

- **Point of Sale:** Process sales and calculate totals, payments, and change.
- **Product Management:** Register, update, and manage shop products.
- **Inventory Management:** Monitor stock quantities and stock movements.
- **Customer Management:** Maintain customer records.
- **Sales History:** Review previous transactions and receipts.
- **Reports:** View sales summaries and payment breakdowns.
- **User Management:** Support administrator and cashier accounts with role-based access.
- **Business Settings:** Configure shop details, currency, receipt preferences, and application appearance.
- **Receipt Printing:** Generate and print receipts using compatible 80mm thermal printers.
- **Backup and Restore:** Support shop data backup and recovery.
- **Offline-First Operation:** Perform routine sales and inventory operations on a local computer without internet access.

## Screenshots

### Dashboard
![B-REST POS Dashboard](screenshots/dashboard.png)

### New Sale
![B-REST POS New Sale](screenshots/new-sale.png)

### Inventory and Stock Management
![B-REST POS Inventory](screenshots/inventory.png)

### Sales History
![B-REST POS Sales History](screenshots/sales-history.png)

## Technology Stack

- Laravel 13
- PHP 8.3 or later
- MySQL
- Blade Templates
- HTML, CSS, and JavaScript
- Vite

## System Requirements

- Windows, Linux, or macOS
- PHP 8.3 or later
- Composer
- MySQL
- Node.js and npm
- A compatible web browser

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/yakubuatake/b-rest-pos.git
cd b-rest-pos
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install frontend dependencies

```bash
npm install
npm run build
```

### 4. Configure environment

Create your local environment file:

```bash
cp .env.example .env
```

On Windows PowerShell, use:

```powershell
Copy-Item .env.example .env
```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Configure MySQL

Create a MySQL database, then update the database settings in your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=b-rest-pos
DB_USERNAME=root
DB_PASSWORD=
```

Use the credentials configured on your own computer.

### 7. Run database migrations

```bash
php artisan migrate
```

### 8. Start the application

```bash
php artisan serve
```

Open the local application address shown in your terminal, normally:

`http://127.0.0.1:8000`

## Offline Operation

B-REST POS is designed for local shop operations. Once installed and configured, routine sales, product management, inventory operations, and receipt generation can run on the local computer without an internet connection.

Internet access may be needed for initial installation, downloading dependencies, or optional online services.

## Receipt Printing

The application supports receipt generation for compatible thermal receipt printers. An 80mm ESC/POS-compatible printer can be used with the appropriate driver and configuration.

## Security

- Keep your actual `.env` file private.
- Never publish database passwords, application keys, or shop database backups.
- Configure administrator and cashier accounts securely.
- Back up shop records regularly.

## Project Purpose

B-REST POS was developed to provide a practical, locally operated point-of-sale and inventory management solution for retail and provision businesses.

## License

This project is licensed under the MIT License. See the [LICENSE](LICENSE) file for details.