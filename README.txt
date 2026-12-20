========================================================================
PAWFECT PET SUPPLIES — LOCAL SETUP & DATABASE INSTRUCTIONS
========================================================================

1. PREREQUISITES
----------------
- Install XAMPP (or any local Apache + PHP + MySQL stack).
- Place the entire project folder (including all HTML, PHP, CSS, JS,
  the "images/" folder, and "pet_booking_db.sql") inside your XAMPP
  web root directory:
    C:\xampp\htdocs\<your-folder-name>\
  (If you use a different folder name, adjust the localhost URL below.)

2. IMPORT THE MYSQL DATABASE
----------------------------
1. Open the XAMPP Control Panel and start both "Apache" and "MySQL".
2. Open your browser and go to phpMyAdmin:
     http://localhost/phpmyadmin
3. Click "New" in the left sidebar (or go to the "Databases" tab),
   create a new database named:
     pet_booking_db
4. Click on "pet_booking_db" in the left sidebar to select it.
5. Click the "Import" tab at the top, click "Choose File", and select:
     pet_booking_db.sql
6. Click "Import" (or "Go") at the bottom to load all tables and sample data.

3. CONFIGURE THE DATABASE CONNECTION
------------------------------------
The database connection settings are stored in "db.php" with default
XAMPP credentials:
  - Host:     localhost
  - Username: root
  - Password: (empty)
  - Database: pet_booking_db

If your local MySQL server uses a different username, password, or
database name, open "db.php" in a text editor and update $host, $user,
$pass, and $db accordingly.

4. RUN THE WEBSITE LOCALLY
--------------------------
Open your browser and visit:
  http://localhost/<your-folder-name>/index.html

Main pages:
  - Home:                index.html
  - About Us:            about.html
  - Products & Services: products.html  (live catalog + pricelist.php)
  - Contact & Booking:   contact.html
  - Login / Register:    login.php / register.php

5. TEST ACCOUNTS & CRUD TESTING GUIDE
-------------------------------------
A. Admin Account (Full CRUD on Orders, Bookings & Products Catalog)
   - Email:    admin@pawfect.com
   - Password: admin123
   - After logging in, you are redirected to "manage_bookings.php":
     * Create: Click "+ Add Product / Service" to add a new catalog item
               with an uploaded image.
     * Read:   View all customer orders, service bookings, and products.
     * Update: Click "Edit" on any order, booking, or catalog item.
     * Delete: Click "Delete" on any record (with confirmation prompt).

B. Customer Account (Create & Read Orders/Bookings)
   - Register a new account via "register.php" (or use a sample user
     account from the database) and log in via "login.php".
   - Place product orders on "products.html", submit service bookings on
     "contact.html", and view your history on "my_bookings.php".
========================================================================