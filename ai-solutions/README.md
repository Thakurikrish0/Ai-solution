# AI Solutions Website — Setup & Documentation

A complete PHP + MySQL website for AI-Solutions company.
Built with HTML5, CSS3, JavaScript, Bootstrap 5, PHP, and MySQL.
Designed for XAMPP localhost environment.

---

## Project Folder Structure

```
ai-solutions/
│
├── index.php              ← Home Page
├── about.php              ← About Page
├── services.php           ← Services Page
├── events.php             ← Events Page (with registration form)
├── testimonials.php       ← Testimonials Page
├── contact.php            ← Contact Page (with contact form)
├── database.sql           ← SQL file to create the database and tables
│
├── css/
│   └── style.css          ← Main custom stylesheet
│
├── js/
│   └── main.js            ← JavaScript (counters, validation, effects)
│
├── images/                ← Put your images here
│
├── includes/
│   ├── db.php             ← Database connection file
│   ├── header.php         ← Reusable top header + navbar
│   └── footer.php         ← Reusable footer
│
└── admin/
    ├── login.php          ← Admin Login Page
    ├── dashboard.php      ← Admin Dashboard (Inquiries + Events)
    └── logout.php         ← Session logout
```

---

## Step-by-Step Setup Instructions (XAMPP)

### Step 1 — Install XAMPP

1. Download XAMPP from: https://www.apachefriends.org
2. Install it (default path: `C:\xampp` on Windows)
3. Open XAMPP Control Panel
4. Start **Apache** (web server)
5. Start **MySQL** (database)

---

### Step 2 — Copy Project Files

1. Copy the entire `ai-solutions` folder to:
   ```
   C:\xampp\htdocs\ai-solutions\
   ```
   (On Mac: `/Applications/XAMPP/htdocs/ai-solutions/`)

---

### Step 3 — Create the Database

1. Open your browser and go to:
   ```
   http://localhost/phpmyadmin
   ```
2. Click **"New"** in the left sidebar
3. Create a database named: `ai_solutions_db`
4. Click on the new database
5. Click the **"SQL"** tab at the top
6. Open `database.sql` from the project folder
7. Copy ALL the SQL code and paste it into the SQL tab
8. Click **"Go"** to run it

This will create 3 tables:
- `contact_inquiries` — stores contact form data
- `event_registrations` — stores event registration data
- `admin_users` — stores admin login (default admin inserted)

---

### Step 4 — Configure Database Connection

Open `includes/db.php` and verify these settings match your XAMPP:

```php
define('DB_HOST', 'localhost');       // Don't change this
define('DB_USER', 'root');            // XAMPP default username
define('DB_PASS', '');                // XAMPP default = empty password
define('DB_NAME', 'ai_solutions_db'); // Must match what you created
```

If you set a MySQL password in XAMPP, update `DB_PASS` here.

---

### Step 5 — Open the Website

Open your browser and go to:
```
http://localhost/ai-solutions/
```

All pages:
- Home:          http://localhost/ai-solutions/index.php
- About:         http://localhost/ai-solutions/about.php
- Services:      http://localhost/ai-solutions/services.php
- Events:        http://localhost/ai-solutions/events.php
- Testimonials:  http://localhost/ai-solutions/testimonials.php
- Contact:       http://localhost/ai-solutions/contact.php
- Admin Login:   http://localhost/ai-solutions/admin/login.php

---

### Step 6 — Admin Login

Default credentials (created by the SQL file):

- **Username:** `admin`
- **Password:** `password`

> **IMPORTANT:** Change these credentials after setup!
> Update the password in phpMyAdmin using PHP's `password_hash()`:
> `UPDATE admin_users SET password = 'your_new_hash' WHERE username = 'admin';`

---

## How the Admin Password Hash Works

The `database.sql` inserts a bcrypt-hashed password for `admin`.
The default password is **`password`**.

To create a new password hash, run this PHP snippet once:
```php
echo password_hash('your_new_password', PASSWORD_DEFAULT);
```
Then update the `admin_users` table with the new hash.

---

## Features Summary

| Feature                    | Technology Used        |
|---------------------------|------------------------|
| Responsive layout          | Bootstrap 5            |
| Custom styling             | CSS3 + CSS Variables   |
| Animations (counters)      | Vanilla JavaScript     |
| Form validation            | JS + PHP server-side   |
| Database connectivity      | PHP MySQLi             |
| SQL injection prevention   | Prepared Statements    |
| Admin authentication       | PHP Sessions + bcrypt  |
| Reusable components        | PHP include()          |
| Icons                      | Bootstrap Icons        |
| Fonts                      | Google Fonts (Syne)    |

---

## Troubleshooting

**Page shows blank / PHP code visible:**
- Make sure Apache is running in XAMPP
- File must be in `htdocs/ai-solutions/`
- Access via `http://localhost/...` not by opening the file directly

**Database connection error:**
- Make sure MySQL is running in XAMPP
- Check `includes/db.php` settings
- Make sure you ran the `database.sql` file

**Admin login not working:**
- Make sure you ran the full `database.sql` (it inserts the admin row)
- Default password is literally `password`

**Forms not saving data:**
- Check that MySQL is running
- Check that all 3 tables were created by the SQL file
- Check for PHP errors by enabling error display in XAMPP

---

## Technologies Used

- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5.3
- **Backend:** PHP 8.x
- **Database:** MySQL (via XAMPP)
- **Icons:** Bootstrap Icons
- **Fonts:** Google Fonts (Syne + DM Sans)

---

*Built for university assignment — AI Solutions Company Website*
