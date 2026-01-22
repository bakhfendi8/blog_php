# One Page Blog - Setup Instructions

## Overview
A simple one-page blog system with comment management built with Bootstrap, PHP, MySQL, and jQuery.

## Features
- Public users can add comments
- Admin users can add/edit/delete comments
- Bootstrap responsive design
- Real-time comment management without page reload

## Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Modern web browser

## Installation Steps

### 1. Database Setup

Create a new MySQL database and run the following SQL:

```sql
CREATE DATABASE blog_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE blog_db;

CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    comments TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin credentials: admin / admin123
INSERT INTO admin_users (username, password) 
VALUES ('admin', '$2y$10$WgOkaSmGWN6qJwQCcr0Tbu9sVFO1Ty2NSqmRPDdaENsLFWv7toNtu');
```
#### 1.1 Database Setup (Alternative)

Import `blog.sql` file into your PHPmyAdmin or any SQL software.


### 2. Configuration

Edit the `config.php` file with your database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'blog_db');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

### 3. File Structure

Place all files in your web server's document root:

```
/your-project/
├── index.php          # Main blog page
├── config.php         # Database configuration
├── api.php           # API endpoint for AJAX requests
└── README.md         # This file
```

### 4. Permissions

Ensure your web server has read access to all files:

```bash
chmod 644 *.php
```

## Usage

### Public Users
1. Open `index.php` in your browser
2. Scroll to the comment section
3. Fill in name, email, and comment
4. Click "Post Comment"

### Admin Users
1. Click "Admin Login" button in the top right
2. Enter credentials (default: `admin` / `admin123`)
3. After login, you'll see Edit/Delete buttons on all comments
4. You can also add comments as admin

### Changing Admin Password

To create a new admin or change password, create a new file, `password.php`. Then, copy and run this PHP code:

```php
<?php
$password = password_hash('your_new_password', PASSWORD_DEFAULT);
echo $password;
?>
```

Then update the database:

```sql
UPDATE admin_users SET password = 'generated_hash' WHERE username = 'admin';
```

## Troubleshooting

### Can't connect to database
- Check your config.php credentials
- Ensure MySQL is running
- Verify database exists

### Comments not appearing
- Check browser console for JavaScript errors
- Verify api.php is accessible
- Check database permissions

### Admin login not working
- Clear browser cookies
- Verify admin user exists in database
- Check password hash

## Browser Compatibility

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+