# Tide & Palm — Coastal Villa & Room Booking System (Mirissa)

## Project Overview
A dynamic web-based coastal villa and room booking system built with HTML5, CSS3, Bootstrap 5, JavaScript, PHP (PDO), and MySQL. Guests can explore the villa, search available rooms by date, guest count, room type, and price, calculate booking costs dynamically, and manage reservations. Administrators can manage room inventory and pricing, view dashboard statistics, and confirm or cancel bookings while preventing overlapping confirmed reservations.

## Implemented Features
- **Responsive Luxury Interface**: Custom coastal aesthetic with Bootstrap 5 grid and CSS media queries for mobile, tablet, and desktop.
- **Client-Side Interactivity (JavaScript)**: Date range validation, interactive guest stepper, and real-time night & LKR cost calculation.
- **Guest Authentication**: Secure registration and login using PHP `password_hash()`, `password_verify()`, and session management.
- **Availability Search & Filters**: Filters rooms by check-in/check-out overlap against `Confirmed` bookings, occupancy, room type, and maximum price.
- **My Bookings Page**: Allows registered guests to track reservation statuses (`Pending`, `Confirmed`, `Cancelled`) and cancel pending bookings.
- **Administrator Panel**: Revenue and booking statistics dashboard, room CRUD operations (add, update price, activate/deactivate), and booking management with double-booking prevention.

## Software Requirements
- XAMPP / WAMP (Apache 2.4+, PHP 8.0+, MySQL 8.0 / MariaDB 10.4+)
- Modern web browser (Chrome, Edge, Firefox)

## Installation & Configuration
1. Place the `coastel_villa` folder inside `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, create a database named `coastal_villa_db`, and import `db_structure.sql`.
4. Verify credentials in `config/db.php` (`host: localhost`, `dbname: coastal_villa_db`, `user: root`, `password: ""`).
5. Open `http://localhost/coastel_villa/index.php` in your browser.

## Sample Login Credentials
- **Administrator:** `admin@mirissavilla.lk` | **Password:** `password123`
- **Guest:** `kasun@example.com` | **Password:** `password123`

## AI Declaration
Generative AI tools were used to assist with UI styling refinements, SQL date-overlap query logic, and debugging. All code was reviewed, tested, and understood by the student.
