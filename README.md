# Rihla Atlas — Travel Discovery and Trip Planning Platform

A full-stack travel discovery and itinerary planning web platform built with PHP and MySQL, featuring curated destinations, travel guides, trip booking workflows, traveler accounts, and an administration panel.

## Live Demo

https://eman-pro.alwaysdata.net/rihla-atlas/

## Key Features and Pages

- index.php: Destination showcase landing page with featured trips, travel highlights, and quick search or navigation.
- destinations.php / trips.php: Directory of travel destinations and itineraries with category or region filtering.
- booking.php and my-trips.php: Trip reservation booking and traveler itinerary management backed by MySQL.
- login.php: Traveler account portal with a ready-to-use demo account.
- admin/login.php: Private administration panel for managing destinations, trip packages, and bookings.

## Local Setup (XAMPP)

1. Move the rihla-atlas folder into C:\xampp\htdocs\rihla-atlas.
2. Start Apache and MySQL in XAMPP.
3. Open http://localhost/rihla-atlas/ in your browser.
4. Import the project database file in phpMyAdmin if tables are not created automatically.

### Demo Credentials

- Demo Traveler Account: Use the demo login option on the sign-in page or sign in with traveler@rihla-atlas.io / demo1234.
- Admin Panel: Open http://localhost/rihla-atlas/admin/login.php and sign in with admin / admin123.

## Deployment on AlwaysData

- Live URL: https://eman-pro.alwaysdata.net/rihla-atlas/
- Upload the project files to the web directory and configure the MySQL host, database name, username, and password in the project configuration file.
