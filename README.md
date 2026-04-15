# Sports Safe Space Website

## Overview
Sports Safe Space is a website designed to advertise premium sports equipment. This is not an e-commerce site but a showcase of products and services. The site features a one-page scroll design with sections for Hero, Services, Products, About Us, and Contact Us.

## Features
- One-page scroll design
- Detailed services section with images
- Admin dashboard for product management
- Contact form with CSRF protection and database storage
- Responsive design and smooth scrolling

## Technology Stack
- **Front-end:** HTML, CSS, JavaScript
- **Back-end:** PHP 7.4+, MySQL 5.7+
- **Database:** MySQL
- **Server:** XAMPP (Apache, MariaDB)

## Installation
1. Import `sports_db.sql` into your MySQL server.
2. Update the database credentials in `includes/config.php`.
3. Place the project files in your web server's document root (e.g., `C:\xampp\htdocs\sports-safe-space`).
4. Ensure `mod_rewrite` is enabled.
5. Access the website at `http://localhost/sports-website2`.

## Admin Access
- **Login URL:** `http://localhost/sports-website2/admin/login.php`
- **Default Admin Credentials:**  
  Username: `admin`  
  Password: `Admin@1234` (hashed in the database)

## Usage
- **Public Page:** Browse products, services, and contact the team.
- **Admin Dashboard:** Log in to add/edit/delete products and view contact submissions.

## License
MIT License
