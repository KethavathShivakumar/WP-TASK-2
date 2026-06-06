# Blog Management System

## Project Overview

This project is a PHP and MySQL-based Blog Management System developed as part of Task 2.

The application implements:

* User Registration
* User Login
* Password Hashing
* Session Management
* Create Post
* Read Posts
* Update Posts
* Delete Posts (CRUD)

## Technologies Used

* PHP
* MySQL
* HTML
* CSS
* XAMPP

## Database Setup

### Create Database

```sql
CREATE DATABASE blog;
```

### Users Table

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
```

### Posts Table

```sql
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

## Project Structure

blog/
│
├── auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
│
├── config/
│   └── db.php
│
├── posts/
│   ├── create.php
│   ├── read.php
│   ├── update.php
│   └── delete.php
│
├── dashboard.php
├── style.css
└── README.md
## Features

### User Authentication

* User Registration
* Secure Password Hashing
* User Login
* Logout Functionality
* Session-Based Authentication

### CRUD Operations

* Create new blog posts
* View all blog posts
* Edit existing blog posts
* Delete blog posts

## How to Run

1. Install XAMPP.
2. Start Apache and MySQL.
3. Copy the project folder into:
C:\xampp\htdocs\
4. Create the database and tables using phpMyAdmin.
5. Open the browser and visit:
http://localhost/blog
## Author

Developed as part of the internship task submission.
