Task Management System

About the Project

Task Management System is a web application built with Laravel 11. It helps manage tasks and organize users according to their roles and departments.

The system supports three main roles: Admin, Manager, and Employee. Each role has different permissions and access levels.

Technologies Used

- Laravel 11
- PHP 8.4
- MySQL
- SQLite (for automated tests)
- Blade
- Tailwind CSS
- PHPUnit

Main Features

- User authentication and login.
- Blocking inactive user accounts.
- Role-based access control.
- Admin, Manager, and Employee dashboards.
- Task visibility based on user roles and departments.
- Task authorization using Laravel Policies and Gates.
- Pagination for tasks.
- Custom Arabic 403 Access Denied page.

User Roles

Role| Permissions
Admin| Full access to the system and admin pages.
Manager| View and manage tasks within their department.
Employee| View tasks assigned to them or created by them.

Test Accounts

All test accounts use the password:

"password"

| Role | Email |
|---|---|
| Admin | admin@ionbit.test |
| Manager | manager1@ionbit.test |
| Manager | manager2@ionbit.test |
| Employee | employee1@ionbit.test |
| Employee | employee2@ionbit.test |
| Employee | employee3@ionbit.test |
| Employee | employee4@ionbit.test |
| Employee | employee5@ionbit.test |
| Employee | employee6@ionbit.test |
| Employee | employee7@ionbit.test |
| Employee | employee8@ionbit.test |
| Employee | employee9@ionbit.test |
| Employee | employee10@ionbit.test |
| Inactive Employee | inactive@ionbit.test |

These are the accounts configured in the database seeder. They become available after the database is prepared and seeded.

Installation and Setup

1. Clone the repository:
   
   git clone https://github.com/reemhussein2/Task-Management-System.git

2. Navigate to the project folder:
   
   cd Task-Management-System

3. Install PHP dependencies:
   
   composer install

4. Create the environment file:
   
   cp .env.example .env

5. Generate the application key:
   
   php artisan key:generate

6. Configure your database connection in the ".env" file.

7. Run migrations:
   
   php artisan migrate

8. Install frontend dependencies:
   
   npm install
npm run build

9. Start the application:
   
   php artisan serve

Running Tests

Run the automated tests using:

php artisan test

The project includes tests for authentication, inactive accounts, task authorization, and role-based access.

Screenshots

Project screenshots are available in:

"docs/screenshots/"

Repository

"Task Management System - GitHub" (https://github.com/reemhussein2/Task-Management-System)