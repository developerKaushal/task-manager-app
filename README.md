# Task Manager App (Laravel + React)

A full-stack task management system built using Laravel 11 (REST API) and React 19.

## Features
- JWT Authentication (Login, Register)
- Create, Update, Delete Tasks
- Mark as Completed / Pending
- Search + Pagination
- Protected Routes (React)
- Fully responsive UI

## Tech Stack
Backend: Laravel 11, MySQL, JWT
Frontend: React 19, Axios, TailwindCSS

## How to Run
cd backend
composer install
php artisan migrate --seed
php artisan serve

cd frontend
npm install
npm run dev
