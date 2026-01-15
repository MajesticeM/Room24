RoomFinders - Simple Room Listing Platform (MVP)

Overview

A minimal property-listing platform for township room/backyard/shared rentals built with plain PHP, MySQL, Bootstrap 5 and minimal JS.

Structure

/config
  db.php           # PDO database connection (edit credentials)
/admin
  login.php
  dashboard.php
/uploads             # uploaded images (writable)
index.php
listings.php
listing.php
add-listing.php
save-listing.php
approve-listing.php
schema.sql

Quick setup (XAMPP on Windows)

1. Copy project into XAMPP htdocs, for example:
   Place files in C:\xampp\htdocs\roomfinders

2. Create database:
   - Open phpMyAdmin or run the SQL in `schema.sql`.
   - Or from command line: mysql -u root -p < schema.sql

3. Configure DB credentials:
   - Edit `config/db.php` if your MySQL username/password differ.

4. Ensure `uploads/` is writable by PHP.

5. Open in browser:
   http://localhost/roomfinders/

Admin

- Login page: /admin/login.php
- Hardcoded credentials in `admin/login.php`:
  username: admin
  password: secret123

Notes & Security

- This is an MVP for local/dev use only. Do NOT use the hardcoded credentials in production.
- Input validation is minimal; improve validation and sanitization for production.
- Images are stored in /uploads with paths saved in DB. Consider scanning/processing images in production.
- Uses prepared statements (PDO) to avoid SQL injection.

Files changed/added

See repository structure above.

Next steps / Suggestions

- Add pagination and better search filters.
- Add email/phone verification for landlords.
- Add pagination and improved image handling (thumbnails).
- Replace hardcoded admin with a proper users table.

