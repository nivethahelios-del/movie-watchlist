# Movie Watchlist

A Laravel web app where users can search TV shows, save them to a personal
watchlist, mark them as watched and rate them.

## Features
- User register / login
- Search shows using the TVMaze API
- Add shows to watchlist
- Mark as watched
- Star rating (1 to 5)
- Remove from watchlist

## Tech Stack
- Laravel, PHP
- MySQL
- Blade, CSS
- TVMaze API

## Setup
1. composer install
2. Copy .env.example to .env
3. php artisan key:generate
4. Create a database and set the DB details in .env
5. php artisan migrate
6. npm install && npm run build
7. php artisan serve