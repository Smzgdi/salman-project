# How to Run the Project — Step by Step

A complete walkthrough for running the Travel Planning and Booking Website on your own computer using XAMPP. Follow these in order.

---

## 1. Install XAMPP

1. Download XAMPP from https://www.apachefriends.org (choose your OS).
2. Install it with default settings.
   - Windows: installs to `C:\xampp`
   - macOS: installs to `/Applications/XAMPP`

XAMPP gives you three things this project needs: **Apache** (the web server that runs PHP), **MySQL** (the database), and **phpMyAdmin** (a web page to manage the database).

---

## 2. Put the project in the right folder

The project **must** live inside XAMPP's web root, in a folder called `htdocs`.

- Windows: copy the `travel-booking` folder into `C:\xampp\htdocs\`
  → final path: `C:\xampp\htdocs\travel-booking`
- macOS: copy it into `/Applications/XAMPP/htdocs/`
  → final path: `/Applications/XAMPP/htdocs/travel-booking`

> If the folder is anywhere else (like Downloads or Desktop), the website will **not** open in the browser. It has to be inside `htdocs`.

---

## 3. Start Apache and MySQL

1. Open the **XAMPP Control Panel**.
2. Click **Start** next to **Apache**.
3. Click **Start** next to **MySQL**.

Both should turn green. If a port error appears for Apache, close Skype/other apps using port 80, or change the Apache port in XAMPP settings.

---

## 4. Create the database

1. Open a browser and go to: `http://localhost/phpmyadmin`
2. Click the **Import** tab at the top.
3. Click **Choose File** and select `travel-booking/sql/schema.sql`.
4. Scroll down and click **Import** (or **Go**).

You should see a green success message. This creates a database called `travel_booking` with the tables (`users`, `packages`, `bookings`) and 4 sample travel packages.

---

## 5. Create the admin account

1. In the browser, go to: `http://localhost/travel-booking/setup.php`
2. It will say the admin account was created and show the login details.
3. **Delete the file `setup.php`** from the project folder (it's only needed once, and leaving it is a security risk).

---

## 6. Open the website

Go to: `http://localhost/travel-booking/`

The home page should load with the blue banner and featured packages. 🎉

---

## Logins to test with

**Admin** (manage packages and bookings):
- Email: `admin@travel.com`
- Password: `admin123`

**Customer:** click **Sign Up** on the site and create your own account.

---

## Quick test checklist (do this before the viva)

1. ✅ Home page opens and shows packages.
2. ✅ Click a package → **View Details** opens.
3. ✅ Sign up a new user → log in.
4. ✅ Book a package (pick a date + travelers) → it appears in **My Bookings**.
5. ✅ Cancel a booking → status changes to "cancelled".
6. ✅ Log in as admin → dashboard shows numbers.
7. ✅ Admin → add a new package → it appears on the site.
8. ✅ Admin → Bookings → change a booking's status.

---

## Common problems and fixes

| Problem | Fix |
|---|---|
| "Database connection failed" | MySQL isn't started in XAMPP, or `schema.sql` wasn't imported. |
| Page shows raw PHP code | Apache isn't running, or you opened the file directly instead of via `http://localhost/...`. |
| "404 Not Found" | The folder isn't inside `htdocs`, or the URL is misspelled. |
| Images don't load | Sample images load from the internet — connect to Wi-Fi, or upload your own. |
| Can't log in as admin | You skipped step 5 (`setup.php`). Re-add the file, run it, delete it again. |
