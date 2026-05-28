# Real Spaces Rental Management System (MVC)

A modern Rental Management System built with PHP MVC architecture for managing properties, bookings, hosts, users, payments, and reviews.

# Current Features

* Admin Dashboard
* Property Management System
* Booking Management
* Booking Availability Calendar
* User Management
* Host Approval System
* Role-based Access Control
* Property Image Upload
* Property Wishlist
* Property Location Maps
* Real-time Chat System
* Review Management
* Payment Tracking
* MVC Architecture
* Responsive Admin Panel
* Bootstrap 5 UI
* Environment-based Configuration
* Email Notification System
* MySQL Database Integration
* Modular Folder Structure
* Separate Admin / User / Host Panels

# Project Structure

```bash
project-root/
│
├── app/
│   ├── controllers/
│   ├── models/
│   ├── views/
│   │   ├── admin/
│   │   ├── host/
│   │   ├── user/
│   │   ├── layouts/
│   │   └── components/
│
├── config/
├── database/
├── public/
├── routes/
├── docs/
│   └── screenshots/
├── vendor/
└── .env.example
```

---

# Tech Stack

* PHP
* MySQL
* MVC Architecture
* Bootstrap 5
* JavaScript
* PHPMailer

---

# Admin Pages

| Module                | URL                                      |
| --------------------- | ---------------------------------------- |
| Dashboard             | `index.php?module=admin&page=dashboard`  |
| Properties            | `index.php?module=admin&page=properties` |
| Bookings              | `index.php?module=admin&page=bookings`   |
| Users / Host Approval | `index.php?module=admin&page=users`      |
| Payments              | `index.php?module=admin&page=payments`   |
| Reviews               | `index.php?module=admin&page=reviews`    |
| Settings              | `index.php?module=admin&page=settings`   |

---

# Local Installation

## Clone Repository

```bash
git clone https://github.com/priyankabisht825/Rental-Management-System-MVC-.git
```

## Move to Project Folder

```bash
cd Rental-Management-System-MVC-
```

## Install Dependencies

```bash
composer install
```

## Setup Environment File

```bash
copy .env.example .env
```

## Configure Database

Update `.env` file:

```env
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=rental_system1
```

---

# Database Setup

1. Open phpMyAdmin
2. Create a database:

```sql
CREATE DATABASE rental_system1;
```

3. Import:

```bash
database/database.sql
```

---

# Run Project

```bash
php -S localhost:8000 -t public
```

Open in browser:

```bash
http://localhost:8000/index.php?module=admin&page=dashboard
```

---

# Email Configuration

Set SMTP credentials in `.env`:

```env
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_FROM=your-email@gmail.com
```

The application uses PHPMailer for sending:

* Host approval emails
* Rejection emails
* Notification emails

---

# Host Approval System

The Users module works as a Host Approval Management system.

Features:

* View complete host details
* Approve hosts
* Reject hosts
* Email notifications
* Host status management

Database field used:

```sql
users.host_status
```

---

# Screenshots

## Dashboard

![Dashboard](docs/screenshots/dashboard.png)

## Properties

![Properties](docs/screenshots/properties.png)

## Bookings

![Bookings](docs/screenshots/bookings.png)

## Users

![Users](docs/screenshots/users.png)

## Payments

![Payments](docs/screenshots/payments.png)

## Reviews

![Reviews](docs/screenshots/reviews.png)

---

# Security Notes

Do NOT upload:

* `.env`
* `vendor/`
* `node_modules/`
* uploaded files
* logs
* cache files

These files should remain inside `.gitignore`.

---

# Future Improvements

* Payment Gateway Integration
* Advanced Search Filters
* Admin Analytics Dashboard
* REST API Integration
* Multi-language Support
* Push Notifications


---

# Author

Priyanka Bisht

GitHub:
https://github.com/priyankabisht825

---
