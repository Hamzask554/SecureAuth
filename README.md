# 🔒 SecureAuth

A secure web application developed using **PHP** and **MySQL** that provides user registration and login with essential web security practices.

---

## 📌 Project Objective

To develop a secure authentication system that protects user data by implementing proper validation, password hashing, secure session management, and protection against common web vulnerabilities such as SQL Injection and Cross-Site Scripting (XSS).

---

## 🚀 Features

- User Registration
- User Login
- Secure Dashboard
- Logout
- Responsive User Interface

---

## 🛡 Security Features

- Password Hashing using `password_hash()`
- Password Verification using `password_verify()`
- SQL Injection Protection using Prepared Statements
- XSS Protection using `htmlspecialchars()`
- Server-side Input Validation
- Session Management using PHP Sessions

---

## 🛠 Technologies Used

- HTML5
- CSS3
- PHP
- MySQL
- XAMPP
- Bootstrap Icons

---

## 📂 Project Structure

```
SecureAuth/
│
├── assets/
│   └── css/
│       └── style.css
│
├── config/
│   └── db.php
│
├── database/
│   └── secureauth.sql
│
├── register.php
├── login.php
├── dashboard.php
├── logout.php
├── index.php
└── README.md
```

---

## ⚙ Installation

1. Install XAMPP.
2. Copy the project folder into `htdocs`.
3. Start Apache and MySQL.
4. Import `secureauth.sql` into phpMyAdmin.
5. Open the project using:

```
http://localhost/SecureAuth
```

---

## 📸 Project Screenshots

- Register Page
- Login Page
- Dashboard
- Database Table

---

## 👨‍💻 Developed For

**Ediglobe Techsphere Pvt. Ltd.**

Cyber Security Internship

---

## 📄 License

This project is developed for educational and internship purposes.