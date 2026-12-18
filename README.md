# Hackathon Registration System with Digital Badge

## Project Overview

The Hackathon Registration System is a web-based application developed using PHP, MySQL, HTML, CSS, and JavaScript. It allows participants to register for a hackathon, receive a personalized digital badge, and get an email confirmation after successful registration.

The system also provides an admin dashboard for managing registered participants.

## Features

### 1. Participant Registration
- Registration form with personal and academic information.
- Required-field and email validation.
- Duplicate email detection.
- Individual and Team participation options.

### 2. Digital Badge
- Automatically generated participant badge after successful registration.
- Displays participant information and registration ID.
- Professionally styled confirmation page.

### 3. Form Validation
- JavaScript client-side validation.
- Visual feedback for valid and invalid fields.
- PHP server-side validation.

### 4. Database Management
- MySQL database integration.
- Secure database queries using prepared statements.
- Automatic storage of participant registration details.

### 5. Email Confirmation
- Automated confirmation emails using PHPMailer.
- Gmail SMTP integration.
- HTML-formatted confirmation messages.

### 6. Admin Dashboard
- Admin login and logout.
- View all registered participants.
- Search participants by name or email.
- Filter participants by participation type.
- View individual participant details.
- Delete participant registrations.

## Technologies Used

- **Frontend:** HTML5, CSS3, JavaScript
- **CSS Frameworks:** Bootstrap, Tailwind CSS
- **Backend:** PHP
- **Database:** MySQL
- **Email:** PHPMailer and Gmail SMTP
- **Development Environment:** XAMPP
- **Code Editor:** Visual Studio Code

## Project Structure

```text
HackathonRegistration/
│
├── index.php
├── register.php
├── process_registration.php
├── confirmation.php
│
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   ├── participant.php
│   ├── delete.php
│   └── logout.php
│
├── config/
│   ├── database.php
│   └── email.php
│
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── functions.php
│
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── validation.js
│
├── vendor/
├── composer.json
├── composer.lock
└── README.md
```

## Installation and Setup

1. Install XAMPP and start Apache and MySQL.
2. Place the project folder inside the XAMPP `htdocs` directory.
3. Open phpMyAdmin.
4. Create a database named `hackathon_db`.
5. Create the `participants` table with the required project columns.
6. Configure the database connection in `config/database.php`.
7. Install project dependencies using Composer:

```bash
composer install
```

8. Configure Gmail SMTP credentials and your Gmail App Password in `config/email.php`.
9. Open the application in your browser:

```text
http://localhost/HackathonRegistration/
```

## Admin Access

The admin dashboard is available at:

```text
http://localhost/HackathonRegistration/admin/login.php
```

Use the administrator credentials configured in `admin/login.php`.

## Project Purpose

This project demonstrates the practical application of frontend development, backend programming, database integration, form validation, email automation, and administrative management in a complete web-based registration system.
