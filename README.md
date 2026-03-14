# Booking App

A web-based booking management system built with Laravel.  

---

## Features

- Create manage bookings
- Weekly booking view
- User management
- Prevent overlapping bookings per user
- RESTful API endpoints with authentication

## TODO List
- Client Login for the sake of time used seeder to generate clients


---

## Installation

git clone https://github.com/your-username/booking-app.git
cd booking-app

## Install PHP dependencies:

composer install

## Install JavaScript dependencies:

npm install
npm run dev

## Set up environment:

cp .env.example .env
php artisan key:generate

## Configure your database in .env and run migrations:

php artisan migrate

Run the development server:

php artisan serve

# Seed the database with sample data
php artisan db:seed

## Installed XAMPP/WAMP, make sure Apache + MySQL are running.

## Testing 

php artisan test