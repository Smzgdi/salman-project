# Travel Planning and Booking Website

CE-231L Software Engineering Lab — Sir Syed University of Engineering & Technology.
A web-based travel planning and booking system built with **HTML, CSS, PHP, and MySQL** (XAMPP).

## Features
- User registration and login (passwords hashed with `password_hash`)
- Search destinations / browse travel packages
- View package details and book a trip (choose date + number of travelers)
- Manage bookings (view history, cancel)
- Admin panel: dashboard stats, add/edit/delete packages, update booking status

## Setup (XAMPP)

1. **Copy the project** into the XAMPP web root:
   - Windows: `C:\xampp\htdocs\travel-booking`
   - macOS: `/Applications/XAMPP/htdocs/travel-booking`
2. **Start Apache and MySQL** from the XAMPP control panel.
3. **Create the database**: open `http://localhost/phpmyadmin`, click *Import*, and import
   `sql/schema.sql`. This creates the `travel_booking` database with sample packages.
4. **Create the admin account**: visit `http://localhost/travel-booking/setup.php` once.
   It creates an admin login, then **delete `setup.php`**.
5. **Open the site**: `http://localhost/travel-booking/`

## Default Admin Login
- Email: `admin@travel.com`
- Password: `admin123`

(Created by `setup.php`. Change the password after first login in a real deployment.)

## Tech / Software Requirements
- XAMPP (Apache + MySQL + PHP 7.4+)
- A web browser (Chrome)
- VS Code / Sublime Text for editing

## Project Structure
```
travel-booking/
├── config/db.php           # MySQL connection
├── includes/               # auth helpers, shared header/footer
├── admin/                  # admin dashboard, package & booking management
├── assets/css/style.css    # styling
├── sql/schema.sql          # database schema + sample data
├── index.php               # home + destination search
├── packages.php            # browse / search packages
├── package.php             # package details + booking form
├── book.php                # booking handler
├── my_bookings.php         # user's bookings + cancel
├── register.php / login.php / logout.php
└── setup.php               # one-time admin seed (delete after running)
```
