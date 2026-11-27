# Laptop Inventory Management System

A web application for tracking company laptops: who has each laptop, when it was assigned, transferred, returned or sent for maintenance. Built with PHP, MySQL (PDO) and Bootstrap 5.

## Features

**Inventory**
- Add, edit and delete laptops, with front and back photos as proof
- Duplicate serial-number protection
- Summary cards: total, in use and free laptops

**Employees**
- Add, edit and delete employees, with duplicate Employee ID and email checks
- Summary cards: employees with and without a laptop

**Laptop lifecycle**
- **Assignments:** assign an available laptop to an active employee
- **Transfers:** move a laptop from one employee to another in one step, with a searchable history of every past and current holder
- **Returns:** return a laptop and make it available again
- **Maintenance:** send a laptop for maintenance and mark it completed, which makes it available again

**Dashboard**
- Live counts, a laptop status chart, recent laptops
- A list of laptops in maintenance (highlighted after 7 days)
- Auto-scrolling lists of unassigned laptops and employees

**Reports**
- Paginated laptop report
- One-click **Excel download** with 7 sheets: Summary, Laptops, Users, Assignments, Transfers, Returns and Maintenance

**Recycle Bin (administrators only)**
- Deleting a laptop or employee moves it to the Recycle Bin instead of erasing it
- Restore an item, or delete it permanently together with its history
- A laptop that is assigned or in maintenance, and an employee who holds a laptop, cannot be deleted

**Other**
- Activity log of important actions
- Light and dark theme toggle
- Toast notifications and confirmation dialogs

## Security
- Password hashing (`password_hash` / `password_verify`)
- Prepared statements for every database query
- CSRF tokens on all forms and delete actions
- Output escaping against XSS
- Role-based access: Administrator-only pages for employee management, settings and the Recycle Bin
- Login lockout for 5 minutes after 5 failed attempts
- Secure session cookies and automatic logout after 30 minutes of inactivity
- Database errors are logged, not shown to users

## Requirements
- [XAMPP](https://www.apachefriends.org/) (Apache, MySQL/MariaDB, PHP 8 or newer)
- A web browser

## Setup

1. **Copy the project** to `C:\xampp\htdocs\laptop_inventory`.
2. **Start Apache and MySQL** in the XAMPP Control Panel.
3. **Create the database:** open `http://localhost/phpmyadmin`, click **New**, name it `laptop_inventory_db`, and click Create.
4. **Import the data:** select the new database, click **Import**, choose `database/laptop_inventory_db.sql`, and click **Go**.
5. **Check the database settings** in `config/database.php`. The XAMPP defaults (user `root`, empty password) work as they are.
6. **Make sure the photo folder exists:** `assets/uploads/laptops/`.
7. **Open the app:** `http://localhost/laptop_inventory/`

### Creating an administrator account
Log-in accounts live in the `admins` table. Generate a password hash, then insert a row:

```
C:\xampp\php\php.exe -r "echo password_hash('YourPassword', PASSWORD_DEFAULT);"
```

```sql
INSERT INTO admins (username, password, full_name, email, role, status)
VALUES ('admin', 'PASTE_THE_HASH_HERE', 'System Administrator', 'admin@example.com', 'Administrator', 'Active');
```

## Project structure
```
laptop_inventory/
├── config/       database connection and session settings
├── includes/     shared parts: sidebar, navbar, header, login check, CSRF helper
├── pages/        all application pages (dashboard, laptops, users, assignments, ...)
├── assets/       CSS, JavaScript, images and uploaded laptop photos
├── database/     SQL export for setting up the database
├── login.php     login page
├── logout.php    logout
└── index.php     entry point (redirects to the dashboard or login)
```

## Known limitations
- The Settings page stores system settings but they do not yet change how other pages behave.
- Passwords can only be changed directly in the database (there is no in-app password change yet).