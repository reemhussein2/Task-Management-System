Task Management System

About the Project

Task Management System is a web application built with Laravel 11. It helps organizations manage tasks, users, companies, and departments in one system.

The application supports three main roles: Admin, Manager, and Employee. Each role has different permissions and access levels.

Technologies Used

- Laravel 11
- PHP 8.4
- MySQL
- SQLite (for automated tests)
- Blade
- Tailwind CSS
- JavaScript
- PHPUnit

Main Features

User Management

- User authentication and login.
- Create, edit, view, and delete users.
- Assign roles and departments.
- Activate and deactivate user accounts.
- Prevent users from accessing the system when inactive.

Company and Department Management

- Full CRUD operations for companies and departments.
- Search companies by name.
- Filter departments by company.
- Display employee and task counts.
- Prevent deleting departments that contain tasks.

Task Management

- Create, view, edit, and delete tasks.
- Assign tasks to employees.
- Update task status directly.
- Search and filter tasks.
- Sort and paginate task lists.
- Control task visibility based on user roles and departments.

Comments and Activity Timeline

- Add comments to tasks.
- Allow only the comment author or Admin to delete comments.
- Automatically record task activities.
- Display activity history on task details pages.

Notifications

- Database notifications for task assignments.
- Notifications when task status changes.
- Notifications when new comments are added.
- Mark individual notifications or all notifications as read.

Trash Management

- Soft delete tasks.
- Restore deleted tasks.
- Permanently delete tasks.
- Allow Admin and Manager to access the trash according to their permissions.

Dashboards

- Admin dashboard with system statistics and recent activities.
- Manager dashboard with department task statistics, overdue tasks, and employee productivity.
- Employee dashboard with personal task statistics, upcoming deadlines, and recent notifications.

Security and Authorization

- Role-based access control.
- Laravel Policies and Gates.
- Form Request validation.
- Prevent Lazy Loading.
- Custom Arabic 403 Access Denied page.

User Roles

Role| Permissions
Admin| Full access to the system and administration pages.
Manager| Manage and view tasks within their department.
Employee| View and manage tasks assigned to them according to permissions.

Test Accounts

All test accounts use the password:

"password"

Role| Email
Admin| admin@ionbit.test
Manager| manager1@ionbit.test
Manager| manager2@ionbit.test
Employee| employee1@ionbit.test
Employee| employee2@ionbit.test
Employee| employee3@ionbit.test
Employee| employee4@ionbit.test
Employee| employee5@ionbit.test
Employee| employee6@ionbit.test
Employee| employee7@ionbit.test
Employee| employee8@ionbit.test
Employee| employee9@ionbit.test
Employee| employee10@ionbit.test
Inactive Employee| inactive@ionbit.test

These accounts are configured in the database seeder and become available after preparing and seeding the database.

Installation and Setup

1. Clone the repository:

git clone https://github.com/reemhussein2/Task-Management-System.git

2. Navigate to the project folder:

cd Task-Management-System

3. Install PHP dependencies:

composer install

4. Create the environment file:

cp .env.example .env

On Windows PowerShell, use:

Copy-Item .env.example .env

5. Generate the application key:

php artisan key:generate

6. Configure your database connection in the ".env" file.

7. Run migrations and seed the database:

php artisan migrate --seed

8. Install frontend dependencies and build assets:

npm install
npm run build

9. Start the application:

php artisan serve

Open the application at:

"http://127.0.0.1:8000"

Running Tests

Run the automated tests using:

php artisan test

The project includes automated tests for authentication, inactive accounts, profile management, and task authorization.

## Screenshots

### Login Page
![Login Page](docs/screenshots/login-page.png)

### Admin Dashboard
![Admin Dashboard](docs/screenshots/admin-dashboard.png)

### Manager Dashboard
![Manager Dashboard](docs/screenshots/manager-dashboard.png)

### Employee Dashboard
![Employee Dashboard](docs/screenshots/employee-dashboard.png)

### Access Denied Page
![403 Page](docs/screenshots/403-page.png)

### Database ERD
![Database ERD](docs/erd.png)

## Repository

[Task Management System - GitHub](https://github.com/reemhussein2/Task-Management-System)