# East West Point English School — Website & Management Portal

A Laravel-based school website and management portal for **East West Point English School (EW PES)**. The project combines public-facing school information pages, student account access, and a Filament-powered administration panel.

> **Project folder:** `ewpes/`  
> **School:** East West Point English School  
> **Location:** Itahari-20, Sunsari, Koshi Province, Nepal  
> **Public website:** https://localhost:8000

---

## Overview

The application is organized around three main areas:

1. **Public website** — information about the school, academics, admissions, notices, events, news, and contact options.
2. **Student portal** — student sign-in, dashboard, profile, fees, invoices, report cards, and password management.
3. **Administration panel** — Filament resources for managing student records and the school's day-to-day information.

The repository structure also includes Laravel controllers, Eloquent models, migrations, mail classes, notifications, frontend assets, and automated test scaffolding.

## Main Features

### Public website

The Blade views in `resources/views` include:

- Home page
- About page
- Academics page
- Admission page
- Contact page
- Blog and news updates
- Blog category and news detail pages
- Notice detail page
- Account request page

The public-facing inquiry workflows are supported by dedicated controllers and models for admission inquiries, contact inquiries, quick inquiries, and account requests.

### Student portal

The student-facing pages include:

- Student login
- Student dashboard
- Student profile
- Fee information
- Fee invoice
- Report card
- Change password
- Forgot-password and password-reset pages

The application also includes student account approval and password-reset email classes, along with a password-reset notification.

### Filament administration panel

The Filament resources shown in the project structure cover:

| Resource | Purpose |
|---|---|
| Account Requests | Review and manage requests for student accounts |
| Admission Inquiries | Manage admission inquiries |
| Attendances | Manage attendance records and the attendance register |
| Blog Categories | Organize blog content |
| Blogs | Create and manage posts |
| Contact Inquiries | Review messages sent through the contact area |
| Events | Manage school events |
| Fees | Manage fee records and bulk fee generation |
| Homework | Manage homework |
| Notices | Publish and manage notices |
| Quick Inquiries | Manage quick inquiry submissions |
| Results | Manage student results |
| Students | Manage student records |

The panel provider is located at `app/Providers/Filament/AdminPanelProvider.php`. Check that file for the configured panel path and access rules.

---

## Technology

The project structure indicates the following technologies:

- **Backend:** PHP and Laravel
- **Admin interface:** Filament
- **Frontend:** Laravel Blade, CSS, and JavaScript
- **Asset tooling:** Vite and npm
- **Database:** Laravel migrations; an SQLite database file is present in `database/database.sqlite`
- **Testing:** PHPUnit / Pest test scaffolding

The exact framework and package versions are defined in `composer.json`, `composer.lock`, and `package.json`.

---

## Project Structure

The following is a simplified map of the application. It focuses on the source code rather than generated files and third-party dependencies.

```text
ewpes/
├── app/
│   ├── Filament/
│   │   └── Resources/
│   │       ├── Accountreqs/
│   │       ├── AdmissionInquiries/
│   │       ├── Attendances/
│   │       ├── BlogCategories/
│   │       ├── Blogs/
│   │       ├── ContactInquiries/
│   │       ├── Events/
│   │       ├── Fees/
│   │       ├── Homework/
│   │       ├── Notices/
│   │       ├── QuickInquiries/
│   │       ├── Results/
│   │       └── Students/
│   ├── Http/
│   │   └── Controllers/
│   ├── Mail/
│   ├── Models/
│   ├── Notifications/
│   ├── Providers/
│   └── View/Components/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   ├── seeders/
│   └── database.sqlite
├── public/
│   ├── build/
│   ├── css/
│   ├── fonts/
│   ├── js/
│   └── storage/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── auth/
│       ├── components/
│       ├── emails/
│       └── filament/
├── routes/
├── storage/
├── tests/
├── artisan
├── composer.json
├── package.json
├── phpunit.xml
└── vite.config.js
```

### Important source files

| Location | Responsibility |
|---|---|
| `app/Http/Controllers/` | Handles public pages, admission/contact inquiries, account requests, and student authentication |
| `app/Models/` | Eloquent models for students, attendance, fees, homework, results, events, notices, blogs, and inquiries |
| `app/Filament/Resources/` | Administration resources, forms, tables, and resource pages |
| `app/Providers/Filament/AdminPanelProvider.php` | Filament admin panel configuration |
| `app/Mail/` | Student account approval and password-reset emails |
| `app/Notifications/` | Student password-reset notification |
| `resources/views/` | Public pages, student portal pages, email templates, and shared Blade components |
| `routes/web.php` | Web route definitions |
| `database/migrations/` | Database table and schema changes |
| `database/seeders/DatabaseSeeder.php` | Database seeding entry point |
| `resources/css/` and `resources/js/` | Frontend source assets |
| `vite.config.js` | Vite build configuration |

