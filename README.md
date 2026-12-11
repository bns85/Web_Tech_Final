# TechNews (NewsApp) — Final Project (CodeIgniter 4 MVC)

## Student Details
- **Name:** Sourabha B N
- **Registration Number:** 24UG00381
- **Course:** ECS303 — Web Technologies (B.Tech. CSE, Semester V)
- **School:** School of Engineering, Chanakya University
- **Faculty / Course Coordinator:** Ganesh H S (`ganesh.vf@chanakyauniversity.edu.in`)

---

## Project Overview
**TechNews (`NewsApp`)** is the CodeIgniter 4 MVC redevelopment of the TechNews web application. It organizes routes, database models, controllers, and views into an MVC architecture backed by MySQL (`TechNewsCI_db`).

---

## Architecture & Project Structure
```text
NewsApp/
├── app/
│   ├── Config/
│   │   ├── App.php          # Application baseURL and configuration
│   │   ├── Database.php     # Database configuration
│   │   └── Routes.php       # Route definitions for Home, Posts, User & pages
│   ├── Controllers/
│   │   ├── Home.php         # Renders the home page view
│   │   ├── Post.php         # Post listing, create, edit, update, and delete
│   │   └── user.php         # Registration, session login, and user profile
│   ├── Models/
│   │   ├── PostModel.php    # Model for `posts` table (title, content)
│   │   └── UserModel.php    # Model for `users` table (name, username, emailid, password, interests, created_at)
│   └── Views/
│       ├── home.php         # Main TechNews landing page
│       └── pages/           # add, create, edit, forgot, Login, post, profile, rm, search, subscribe
├── public/                  # Public entry point (index.php, .htaccess)
├── tests/                   # CodeIgniter test suite folder
└── composer.json            # Composer dependencies (CodeIgniter 4)
```

### Implemented Features
- **Routing (`app/Config/Routes.php`):** Clean routes for `/` (Home), `/post`, `/add`, `/post/save`, `/edit/(:num)`, `/post/update/(:num)`, `/post/delete/(:num)`, `/login`, `/login/authenticate`, `/create`, `/register`, `/profile`, `/profile/save`, `/forgot`, `/search`, `/subscribe`, and `/rm`.
- **Post CRUD (`app/Controllers/Post.php` & `PostModel.php`):** View all posts, create new posts, edit existing posts, update records, and delete posts using CodeIgniter's Model API.
- **User Registration & Authentication (`app/Controllers/user.php` & `UserModel.php`):**
  - Registers users with `password_hash(..., PASSWORD_DEFAULT)` and JSON-encoded topic interests.
  - Authenticates users with `password_verify` and stores login state in CodeIgniter sessions.
  - Protects `/profile` behind a session `isLoggedIn` check and escapes output with `esc()`.

---

## Database Setup (`TechNewsCI_db`)
Create the database `TechNewsCI_db` in MySQL / phpMyAdmin with the following tables:

```sql
CREATE DATABASE IF NOT EXISTS TechNewsCI_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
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

---

## How to Run Locally
1. Install PHP dependencies with Composer (if `vendor/` is not present):
   ```bash
   composer install
   ```
2. Copy `env` to `.env` (if not already present) and configure database settings for `TechNewsCI_db`:
   ```ini
   database.default.hostname = localhost
   database.default.database = TechNewsCI_db
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```
3. Start **MySQL** in XAMPP and create `TechNewsCI_db` using the SQL above.
4. Start the CodeIgniter development server:
   ```bash
   php spark serve
   ```
5. Open `http://localhost:8080` in your browser.
