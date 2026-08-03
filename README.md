# 💇 Beauty Parlour Management System (v1)

A web-based Beauty Parlour Management System developed using **PHP** and **MySQL**. The system streamlines beauty parlour operations by allowing customers to book appointments online while providing administrators with tools to manage services, appointments, users, and payments.

> **Note:** This repository contains the original XAMPP-based version (v1) of the project. A modernized **v2** version with an improved architecture and UI will be developed in the future.

---

## ✨ Features

### Customer

- User Registration & Login
- Browse Beauty Services
- Book Appointments
- Secure Payment Flow
- View Booking Status
- User Dashboard
- Forgot Password & Password Reset

### Administrator

- Admin Dashboard
- Manage Services (Add, Edit, Delete)
- Manage Users
- Manage Appointments
- Confirm Payments
- Appointment Tracking

---

## 🛠️ Tech Stack

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- XAMPP (Apache + MySQL)

---

## 📂 Project Structure

```text
beauty-parlour-management-v1/
│
├── README.md
├── .gitignore
├── config.php
├── index.php
├── login.php
├── register.php
├── admin_dashboard.php
├── manage_services.php
├── manage_appointments.php
├── manage_users.php
├── services.php
├── styles.css
└── ...
```

---

## 💾 Database Setup

### Step 1

Open **phpMyAdmin**.

### Step 2

Create a new database named:

```sql
beauty_parlour_management
```

### Step 3

Import the project database into the newly created database.

### Step 4

Update the database connection inside `config.php` if required.

Example:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "beauty_parlour_management";
```

### Step 5

Start **Apache** and **MySQL** using XAMPP.

---

## 🚀 Installation

1. Clone this repository.

```bash
git clone https://github.com/yourusername/beauty-parlour-management-v1.git
```

2. Copy the project into your XAMPP `htdocs` directory.

3. Configure the database.

4. Start Apache and MySQL.

5. Open your browser and visit:

```
http://localhost/beauty-parlour-management-v1
```

---

## 👥 User Roles

### Admin

- Manage Services
- Manage Appointments
- Manage Users
- Confirm Payments
- Access Dashboard

### Customer

- Register/Login
- Browse Services
- Book Appointments
- Make Payments
- View Dashboard

---

## 📌 Future Improvements (v2)

The next version of this project will be rebuilt using modern web technologies with features such as:

- Modern Responsive UI
- React Frontend
- REST API Backend
- JWT/Firebase Authentication
- Cloud Deployment
- Online Payment Gateway Integration
- Email Notifications
- Analytics Dashboard
- Mobile-Friendly Design
- Appointment Reminders
- Role-Based Authentication

---

## 📚 Project Status

**Version:** v1 (Legacy)

This project is preserved as the original PHP/MySQL implementation for learning and portfolio purposes.

---

## 📄 License

This project is intended for educational and portfolio purposes only.