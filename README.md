# PHP Login System

A secure PHP login system with user registration and authentication.

## Features
- ✅ User Registration with password hashing
- ✅ Secure Login/Logout using sessions
- ✅ Password encryption with password_hash()
- ✅ MySQL database integration
- ✅ Beautiful responsive design

## Technologies Used
- PHP 8
- MySQL
- HTML5
- CSS3
- XAMPP

## Setup Instructions
1. Install XAMPP and start Apache + MySQL
2. Create database 'login_system'
3. Run this SQL:
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
