# Leave Management System

Simple Laravel leave request system with role-based pages:
- `user`: submit leave request form
- `admin`: view leave list, search/filter, approve/reject

## Features

- Username/password authentication
- Registration with password rules (minimum 8 characters + at least 1 symbol)
- Default admin account seeded automatically
- Separate pages by role
  - User page: submit leave request
  - Admin page: list + status actions
- Admin filters
  - Search by name
  - Filter by status
  - Sort by start date proximity to today (nearest/farthest)
- Server-side validation (Laravel validation)

## Tech Stack

- Laravel (PHP)
- MySQL
- Blade templates

## Roles

### User
- Access leave request form
- Submit leave request with:
  - Name
  - Start date
  - End date
  - Reason

### Admin
- Access admin leave requests page
- View all submitted requests
- Approve or reject requests
- Use search and filters

## Default Admin Account

Seeded by `DatabaseSeeder`:
- Username: `admin`
- Password: `Admin123!`

## Setup

## 1. Clone and install dependencies

```bash
composer install
```

## 2. Configure environment

Copy `.env.example` to `.env` and set MySQL values.

Required DB config in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=leave_system
DB_USERNAME=root
DB_PASSWORD=
```

## 3. Generate app key (if needed)

```bash
php artisan key:generate
```

## 4. Migrate and seed database

```bash
php artisan migrate --seed
```

This will create tables and insert the default admin account.

## 5. Run the app

```bash
php artisan serve
```

Open in browser:
- `http://127.0.0.1:8000`

## Main Routes

- `GET /login` - login page
- `GET /register` - register page
- `GET /leave-requests` - user leave form page
- `GET /admin/leave-requests` - admin list/action page

## Validation Notes

All important validation is handled on the server side in controllers.

Examples:
- Register password must be at least 8 chars and contain 1 symbol
- Leave request end date must be same day or after start date
- Only admin can update leave status

## Project Structure (Important Files)

- `app/Http/Controllers/AuthController.php`
- `app/Http/Controllers/LeaveRequestController.php`
- `app/Models/User.php`
- `app/Models/LeaveRequest.php`
- `resources/views/auth/login.blade.php`
- `resources/views/auth/register.blade.php`
- `resources/views/leave_requests/user.blade.php`
- `resources/views/leave_requests/admin.blade.php`
- `database/seeders/DatabaseSeeder.php`
- `routes/web.php`

## Extra Features
- Role-based access control
- Search and filtering for leave requests
- Date proximity sorting
- Authentication system

## License

For academic/internal use. Update this section if you need a formal license.
