Student Portal Project
======================

Setup Instructions:
1. Place the `student_portal` folder inside your web server root (e.g., `htdocs` in XAMPP or `www` in WAMP/Laragon).
2. Open phpMyAdmin or MySQL CLI and import `database/student_portal.sql`.
3. Update database credentials in `config/database.php` if your MySQL username/password differs from root / empty password.
4. Ensure the `uploads/` directory is writable by the web server.
5. Visit `http://localhost/student_portal/index.php` in your browser.
