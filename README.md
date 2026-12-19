# PeakGlide - Gondola Ride Booking System

A PHP/MySQL web application for booking gondola rides, built as a team internship project. Customers can browse the site, log in and book rides. Admins can log in to view bookings and contact enquiries.

## My Contribution

This was a two-person project.

**My work:**
- Front-end pages and styling: home, About, Contact, booking, customer login and admin login pages (HTML/CSS/JavaScript)
- Adapting and integrating the PHP code shared by my teammate so the front-end pages work with the booking and login features

**Teammate's work:**
- Database design and SQL
- The admin dashboard, bookings and enquiries pages
- The original backend PHP code that I adapted for the front-end

## Features

- Customer login and booking flow
- Ticket booking with a date availability check
- Booking confirmation page
- Booking history for logged-in customers
- Contact form that saves enquiries to the database
- Admin login, dashboard, bookings page and enquiries page (with date filters)

## Technologies Used

- PHP
- MySQL / MariaDB
- HTML, CSS, JavaScript
- XAMPP (Apache + MySQL) for local development

## Project Structure

```
PeakGlide/
|-- database/
|   |-- peakglide_schema.sql      # Database structure only (no data)
|-- PeakGlide.php                 # Public home page
|-- about.php, contact.php        # Public pages
|-- booktickets.php               # Public booking page
|-- booking_success.php           # Booking confirmation
|-- alen_login.php                # Customer login
|-- afterlogin.php                # Logged-in home page
|-- about2.php, contact2.php      # Logged-in versions of About and Contact
|-- booktickets2.php              # Logged-in booking page
|-- booking_success2.php          # Logged-in booking confirmation
|-- bookinghistory.php            # Customer booking history
|-- get_availability.php          # Checks available dates for booking
|-- logout.php                    # Ends the session
|-- admin_login.php               # Admin login
|-- admin_dashboard.php           # Admin dashboard
|-- admin_bookingsdashboard.php   # Admin: manage bookings
|-- enquiries.php                 # Admin: view contact enquiries
|-- PeakGlide.css                 # Shared stylesheet
|-- script.js                     # Small form-toggle helper
|-- *.jpg / *.png / *.webp / *.avif   # Site images
```

## Local Setup

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Copy this project folder into XAMPP's `htdocs` folder, e.g. `C:\xampp\htdocs\PeakGlide`.
3. Set up the database (see below).
4. Open `http://localhost/PeakGlide/PeakGlide.php` in your browser.

## Database Setup

1. Open `http://localhost/phpmyadmin`.
2. Click **Import**, choose `database/peakglide_schema.sql` and click **Import**. This creates a database named `pr` with four tables: `admins`, `bookings`, `enquiry` and `users`.
3. The file contains the table structure only, with no records. To use the admin pages, add a test admin record to the `admins` table in phpMyAdmin.

The PHP files connect to MySQL on `localhost` using XAMPP's default login (user `root`, empty password) and the database name `pr`.

## Known Limitations

- Built for local development only. It is not ready for production use.
- Database connection settings are written directly in several PHP files instead of one shared config file.
- Passwords appear to be stored and compared as plain text, with no hashing.
- Some pages exist in two versions (for example `about.php` and `about2.php`) for logged-out and logged-in users.
- No sample data is included.