---

## Requirements

Install the versions supported by the dependencies in this repository:

- PHP (with the extensions required by Laravel and the packages in `composer.json`)
- Composer
- Node.js and npm
- A supported database such as SQLite or MySQL

For exact version requirements, consult `composer.json` and `package.json` rather than assuming a version from this README.

---

## Installation

### 1. Clone the repository

```bash
git clone <repository-url>
cd ewpes
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Create the environment file

```bash
cp .env.example .env
```

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 4. Generate the application key

```bash
php artisan key:generate
```

### 5. Configure the database

Open `.env` and configure the database connection.

For SQLite, the project structure includes `database/database.sqlite`. Confirm that the file exists and that the application's database configuration points to it. A typical SQLite setting is:

```env
DB_CONNECTION=sqlite
```

For MySQL, configure the connection values for your local database instead:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

Use the option that matches your environment. Do not commit real database passwords or other secrets.

### 6. Run migrations

```bash
php artisan migrate
```

The project contains a `DatabaseSeeder`. Review the seeder before running it in an environment containing important data.

```bash
php artisan db:seed
```

### 7. Install frontend dependencies

```bash
npm install
```

### 8. Build frontend assets

For development:

```bash
npm run dev
```

For a production build:

```bash
npm run build
```

### 9. Create the storage link

Run this when the application uses Laravel's public storage disk for uploaded files:

```bash
php artisan storage:link
```

### 10. Start the local server

```bash
php artisan serve
```

Open the local URL printed by Artisan, usually:

```text
http://127.0.0.1:8000
```

---

## Configuration Notes

### Email delivery

The project includes mail classes for student account approval and password resets. Configure the `MAIL_*` settings in `.env` with the mail provider used by your environment.

Do not assume that email delivery is working until you test the configured mail transport. For local development, Laravel's log mail driver can be useful:

```env
MAIL_MAILER=log
```

### Filament panel access

The admin panel is configured through:

```text
app/Providers/Filament/AdminPanelProvider.php
```

Check the provider and any authorization logic to confirm:

- The admin panel URL/path
- Which users can access the panel
- Whether roles or permissions are required
- Any custom branding or middleware

This README does not include default administrator credentials because none are established by the supplied project structure.

### Uploaded files

The project contains public and storage asset directories. Before deployment, confirm that upload disks, file visibility, and the storage symlink match the application's configuration.

### Environment and secrets

Keep `.env`, API keys, mail credentials, database passwords, and application secrets out of version control. Use `.env.example` to document required variable names without including real secret values.

---

## Useful Artisan Commands

```bash
# Start the local Laravel server
php artisan serve

# Run database migrations
php artisan migrate

# Run migrations and seed the database
php artisan migrate --seed

# Clear cached application configuration and routes
php artisan optimize:clear

# Rebuild Laravel's configuration cache for production
php artisan config:cache

# Create the public storage symlink
php artisan storage:link

# Run automated tests
php artisan test
```

---

## Testing

The repository includes Pest/PHPUnit test scaffolding under `tests/`.

Run the test suite with:

```bash
php artisan test
```

Add feature tests for important workflows such as:

- Student login and logout
- Account request submission and approval
- Admission and contact inquiry submissions
- Attendance management
- Fee and invoice access
- Homework and result access
- Password reset and email delivery
- Authorization for Filament administration pages

These are recommended test areas; the presence of a feature in the application does not imply that a corresponding automated test already exists.

---

## Deployment Checklist

Before deploying to a production server:

- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Set the correct `APP_URL`.
- Configure production database credentials.
- Configure and test outgoing email.
- Run database migrations using the deployment process.
- Build frontend assets with `npm run build`.
- Ensure `storage/` and `bootstrap/cache/` are writable by the web server.
- Run `php artisan storage:link` when public uploads require it.
- Confirm the Filament panel's access rules and administrator accounts.
- Verify that student data and uploaded files are backed up.
- Keep `.env` and all secrets private.
- Test the public website, student portal, and admin panel after deployment.

---

## Development Notes

- Keep business logic in the appropriate controllers, models, or dedicated classes rather than placing everything in Blade templates.
- Use migrations for database schema changes so the schema can be recreated consistently.
- Validate all public form submissions on the server.
- Apply authorization checks to student records, invoices, report cards, and administrative actions.
- Avoid exposing one student's personal or academic information to another student.
- Use realistic test data during development and protect real student records.
- Review generated files and third-party dependencies separately from application source code.

---

## License

No project-specific license information was established from the supplied project structure. Confirm the intended license and ownership terms before distributing or reusing this project.

---

## Maintained By

This README was prepared from the supplied `ewpes/` project structure. Update this document whenever routes, features, environment variables, deployment steps, or administrator access requirements change.
