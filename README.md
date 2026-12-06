# 📱 Phone Data Bridge

**Connect • Collect • Store • Manage**

A lightweight PHP and MySQL application designed to receive data from mobile devices, process incoming submissions, and store them in a centralized database.

Phone Data Bridge provides a simple communication bridge between mobile devices and a web-based backend, allowing users to submit information while administrators manage the collected records through a dashboard.

## 🚀 Project Overview

Phone Data Bridge is a web-based data collection and management system built with PHP and MySQL.

The application allows mobile users to submit information through a responsive web interface or API endpoints. The backend processes incoming data, validates submissions, and communicates with the MySQL database.

Administrators can access a dashboard to monitor and manage submitted records.

## ✨ Key Features

- 📱 Mobile-friendly data submission interface.
- 🔗 PHP backend for processing incoming data.
- 🔌 API endpoints for receiving and retrieving data.
- 🗄️ MySQL database integration.
- 🔐 Input validation and data handling.
- 📊 Administrative dashboard.
- ✏️ Record management (view, update, and delete).
- 🔎 Data retrieval through API endpoints.
- ⚡ Lightweight architecture and simple deployment.

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend development |
| MySQL | Database management |
| HTML5 | Web structure |
| CSS3 | Interface styling |
| JavaScript | Client-side functionality |
| Apache | Web server |
| XAMPP | Local development environment |

## 📂 Project Structure

```text
Phone/
│
├── index.php
├── .htaccess
├── .gitignore
│
├── admin/
│   ├── dashboard.php
│   ├── dashboard.js
│   ├── login.php
│   ├── logout.php
│   └── style.css
│
├── api/
│   ├── recieve.php
│   ├── get_data.php
│   ├── update.php
│   └── delete.php
│
├── includes/
│   ├── functions.php
│   └── validation.php
│
├── database/
│   └── phone_data.sql
│
└── README.md
```

## ⚙️ Installation and Setup

### 1. Requirements

- PHP 8.0 or later
- MySQL
- Apache Web Server
- XAMPP or another PHP development environment
- Git

### 2. Clone the Repository

```bash
git clone https://github.com/thijienchikot501/phone-data-bridge.git
```

### 3. Move the Project

Place the project inside your XAMPP `htdocs` directory.

```text
C:\xampp\htdocs\Phone
```

### 4. Start XAMPP

Start:
- Apache
- MySQL

### 5. Create the Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Import the SQL file:

```text
database/phone_data.sql
```

### 6. Configure Database Connection

Open the PHP file containing your database connection settings and configure:

```php
$host = "localhost";
$username = "root";
$password = "";
$database = "your_database_name";
```

Use the actual database name defined in your SQL setup.

### 7. Run the Application

Open your browser:

```text
http://localhost/Phone/
```

## 🔄 How It Works

```text
       MOBILE DEVICE
             |
             |
       Submit Data
             |
             v
       PHP BACKEND
             |
             |
       Input Validation
             |
             v
       API / PROCESSING
             |
             |
             v
        MySQL DATABASE
             |
             |
       ADMIN DASHBOARD
             |
             v
       Manage Records
```

## 🔌 API Endpoints

The project includes PHP endpoints for data operations.

| Endpoint | Purpose |
|---|---|
| `api/recieve.php` | Receive submitted data |
| `api/get_data.php` | Retrieve stored data |
| `api/update.php` | Update existing records |
| `api/delete.php` | Delete records |

The exact request methods and expected parameters are defined in the respective PHP files.

## 🔐 Security Considerations

The application is designed with input validation and responsible data handling in mind.

Recommended production safeguards include:

- Prepared SQL statements.
- Server-side input validation.
- Output escaping against XSS.
- Password hashing for administrator accounts.
- Authentication and authorization checks.
- CSRF protection for sensitive operations.
- HTTPS for communication between devices and the server.
- Secure database credentials.

## 🎯 Project Objectives

1. Establish communication between mobile devices and a PHP backend.
2. Enable reliable submission of data from mobile devices.
3. Store incoming information in a centralized MySQL database.
4. Provide administrators with a simple record management interface.
5. Establish a foundation for future mobile application integration.

## 🔮 Future Improvements

- Android and iOS application integration.
- Real-time data synchronization.
- Image and document uploads.
- Offline data submission and synchronization.
- Advanced reporting and analytics.
- API authentication using secure tokens.
- Notifications after successful submissions.
- Cloud deployment.

## 👨‍💻 Developer

**Thijien Chikot**

Computer Science Student | AI & Machine Learning | Software Engineering

- GitHub: [@thijienchikot501](https://github.com/thijienchikot501)

## 📄 License

This project is open-source and available under the MIT License, subject to the inclusion of an MIT LICENSE file in the repository.

---

**Phone Data Bridge — Connecting Mobile Devices to Centralized Data Systems.**
