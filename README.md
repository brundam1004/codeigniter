# TECHNEWS – CodeIgniter 4 News Portal

A student web development project created as part of the Web Technologies coursework at Chanakya University.

## Project Overview

TechNews is a simple news portal built using CodeIgniter 4 and MySQL. Users can read, browse by category, and search for articles. Registered users can log in and view their profile, while admin users can manage news articles, categories, and users from the admin dashboard.

## Technologies Used

- HTML
- CSS
- Bootstrap
- PHP 8.2
- CodeIgniter 4.7.7
- MySQL
- XAMPP
- Visual Studio Code

## Main Features

### User Section
- News homepage
- Latest news and category pages (Technology, Cybersecurity, Artificial Intelligence, Science)
- Article reading page
- News search
- User registration
- User login and logout
- User profile

### Admin Section
- Admin dashboard
- Add news articles (with image upload)
- View articles
- Edit articles
- Delete articles
- Manage categories
- View and update user roles

## Installation (XAMPP / Windows)

1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Place the project folder inside:

   `C:\xampp\htdocs\CodeIgniter`

4. Open phpMyAdmin:

   `http://localhost/phpmyadmin/`

5. Create a database named `news_interface_ci4`.
6. Check `.env` (or copy `env` to `.env`) and set `database.default.database = news_interface_ci4`.
7. Open a terminal in `C:\xampp\htdocs\CodeIgniter` and run:

   ```bash
   php spark migrate
   php spark db:seed TechNewsSeeder
   ```

8. Open the project in your browser:

   `http://localhost/CodeIgniter/public/`

## Test Login Accounts

- **Admin:** `admin@technews.local` / `Admin@1234`
- **Editor:** `editor@technews.local` / `Editor@1234`
- **Reporter:** `reporter@technews.local` / `Reporter@1234`
- **Reader:** `reader@technews.local` / `Reader@1234`

## Project Structure

```text
CodeIgniter/
├── app/
│   ├── Config/
│   ├── Controllers/
│   ├── Database/
│   │   ├── Migrations/
│   │   └── Seeds/
│   ├── Filters/
│   ├── Models/
│   └── Views/
├── public/
│   ├── assets/
│   └── uploads/
├── .env
└── README.md
```

## Security Notes

- User passwords are stored using `password_hash()`.
- Admin pages are protected using CodeIgniter filters and user roles.
- CSRF protection is enabled for forms.
- `.env` is ignored in `.gitignore` so database credentials are not uploaded to GitHub.

## Author

**Brunda M**  
Chanakya University  
Web Technologies Coursework Project

## Project Status

The main website, registration, login, search, and article/category/user CRUD operations have been tested locally using XAMPP.
