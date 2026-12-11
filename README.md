# TechNews (NewsApp) — Final Project (CodeIgniter 4 MVC)

## Student Details
- **Name:** Sourabha B N
- **Registration Number:** 24UG00381
- **Course:** ECS303 — Web Technologies (B.Tech. CSE, Semester V)
- **School:** School of Engineering, Chanakya University
- **Faculty / Course Coordinator:** Ganesh H S (`ganesh.vf@chanakyauniversity.edu.in`)

---

## Project Overview

**TechNews (NewsApp)** is a dynamic technology news application developed using the CodeIgniter 4 PHP framework and MySQL database.

The project is an MVC-based redevelopment of the TechNews application. It uses the Model-View-Controller (MVC) architecture to organize application logic, database operations, and user interface components.

The application supports user registration, login, profile management, and news article management. It connects to a MySQL database (`TechNewsCI_db`) to store, retrieve, update, and delete application data.

---

## Technologies Used

- **Frontend:** HTML, CSS, Bootstrap
- **Backend:** PHP
- **Framework:** CodeIgniter 4
- **Database:** MySQL
- **Database Management:** phpMyAdmin
- **Local Development Environment:** XAMPP
- **Architecture:** Model-View-Controller (MVC)

---

## Implemented Features

### 1. Database Connectivity (PHP & MySQL)
- Connected the CodeIgniter application to a MySQL database named `TechNewsCI_db`.
- Stores and retrieves user and news article information from the database.
- Uses CodeIgniter database configuration and models for database operations.
- Supports inserting, updating, retrieving, and deleting records.

### 2. User Management
- User registration with details such as name, username, email, and password.
- Stores registered user information in the MySQL database.
- User login and authentication.
- Passwords are secured using PHP's `password_hash()` function.
- Password verification using `password_verify()`.
- Session-based login management.
- User profile page to display registered user information.
- Edit and update user profile information.
- Delete user records from the database.

### 3. News Article Management (CRUD Operations)
- **Create:** Add new news articles with title and content.
- **Read:** Display news articles retrieved from the database.
- **Update:** Edit and update existing news articles.
- **Delete:** Remove news articles from the database.
- Uses CodeIgniter models to perform database operations.

### 4. Search Functionality
- Search for news articles using keywords.
- Retrieves matching articles from the database.

### 5. User Authentication and Session Management
- Login functionality with database-based credential verification.
- Session management to maintain logged-in user information.
- Profile access protected using session-based authentication checks.

---

## Architecture & Project Structure

The application follows the **Model-View-Controller (MVC)** architecture provided by CodeIgniter 4.

```text
NewsApp/
├── app/
│   ├── Config/
│   │   ├── App.php
│   │   ├── Database.php
│   │   └── Routes.php
│   │
│   ├── Controllers/
│   │   ├── Home.php
│   │   ├── Post.php
│   │   └── user.php
│   │
│   ├── Models/
│   │   ├── PostModel.php
│   │   └── UserModel.php
│   │
│   └── Views/
│       ├── home.php
│       └── pages/
│           ├── add.php
│           ├── create.php
│           ├── edit.php
│           ├── forgot.php
│           ├── Login.php
│           ├── post.php
│           ├── profile.php
│           ├── rm.php
│           ├── search.php
│           └── subscribe.php
│
├── public/
│   ├── index.php
│   └── .htaccess
│
├── tests/
├── writable/
├── composer.json
├── composer.lock
└── spark
```

### MVC Components

- **Model:** Handles database operations through `PostModel.php` and `UserModel.php`.
- **View:** Displays the user interface using PHP view files.
- **Controller:** Handles user requests, application logic, and communication between models and views.
- **Routes:** Defines application URLs and maps them to the appropriate controller methods.

---

## Important Routes

The application uses CodeIgniter routing to handle different operations.

| Route | Functionality |
|---|---|
| `/` | Home page |
| `/post` | Display news articles |
| `/add` | Add a new article |
| `/post/save` | Save a new article |
| `/edit/(:num)` | Edit an article |
| `/post/update/(:num)` | Update an article |
| `/post/delete/(:num)` | Delete an article |
| `/login` | User login page |
| `/login/authenticate` | Authenticate user |
| `/create` | User registration page |
| `/register` | Register a new user |
| `/profile` | Display user profile |
| `/profile/save` | Update profile information |
| `/forgot` | Forgot password page |
| `/search` | Search news articles |
| `/subscribe` | Newsletter subscription |
| `/rm` | Additional news page |

---

## Database Setup (`TechNewsCI_db`)

The application uses MySQL to store user and news article information.

Create a database named `TechNewsCI_db` using phpMyAdmin or MySQL.

### SQL Script

```sql
CREATE DATABASE IF NOT EXISTS TechNewsCI_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE TechNewsCI_db;

CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    username VARCHAR(100) NOT NULL,
    emailid VARCHAR(180) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    interests TEXT DEFAULT NULL,
    created_at DATETIME DEFAULT NULL
);
```

### Database Tables

**1. Posts Table**

Stores news article information.

- `id` – Unique article ID.
- `title` – Title of the news article.
- `content` – Article content.

**2. Users Table**

Stores registered user information.

- `id` – Unique user ID.
- `name` – User's full name.
- `username` – Username.
- `emailid` – User's email address.
- `password` – Hashed password.
- `interests` – User's selected interests.
- `created_at` – Account creation date and time.

---

## How to Run Locally (XAMPP)

### Prerequisites
- XAMPP installed.
- PHP installed and configured.
- Composer installed.
- MySQL database available through XAMPP.

### Step 1: Clone the Repository

```bash
git clone https://github.com/bns85/Web_Tech_Final.git
```

### Step 2: Navigate to the Project

```bash
cd Web_Tech_Final
```

### Step 3: Install Dependencies

If the `vendor/` directory is not present, run:

```bash
composer install
```

### Step 4: Configure the Environment

Copy the `env` file to `.env` and configure the database settings.

```ini
database.default.hostname = localhost
database.default.database = TechNewsCI_db
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

### Step 5: Create the Database

1. Start Apache and MySQL using the XAMPP Control Panel.
2. Open phpMyAdmin at `http://localhost/phpmyadmin`.
3. Create the database `TechNewsCI_db`.
4. Execute the SQL script provided in the Database Setup section.

### Step 6: Run the Application

Open the terminal in the project directory and execute:

```bash
php spark serve
```

### Step 7: Open the Application

Visit the following URL in your browser:

```text
http://localhost:8080
```

---

## Security Features

- Password hashing using `password_hash()`.
- Password verification using `password_verify()`.
- Session-based authentication.
- Protected profile access.
- Output escaping using CodeIgniter's `esc()` function.
- Environment configuration stored in `.env`, which is excluded from Git version control.

---

## Project Objective

The objective of this project is to develop a dynamic news management application using PHP, MySQL, and the CodeIgniter 4 framework while understanding MVC architecture, database connectivity, CRUD operations, routing, user authentication, and session management.

---

## Repository

**GitHub:** https://github.com/bns85/Web_Tech_Final

**Developed by:** Sourabha B N  
**Registration Number:** 24UG00381  
**Chanakya University**
