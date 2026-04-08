# 🎌 AnimeStream

A full-stack anime streaming website built with HTML, CSS, PHP and MySQL.

## 📸 Features
- Browse anime catalog with cards, ratings and episode info
- Hero banner with featured anime
- User Registration with password hashing
- Secure Login system with sessions
- Dynamic navbar — shows username after login
- Logout functionality
- Responsive design (mobile friendly)
- Embedded video player

## 🛠️ Tech Stack
- **Frontend:** HTML, CSS
- **Backend:** PHP
- **Database:** MySQL
- **Server:** XAMPP (Apache)

## 📁 Project Structure
```
otaku/
├── assets/
│   ├── css/        → style.css
│   └── images/     → all anime poster images
├── backend/
│   ├── db.php           → database connection
│   ├── login_handler.php → login logic
│   ├── register.php      → registration logic
│   └── logout.php        → session destroy
├── pages/
│   └── watch.html   → video player page
├── index.php        → homepage
└── login.php        → login & register page
```

## ⚙️ How to Run Locally
1. Install [XAMPP](https://www.apachefriends.org/)
2. Clone this repo into `C:/xampp/htdocs/otaku/`
3. Start Apache and MySQL in XAMPP
4. Open `http://localhost/phpmyadmin`
5. Create database `anime_stream` and run:
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
6. Open `http://localhost/otaku/login.php` and register

## 👨‍💻 Made by Rajdeep
