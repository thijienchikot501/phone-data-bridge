 <p align="center">
  <img src="assets/images/phone-data-bridge-banner.png" alt="Phone Data Bridge Banner" width="100%">
</p>

# 📱 Phone Data Bridge

**Connect • Collect • Store • Manage**

A lightweight PHP and MySQL application for receiving, validating, storing, and managing data submitted from mobile devices through web forms and API endpoints.

## 🚀 Overview

Phone Data Bridge establishes communication between mobile devices and a centralized database using a PHP backend.

The application receives incoming submissions, validates information, stores records in MySQL, and provides an administrative dashboard for managing collected data.

## ✨ Features

- Mobile-friendly data submission.
- PHP backend processing.
- API endpoints for receiving and retrieving data.
- MySQL database integration.
- Input validation.
- Administrative dashboard.
- Record retrieval, updating and deletion.
- Lightweight architecture.

## 🛠️ Technologies

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- Apache
- XAMPP

## 📂 Project Structure

```text
Phone/
├── assets/
│   └── images/
│       └── phone-data-bridge-banner.png
├── admin/
│   ├── dashboard.php
│   ├── dashboard.js
│   ├── login.php
│   ├── logout.php
│   └── style.css
├── api/
│   ├── recieve.php
│   ├── get_data.php
│   ├── update.php
│   └── delete.php
├── database/
│   └── phone_data.sql
├── includes/
│   ├── functions.php
│   └── validation.php
├── index.php
├── .htaccess
├── .gitignore
└── README.md
```

## ⚙️ Installation

### 1. Clone the repository

```bash
git clone https://github.com/thijienchikot501/phone-data-bridge.git
```

### 2. Move into XAMPP htdocs

Place the project inside your XAMPP `htdocs` directory.

### 3. Start Apache and MySQL

Open XAMPP Control Panel and start both services.

### 4. Import the database

Open:

```text
http://localhost/phpmyadmin
```

Import:

```text
database/phone_data.sql
```

### 5. Configure database credentials

Update the database connection settings in the relevant PHP configuration file.

### 6. Launch the application

```text
http://localhost/Phone/
```

## 🔌 API Endpoints

| Endpoint | Purpose |
|---|---|
| `api/recieve.php` | Receive submitted data |
| `api/get_data.php` | Retrieve records |
| `api/update.php` | Update records |
| `api/delete.php` | Delete records |

Refer to the individual PHP files for their supported request methods and parameters.

## 🔄 System Workflow

```text
Mobile Device
     |
     v
PHP Application
     |
     v
Data Validation
     |
     v
API Processing
     |
     v
MySQL Database
     |
     v
Admin Dashboard
     |
     v
Manage Records
```

## 🔐 Security

Recommended production safeguards include:

- Prepared SQL statements.
- Server-side validation.
- Password hashing.
- Authentication and authorization.
- CSRF protection.
- HTTPS communication.
- Secure database credentials.

## 🔮 Future Improvements

- Android and iOS integration.
- Real-time synchronization.
- Image and document uploads.
- Offline data synchronization.
- Advanced analytics.
- API token authentication.
- Cloud deployment.

## 👨‍💻 Developer

**Thijien Chikot**

Computer Science Student | AI & Machine Learning | Software Engineering

- GitHub: [@thijienchikot501](https://github.com/thijienchikot501)

## 📄 License

This project is intended for open-source development. An MIT License can be added by including a `LICENSE` file in the repository.

---

**Phone Data Bridge — Connecting Mobile Devices to Centralized Data Systems.**
