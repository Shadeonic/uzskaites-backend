# Uzskaites sistēma: Backend (Laravel API)
 
Laravel API for a ticket / Kanban app: login with tokens (Sanctum), tickets, comments, change history.
The frontend is a separate Vue project that talks to this API.
 
---
 
## Every day: start working
 
1. **Start MySQL**: open **Laragon → Start All**. (Without this you get *"target machine actively refused it"*.)
2. Open PowerShell in this folder and run:
```powershell
php artisan serve
```
3. The API runs on **http://127.0.0.1:8000** (routes start with `/api/...`).
4. Leave that PowerShell window open. `Ctrl+C` stops the server.
 
---
 
## On a new PC: set up a downloaded / cloned copy
 
You do **not** install Laravel again. Laravel is inside the project; you only rebuild the folders that are not on GitHub (`vendor`, `.env`).
 
Needed on the PC: **PHP**, **Composer**, **MySQL** (Laragon), **Git**.
 
```powershell
git clone https://github.com/Shadeonic/uzskaites-backend.git
cd uzskaites-backend
 
composer install                # rebuilds the vendor folder
copy .env.example .env          # .env is not on GitHub
php artisan key:generate        # new app key for this PC
```
 
Then open `.env`, remove the `#` in front of the DB lines and set:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_backend_1
DB_USERNAME=root
DB_PASSWORD=
```
 
Start **Laragon → Start All**, then:
```powershell
php artisan config:clear        # forget old cached settings
php artisan db:show             # must say mysql (not sqlite)
php artisan migrate --seed      # creates tables + test user (answer "yes" if it offers to create the database)
php artisan serve
```
 
Test user: **test@example.com** / **password**
 
---
 
## From zero: create a new project (e.g. at the competition)
 
```powershell
composer create-project laravel/laravel .          # "." = install into THIS (empty) folder
# or: composer create-project laravel/laravel backend   → makes a new folder "backend"
# Laravel 11 exactly: composer create-project laravel/laravel:^11.0 .
```
 
Set up `.env` for MySQL (same as above), start Laragon, then:
 
```powershell
php artisan install:api         # creates routes/api.php + Sanctum (tokens)
```
 
Then by hand, in `app/Models/User.php`:
```php
use Laravel\Sanctum\HasApiTokens;                // at the top
use HasApiTokens, HasFactory, Notifiable;        // inside the class
```
 
---
 
## Generating files
 
| Command | Creates |
|---|---|
| `php artisan make:model Ticket -m` | model `app/Models/Ticket.php` + migration (`-m`) |
| `php artisan make:controller BoardController` | `app/Http/Controllers/BoardController.php` |
| `php artisan make:migration add_priority_to_tickets_table` | a migration that changes an existing table |
| `php artisan make:seeder StatusSeeder` | `database/seeders/StatusSeeder.php` |
 
**Order matters for migrations:** a table with a foreign key must be created **after** the table it points to.
Run `make:model` in this order: Ticket → Comment → History.
 
After a new model: fill the columns in its migration (`up()`), and add the columns to `#[Fillable([...])]` in the model.
 
---
 
## Database commands
 
| Command | What it does |
|---|---|
| `php artisan migrate` | runs new migrations (creates/changes tables) |
| `php artisan migrate --seed` | same + runs seeders (test user) |
| `php artisan migrate:fresh --seed` | **deletes all tables**, rebuilds them, re-seeds. Use when a migration changed. Tokens are deleted too, so log in again. |
| `php artisan db:seed` | only runs seeders (fails on duplicate email if the user already exists) |
| `php artisan db:show` | shows which database Laravel is connected to |
| `php artisan config:clear` | after changing `.env` |
| `php artisan tinker` | PHP console for quick tests |
 
Reset the test user's password in tinker:
```php
App\Models\User::where('email', 'test@example.com')->first()->update(['password' => 'password']);
```
 
---
 
## Checking routes
 
```powershell
php artisan route:list --path=api
```
 
| Method | URL | Controller → method | What |
|---|---|---|---|
| POST | `/api/login` | AuthController → login | email + password → token (max 5 tries / min) |
| POST | `/api/logout` | AuthController → logout | deletes the current token |
| GET | `/api/user` | (closure) | who am I |
| GET | `/api/board` | BoardController → findAll | all tickets, or `?search=...` by title |
| GET | `/api/board/{ticket}` | BoardController → findOne | one ticket |
| POST | `/api/board` | BoardController → createTicket | new ticket |
| PATCH | `/api/board/{ticket}` | BoardController → editTicket | edit (+ writes history) |
| GET | `/api/board/{ticket}/comments` | CommentController → findComments | ticket's comments |
| POST | `/api/board/{ticket}/comments` | CommentController → createComments | add comment |
| GET | `/api/board/{ticket}/history` | HistoryController → searchAll | ticket's change history |
 
Everything except `/login` needs a token. Status values: `new`, `in_progress`, `done`.
 
---
 
## Testing in Thunder Client
 
Headers (in the **Headers** tab, NOT Query):
- `Accept: application/json` (always)
- `Content-Type: application/json` (when sending a body)
- `Authorization: Bearer 1|xxxxx...` (everything except login)
 
1. `POST http://127.0.0.1:8000/api/login` with body `{"email":"test@example.com","password":"password"}` → copy the `token`
2. Use the token in `Authorization` for all other requests
 
---
 
## Git
 
```powershell
git add .
git commit -m "what changed"
git push
```
 
`vendor/` and `.env` are in `.gitignore`. They never go to GitHub, so every new PC needs `composer install` + its own `.env`.
 
---
 
## Common errors
 
| Error | Cause → fix |
|---|---|
| `target machine actively refused it` (port 3306) | MySQL not running → **Laragon → Start All** |
| `Unknown database '...'` | create it in phpMyAdmin, or `php artisan migrate` and answer yes |
| `vendor/autoload.php ... No such file` | fresh copy → `composer install` |
| `Connection: sqlite` in an error | `.env` still on sqlite → fix DB lines → `php artisan config:clear` |
| `Class "...X" not found` | missing `use` line at the top of the file |
| `Call to undefined method User::createToken()` | `HasApiTokens` missing in `User.php` |
| `Table 'personal_access_tokens' doesn't exist` | `php artisan migrate` |
| `Route [login] not defined` | request without `Accept: application/json` header |
| `UNIQUE constraint failed: users.email` | seeded twice → `php artisan migrate:fresh --seed` |
| `Unknown column 'title'` | migration columns missing / not re-run → `migrate:fresh --seed` |
| 401 `Unauthenticated.` | no / old token → log in again |
| 405 `Method Not Allowed` | wrong method (GET vs POST vs PATCH) for that URL |
| 422 + `errors` | validation failed: read the messages |
 
 <p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.