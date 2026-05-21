# Laravel 13 Basic Authentication Template
This Laravel project contains basic user authentication functionality (registration and login). No starter kits or other libraries (besides the base laravel installation) are required.

## What This Template Contains
- Basic Blades for Welcome page, Login page, Registration page, Dasahboard page.
    - The Blades are deliberately kept as barebones as possible
- Login Controller that handles all authentication
    - Basic rate limiting is present for successive incorrect authentications
    - User Account Registration requires a special registration code which is stored in .env (random website visitors will be unable to create an account)
- Basic named Middleware that segragates authenticated (logged in) users and guest (not logged in) users
    - Guest users can not access the dashboard route (redirected to login page)
    - Logged users will be redirected to dashboard page when requesting login or registration page
- User login and registration is based on a username and password
    - Laravel's default User class is modified to make name and email optional and add the username
    - 2 database migrations are included
        - Making username and email nullable
        - Adding username column
- SQLite is used as the database to store user information

### Purpose of the Registration Code
- You want to host a webapp on the public internet that will have a user population greater than 1, desire account-based functionality, but do not want random internet users who stumble upon the website to make an account

### Who is this for?
- Myself
    - My webapp requirements are very minimal
    - Any current starter kit would be complete overkill
    - I prefer to mimize external dependencies
    - I got tired reimplementing the same basic utilities across new Laravel projects
- Anyone else who shares some of the above points

### Using this template
The steps are exactly the same as cloning any laravel project from GitHub
1. `git clone URL` (This repository is setup as a template so there are multiple ways to acheive this)
1. Set working directory to project directory
1. `composer install`
1. `cp .env.example .env`
1. Modify .env (Set the registration code)
1. `php artisan key:generate`
1. `touch database/database.sqlite`
1. `php artisan migrate`