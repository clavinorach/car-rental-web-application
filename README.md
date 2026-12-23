# Car Rental Web Application

A server-rendered PHP application for exploring vehicle rental operations. It brings together a public vehicle catalog, customer booking and payment-confirmation forms, transaction history, and a separate administration interface.

> Educational archive of the original Codekop rental application, adapted for a reproducible local demonstration. All records shown in the screenshots and included in the database are synthetic.

## Features

| Customer experience | Administration |
| --- | --- |
| Browse and search available vehicles | Manage vehicle records and availability |
| View vehicle details and daily rental rates | Review incoming bookings and payment confirmations |
| Register and sign in | Manage customer records |
| Create a rental booking and view transaction history | Monitor rental and return records |
| Submit a simulated bank-transfer confirmation | Maintain rental information and administrator profile |

The application records payment confirmations; it does **not** process real payments or connect to a banking gateway.

## Technology stack

| Layer | Technology | Role |
| --- | --- | --- |
| Backend | PHP 8.2 (verified with PHP 8.2.12) | Server-rendered views, form handlers, session-based authentication, business logic |
| Database | MariaDB (MySQL-compatible) | Relational storage for customers, vehicles, bookings, payments, and returns |
| Database access | PHP PDO + `pdo_mysql` | Connection management and database queries |
| Frontend | HTML5, CSS3, Bootstrap 4.1.3 | Responsive layout, forms, tables, cards, and carousel |
| Client-side scripting | JavaScript, jQuery 3.3.1 | Interface interactions and Bootstrap components |
| Icons | Font Awesome 4.7.0 | Interface icons |
| Local environment | XAMPP / Apache, MariaDB, PHP CLI | Local execution, database initialization, and development testing |

No Node.js build step or PHP framework is required.

## Application structure

```text
.
├── admin/                          # Administrator dashboard and management pages
│   ├── booking/                    # Booking and payment review
│   ├── mobil/                      # Vehicle management
│   ├── peminjaman/                 # Rental and return management
│   └── user/                       # Customer management
├── assets/                         # Stylesheets, JavaScript, fonts and vehicle images
├── koneksi/                        # PDO configuration and form-processing logic
├── docs/screenshots/               # Real screenshots captured from the local application
├── codekop_free_rental_mobil.sql   # Schema and synthetic demo data
├── index.php                       # Landing page and authentication interface
├── blog.php                        # Searchable vehicle catalog
├── detail.php                      # Vehicle details
├── booking.php                     # Booking form
├── bayar.php                       # Payment instructions and booking details
├── konfirmasi.php                  # Payment confirmation form
├── history.php                     # Transaction history
└── profil.php                      # Customer profile
```

### Data flow

The browser sends requests to PHP pages or form handlers. PHP manages the session and uses PDO to query or update MariaDB, then renders HTML using shared headers, footers and Bootstrap components. The core database tables are `login`, `mobil`, `booking`, `pembayaran`, `pengembalian`, and `infoweb`.

## Run locally

### Prerequisites

- XAMPP with Apache, MariaDB and PHP, or equivalent installations.
- PHP with the PDO MySQL extension enabled.
- Git, if cloning the repository.

### Option A: XAMPP

1. Clone or download the repository into the XAMPP document root. Use the folder name `rental_mobil-master` for the default application URL:

   ```bash
   git clone https://github.com/clavinorach/car-rental-web-application.git rental_mobil-master
   ```

2. Start Apache and MariaDB using the XAMPP Control Panel.
3. In phpMyAdmin, create a database named `codekop_free_rental_mobil`. Import the included `codekop_free_rental_mobil.sql` into this new, empty database.
4. Open `http://localhost/rental_mobil-master/`.

### Option B: PHP development server

With MariaDB running and the demo SQL imported, run these PowerShell commands from the repository root:

```powershell
$env:RENTAL_DB_PORT = "3306"
$env:RENTAL_BASE_URL = "http://127.0.0.1:8000/"
php -S 127.0.0.1:8000
```

Open `http://127.0.0.1:8000/`. For a non-default database port or application URL, adjust the environment variables above. The default local configuration uses MariaDB's root account with an empty password, as in a typical fresh XAMPP learning environment. For other configurations, update the credentials in `koneksi/koneksi.php` locally; do not commit real credentials.

### Demo credentials

| Role | Username | Password |
| --- | --- | --- |
| Customer | `demo` | `demo` |
| Administrator | `admin` | `demo` |

These accounts are for offline testing only.

## Screenshots

Captured from the running application using an isolated PHP/MariaDB environment, with synthetic vehicles, users and a simulated booking. No real personal or financial information is included.

### Customer interface

**Landing page and sign-in**

![Landing page](docs/screenshots/home.png)

**Vehicle catalog**

![Vehicle catalog](docs/screenshots/catalog.png)

**Vehicle details**

![Vehicle details](docs/screenshots/vehicle-detail.png)

**Booking form**

![Booking form](docs/screenshots/booking.png)

**Booking details and payment instructions**

![Payment page](docs/screenshots/payment.png)

**Payment confirmation**

![Payment confirmation](docs/screenshots/payment-confirmation.png)

**Transaction history**

![Transaction history](docs/screenshots/customer-history.png)

### Administrator interface

**Dashboard**

![Admin dashboard](docs/screenshots/admin-dashboard.png)

**Vehicle management**

![Vehicle management](docs/screenshots/admin-vehicles.png)

**Booking management**

![Booking management](docs/screenshots/admin-bookings.png)

**Rental and return management**

![Rental and return management](docs/screenshots/admin-rentals.png)

## Verification

Tested on PHP 8.2.12 and MariaDB in an isolated local environment on December 23, 2026:

- PHP syntax checks passed for all 27 PHP files.
- Fresh demo database import succeeded with six tables.
- Homepage, catalog search, vehicle details and contact page returned successful responses.
- Customer sign-in, booking creation, payment details, transaction history and payment confirmation passed with synthetic records.
- Administrator sign-in, dashboard, vehicle and booking views loaded successfully.
- Eleven actual application screenshots were captured; the displayed image resources loaded.

The archive includes fixes for missing query/session keys, consistent booking-code reuse and configurable local database port/base URL. Original local database records are not included.

**Limitations:** This is a legacy educational application, not a production-ready service. Its original authentication uses MD5, and it has legacy query/access-control patterns that require security hardening before any public deployment. The tests above are smoke tests, not an exhaustive correctness or security audit. Do not enter personal information, deploy the demo credentials, or send real money through it.

## Attribution

Based on [Fauzan Falah / Codekop's PHP rental mobil application](https://github.com/fauzan1892/rental_mobil), upstream commit `b5db140` (June 26, 2023). Original source attribution and copyright notices are retained. This repository preserves the educational project with a sanitized database, local compatibility fixes, verified screenshots, and documentation. The original author requests attribution for reuploads; no new license or ownership claim is asserted for third-party code or assets.
