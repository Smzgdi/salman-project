# Viva Preparation Guide

Everything you need to confidently answer questions about the **Travel Planning and Booking Website**. Read the "Project in one minute" section first, then the Q&A.

---

## Project in one minute (memorize this)

> "Our project is a **Travel Planning and Booking Website**. Users can register, log in, search destinations, view travel packages, and book trips by choosing a date and number of travelers. They can see and cancel their bookings. There's also an **admin panel** where the admin manages packages and updates booking statuses. We built it with **HTML and CSS** for the front end, **PHP** for the back-end logic, and **MySQL** as the database, running on a **XAMPP** server."

**Tech stack:** HTML, CSS, PHP, MySQL · **Server:** XAMPP (Apache + MySQL)

---

## How the project works (the flow)

1. A user opens the site and **registers** an account → their details are saved in the `users` table (password is **hashed**, not stored as plain text).
2. The user **logs in** → PHP checks the password and starts a **session** to remember they're logged in.
3. The user **searches/browses packages** → PHP fetches them from the `packages` table and displays them.
4. The user opens a package and **books it** → a row is inserted into the `bookings` table with the date, number of travelers, and total price.
5. The user can view all their bookings in **My Bookings** and **cancel** any of them.
6. The **admin** logs in and gets a dashboard. The admin can **add/edit/delete packages** and **change a booking's status** (pending → confirmed → cancelled).

---

## Database design (know these 3 tables)

**users** — everyone who has an account
- `id`, `name`, `email`, `password` (hashed), `role` (`user` or `admin`), `created_at`

**packages** — the travel packages on offer
- `id`, `title`, `destination`, `description`, `price`, `duration_days`, `image_url`, `created_at`

**bookings** — each trip a user books
- `id`, `user_id`, `package_id`, `travel_date`, `travelers`, `total_price`, `status`, `created_at`

**Relationships:**
- One user can have many bookings (**one-to-many**).
- One package can be in many bookings (**one-to-many**).
- `bookings` connects to `users` and `packages` using **foreign keys** (`user_id`, `package_id`).

---

## Likely viva questions and answers

### About the project
**Q: What is your project about?**
A: It's a travel planning and booking website where users can search destinations, view travel packages, and book trips online. It also has an admin panel to manage packages and bookings.

**Q: Why did you choose this project?**
A: Travel booking is a common real-world problem and a good fit for a database-driven web app — it covers user accounts, searching, and transactions, which let us practice all the core concepts.

**Q: Who are the users of the system?**
A: Two types — **customers**, who register and book trips, and the **admin**, who manages packages and bookings.

### About the technology
**Q: What technologies did you use and why?**
A: HTML and CSS for the front-end (structure and styling), PHP for the back-end (handling logic and talking to the database), and MySQL for storing data. We used XAMPP because it bundles Apache, PHP, and MySQL together so it's easy to run locally.

**Q: What is XAMPP?**
A: A free software package that installs the Apache web server, MySQL database, and PHP in one go, so we can run and test a PHP website on our own computer.

**Q: What is the difference between front-end and back-end here?**
A: Front-end is what the user sees — the HTML pages styled with CSS. Back-end is the PHP code that processes logins, bookings, and reads/writes the MySQL database.

**Q: Is PHP a front-end or back-end language?**
A: Back-end (server-side). It runs on the server and sends finished HTML to the browser.

**Q: What database did you use? Why MySQL?**
A: MySQL. It's free, reliable, works perfectly with PHP, and comes with XAMPP. We use phpMyAdmin to manage it.

### About the database
**Q: How many tables are there and what are they?**
A: Three — `users`, `packages`, and `bookings`.

**Q: What is a primary key?**
A: A column that uniquely identifies each row. Every table has an `id` as its primary key.

**Q: What is a foreign key? Where did you use it?**
A: A column that links one table to another. In `bookings`, `user_id` links to the `users` table and `package_id` links to the `packages` table.

**Q: What is the relationship between users and bookings?**
A: One-to-many — one user can make many bookings, but each booking belongs to one user.

**Q: How is the total price calculated?**
A: Package price × number of travelers. We calculate it in PHP on the server, not in the browser, so it can't be tampered with.

### About security
**Q: How do you store passwords?**
A: We never store plain text. We hash them using PHP's `password_hash()` function, and verify logins with `password_verify()`.

**Q: How do you protect against SQL injection?**
A: We use **prepared statements** with bound parameters everywhere, so user input can't be executed as SQL.

**Q: How do you keep a user logged in?**
A: PHP **sessions**. After a successful login we store the user's id, name, and role in `$_SESSION`, and check it on protected pages.

**Q: How do you stop a normal user from accessing the admin panel?**
A: Each user has a `role`. Admin pages call a `require_admin()` check that redirects anyone who isn't an admin.

**Q: What is XSS and did you handle it?**
A: Cross-site scripting — when malicious code is injected through input. We escape all output with `htmlspecialchars()` (our `e()` helper) so it displays as text, not code.

### About features / workflow
**Q: Walk me through booking a trip.**
A: Log in → open a package → choose a travel date and number of travelers → click Book Now → PHP saves it to the `bookings` table → it shows up in My Bookings with status "pending".

**Q: What can the admin do?**
A: See dashboard stats (customers, packages, bookings, revenue), add/edit/delete travel packages, and change the status of any booking.

**Q: What are the booking statuses?**
A: Pending, confirmed, and cancelled. New bookings start as pending; the admin can confirm them, and users or admins can cancel.

**Q: How does search work?**
A: The user types a destination or keyword. PHP runs a query using `LIKE` to match the title or destination and shows the matching packages.

### About scope / improvements
**Q: What is the scope of the project?**
A: Online travel planning and booking — registering, searching destinations, viewing packages, and managing bookings.

**Q: What future enhancements are possible?**
A: Online payment integration, hotel and transport booking, travel recommendations, email notifications, reviews and ratings, an image gallery, and package filters.

**Q: What was the hardest part?**
A: (Pick one honestly) — e.g. designing the database relationships, or handling the booking logic so the price is calculated correctly and bookings link to the right user.

**Q: Did you work as a team? Who did what?**
A: Yes, four members — Salman, Faizan, Saad, and Aman. (Be ready to say roughly who handled front-end, back-end, database, and testing.)

---

## Words you should be able to define quickly

- **Front-end / Back-end** — what the user sees vs. server-side logic.
- **Database** — organized storage of data, made of tables.
- **Table / Row / Column** — a table holds records (rows); each has fields (columns).
- **Primary key** — unique id for each row.
- **Foreign key** — a column linking to another table.
- **Query** — a command to read/write the database (SQL).
- **Session** — server-side memory that keeps a user logged in.
- **Hashing** — one-way scrambling of passwords for security.
- **Prepared statement** — a safe way to run SQL with user input.
- **CRUD** — Create, Read, Update, Delete (what the admin does to packages).

---

## Tips for the viva

1. **Have it running before you start** — open the site, phpMyAdmin, and the code editor in tabs.
2. **Demo confidently**: register → book → show My Bookings → log in as admin → add a package.
3. If asked something you don't know, say what you *do* know and how you'd find out — don't freeze.
4. Know **your** part deeply, and have a basic answer for the whole project.
5. Keep answers short and clear; the examiner can ask follow-ups.
