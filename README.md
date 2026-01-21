# University Room Booking System by Arkadiusz Równicki for Erazmus project

A web-based application for managing university room reservations. The system allows students to view available rooms, make bookings, and prevents scheduling conflicts automatically.

##  Key Features
- **Room Listing:** View all university classrooms with details.
- **Conflict Prevention:** The system automatically blocks double bookings for the same time slot.
- **User Dashboard:** Manage your own bookings (view, edit, cancel).

##  Installation Steps

To run this project locally:

1. **Clone the repository** and enter the folder.

2. **Install Dependencies:**
   ```bash
   composer install
   npm install && npm run build
Database Setup:

Create a generic MySQL database named booking_db.

Copy the .env.example file to .env (or use the provided .env file [ the one i sent on Telegram ]).

Run the migrations and seeders to populate rooms:

Bash
php artisan key:generate
php artisan migrate:fresh --seed
Run the Server:

Bash
php artisan serve
 Test Credentials
To test the system immediately, you can use this pre-seeded account:

Email: test@example.com

Password: password

Note: You can also register a second account in Incognito mode to test the conflict logic.