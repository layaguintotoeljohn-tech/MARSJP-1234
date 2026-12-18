JPP PORTFOLIO SYSTEM (HTML + CSS + JAVASCRIPT + PHP + MYSQL)

FEATURES
- Public portfolio: Home, About Me, Project Work, Contact Me, Resume
- PHP admin login and dashboard
- Add and delete portfolio projects (with image and MP4 video uploads)
- View contact form messages
- Edit profile/about details and upload a PDF resume
- Responsive layout with animated visual theme
- JavaScript form validation, active navigation, and project image preview

REQUIREMENTS
- PHP 8.0+ (PDO MySQL enabled)
- MySQL or MariaDB
- XAMPP / WAMP / Laragon

INSTALLATION (XAMPP)
1. Extract the folder "jpp_portfolio_system" into C:\xampp\htdocs\
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin: http://localhost/phpmyadmin
4. Import database.sql.
5. Open config.php and set your database username/password if needed.
6. Visit http://localhost/jpp_portfolio_system/setup_admin.php ONCE.
7. Admin login: http://localhost/jpp_portfolio_system/admin/login.php
   Default username: admin
   Default password: ChangeMe123!
8. IMPORTANT: Delete setup_admin.php after creating the admin account.
9. Log in and open Settings to edit your name, headline, About Me, contact details,
   and upload your resume PDF. Open Projects to add your work.

SECURITY NOTES
- Change the default admin password before putting this online.
- Use HTTPS on a live server.
- Do not leave setup_admin.php on the live website.
- Uploads are limited by extension and file size; configure server upload limits as needed.
- Project videos may be MP4 files up to 50MB; images are limited to 5MB.
- This starter project does not include password reset or admin user management.

CUSTOMIZATION
- Main styling: assets/css/style.css
- Database settings: config.php
- Uploaded project images, MP4 videos, resume PDFs, and the resume preview: assets/uploads/
