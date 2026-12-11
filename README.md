# TechNews Portal (CodeIgniter 4 & MySQL)

Web Technologies Coursework Project — Chanakya University.

## About the Project

TechNews is a dynamic news management system built with **CodeIgniter 4** (MVC) and **MySQL**. Visitors can browse published articles, filter by category, and search by keyword, registered users can log in to manage their profile, and authorized staff can create, edit, and delete articles, categories, and user roles.

## Tech Stack

- CodeIgniter 4.7.7 (PHP 8.2)
- MySQL
- HTML & CSS
- Bootstrap
- XAMPP (Apache & MySQL)

## Features

- **Public Pages:** Homepage, latest news, category filters (`Technology`, `Cybersecurity`, `Artificial Intelligence`, `Science`), article view, and search.
- **User Accounts:** Registration with password hashing, session login/logout, and profile page.
- **Admin Panel (`/admin`):** Protected dashboard for article CRUD (with image upload), category CRUD, and user role management.

## How to Run Locally (XAMPP)

1. Start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Place the project folder at `C:\xampp\htdocs\CodeIgniter`.
3. Run `composer install` if `vendor/` is not present, and copy `env` to `.env`.
4. Open `http://localhost/phpmyadmin/` and create a database named `news_interface_ci4`.
5. Run migrations and seeders inside `C:\xampp\htdocs\CodeIgniter`:
   ```bash
   php spark migrate
   php spark db:seed TechNewsSeeder
   ```
6. Open `http://localhost/CodeIgniter/public/` in your browser.

## Test Login Accounts

- **Admin:** `admin@technews.local` / `Admin@1234`
- **Editor:** `editor@technews.local` / `Editor@1234`
- **Reporter:** `reporter@technews.local` / `Reporter@1234`
- **Reader:** `reader@technews.local` / `Reader@1234`

## Folder Layout

- `app/Config/` — Routes, database, and filter configuration
- `app/Controllers/` — `NewsController.php` (public, auth, profile, and admin CRUD)
- `app/Models/` — `NewsModel.php`
- `app/Views/` — `app.php`
- `app/Filters/` — `AuthFilter.php`
- `app/Database/` — `CreateTables.php` migration and `TechNewsSeeder.php`
- `public/` — `index.php`, `assets/`, and `uploads/`

## Author

**Brunda M**  
Chanakya University  
Web Technologies Coursework
