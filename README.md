# DIU Routine Master

A professional routine management system built with PHP, MySQL, and TailwindCSS. Admins can manage teachers, courses, rooms, sections, time slots, and schedules with server-side conflict checking. Students and teachers can view routines publicly and print them.

## Features
- Public routines by section or teacher
- Printable routine tables
- Admin dashboard with CRUD for core resources
- Schedule conflict validation (room and teacher)
- MVC-style structure with prepared statements (PDO)

## Requirements
- PHP 8+
- MySQL 5.7+ or MariaDB 10+
- Apache (XAMPP/WAMP/LAMP) or PHP built-in server

## Setup (XAMPP/WAMP)
1. Copy the project into your web root (for XAMPP: `htdocs/routineMaster`).
2. Create a database and import the schema:
   - Open phpMyAdmin and create a database named `routine_db`.
   - Import `database.sql` from the project root.
3. Update database credentials in `config/db.php` if needed.
4. Ensure Apache rewrite is enabled (the project uses `public/.htaccess`).
5. Visit the app in your browser:
   - `http://localhost/diu-routine-master/public`

## Admin Login
- URL: `/admin/login`
- Username: `admin`
- Password: `password`

You can change the admin credentials directly in the `admins` table.

## Project Structure
```
public/             # Front controller + assets
app/
  controllers/      # Controllers
  models/           # Database models
  views/            # View templates
config/             # DB config
routes/             # Route map
```

## Notes
- The schedule form checks conflicts for room and teacher on the server.
- Email notifications are stubbed via `sendTeacherNotification()` for future work.

## Optional: PHP Built-in Server
From the project root:
```
php -S localhost:8000 -t public
```
Then open `http://localhost:8000`.

