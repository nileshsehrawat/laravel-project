Weather Dashboard

A simple weather dashboard built with Laravel, PostgreSQL, React, and JWT authentication.

Tech Stack

Backend

- Laravel
- PHP
- PostgreSQL
- JWT Authentication
- Eloquent ORM

Frontend

- React 18
- React Router v6
- Axios
- Vite

Features

- User login with JWT authentication
- Protected API routes
- View weather for multiple locations
- Search locations by name
- Location CRUD APIs
- Weather APIs
- Logout
- Seeded database with sample locations and weather data

Project Structure

laravel-project/
├── backend/
│ ├── app/
│ ├── database/
│ ├── routes/
│ └── ...
│
└── frontend/
├── src/
├── public/
└── ...

Setup

Backend

cd backend
composer install
cp .env.example .env

Update the PostgreSQL database details in .env, then run:

php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
php artisan serve

The API will run at:

http://127.0.0.1:8000

The seeded login is:

Email: test@example.com
Password: password

Frontend

Open another terminal:

cd frontend
npm install
npm run dev

The frontend will normally be available at:

http://localhost:5173

API Endpoints

All endpoints except login require a JWT Bearer token.

POST /api/login
GET /api/locations
GET /api/locations/{id}
POST /api/locations
PUT /api/locations/{id}
DELETE /api/locations/{id}
GET /api/weather
GET /api/weather/{locationId}
POST /api/logout

After login, the returned token is sent with protected requests using:

Authorization: Bearer <token>

Database Seed Data

The project includes sample weather data for:

- Delhi
- Mumbai
- Bengaluru
- Chennai
- Kolkata

The seeder also creates the test user used for login.

Notes

The frontend is intentionally kept simple and focuses on the required functionality: authentication, location search, and displaying current weather information.
