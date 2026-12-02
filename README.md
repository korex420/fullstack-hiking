# Walking and Hiking Trails

6CS056 coursework. Browse local trails, check the weather for each one, find trails near you and leave reviews with photos.

## Stack

- CodeIgniter 4 (PHP, MVC)
- MySQL / MariaDB
- Bootstrap
- Git and GitHub

## Setup

Needs PHP 8.2+ (with intl and mbstring), Composer and MySQL or MariaDB.

    composer install
    cp env .env
    php spark serve

Then open http://localhost:8080. Database settings go in `.env`, which is not committed.

## Structure

- `app/Controllers` request handling
- `app/Models` database access
- `app/Views` pages
- `app/Database` migrations and seeds
- `app/Config` settings and routes
- `public/assets` CSS, JavaScript and images
