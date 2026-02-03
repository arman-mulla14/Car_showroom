# Ishwarpur Car Showroom

College project – Car Showroom Management (PHP, MySQL, HTML/CSS/JS).

## Setup

1. **Database**
   - Create MySQL database and import: `database/ishwarpur.sql`
   - Or run in MySQL: `source database/ishwarpur.sql`

2. **Config**
   - Edit `config/db.php` – set `$db_host`, `$db_name`, `$db_user`, `$db_pass` for your MySQL.

3. **Admin user**
   - Open in browser: `http://localhost/Car_showroom/setup.php`
   - Creates admin: **username** `admin`, **password** `admin123`
   - Then use Login.

4. **Run**
   - Point browser to project folder (e.g. `http://localhost/Car_showroom/`)
   - Login as admin or register as user.

## Features

- **Login:** Admin / User, sessions, password hashing
- **Admin:** Dashboard, Add/Edit/Delete cars, image upload, Bookings, Invoices, Reports, Users list
- **User:** View cars, Book car, Pay advance, My Bookings, View/Download invoice
- **Invoice:** View, Print, Download (HTML – use browser “Print to PDF” if needed)
- **Reports:** Summary table, Download as CSV (Excel) or HTML

## Folders

- `config/` – db.php, auth.php  
- `admin/` – dashboard, cars, bookings, invoices, reports, users  
- `user/` – home, car list, book, payment, my bookings  
- `assets/css/`, `assets/js/`, `images/cars/`  
- `database/` – ishwarpur.sql  
- `includes/` – invoice_data.php  

## Default login

- **Admin:** admin / admin123 (after running `setup.php`)
