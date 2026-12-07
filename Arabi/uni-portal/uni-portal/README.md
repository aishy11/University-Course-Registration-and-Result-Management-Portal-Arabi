# University Course Registration & Result Management System
Plain PHP (PDO) + MySQL.

## Your XAMPP setup (C: drive)
1. Make sure XAMPP is installed at `C:\xampp`.
2. Start **MySQL** in XAMPP Control Panel.
3. Double-click `start.bat` inside this project folder.
4. Open `http://localhost:8000`.

The launcher automatically uses the folder it is stored in. You do not need to run
`index.php` directly from VS Code.

## Database setup
The project now checks for the `uni_portal` database when it starts:
- If the database does not exist, it creates it and imports `database/schema.sql`
  automatically on the first page load.
- If the database already exists, it connects without re-importing or deleting data.

Default XAMPP database credentials in `config/db.php`:
- Host: `localhost`
- Database: `uni_portal`
- Username: `root`
- Password: blank

If you have set a MySQL root password, update `DB_PASS` in `config/db.php`.

## Demo logins
- Admin: `admin@uni.edu` / `admin123`
- Student: `student@uni.edu` / `student123`

## Features
- Student: register/login, browse courses, register/drop (seat limit enforced), view results + CGPA, profile, dark/light theme
- Admin: dashboard, course CRUD, student list, per-course result entry (auto grade + GPA)
- Security: prepared statements, password_hash, CSRF tokens, session regeneration, output escaping
## How to Run The Project
Click on start.bat file and in terminal type ".\start.bat" and press enter to run the website of the university portal.

