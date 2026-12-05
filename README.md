# Blog CMS

A Laravel-based content management system for publishing posts, organizing content, moderating comments, and managing a role-based editorial workflow.

[Watch the project demo](https://youtu.be/HUvpQ2WR9rg) · [View screenshots](#screenshots)

> The video was recorded on January 16, 2023. The codebase has evolved since then.

## Features

- Public blog with posts, categories, tags, custom pages, and author profiles
- Draft and published post states with SEO-friendly slug URLs
- Cookie-based post view counting
- Authenticated comments with owner-only deletion
- Admin and writer dashboards protected by Laravel policies and gates
- Site settings, user, role, content, and media management
- Public read-only API for posts and categories
- Queued weekly newsletter scheduled for Sunday at 09:00
- Responsive Tailwind CSS interface with Alpine.js and Vite
- Database factories, seed data, and automated tests

## Roles and permissions

| Role | Access |
| --- | --- |
| Admin | Full access to settings, users, roles, categories, pages, posts, and tags |
| Writer | Access to the admin panel and management of their own posts and tags |
| User | Public account, profile, and comment features |

Authorization is enforced by policies and gates. Avoid depending on the numeric role IDs in application integrations; use the role names instead.

## Technology

- PHP 8.2+
- Laravel 12
- MySQL, PostgreSQL, or SQLite
- Tailwind CSS 3
- Alpine.js
- Vite 6
- PHPUnit 11

## Requirements

Install the following before setting up the project:

- PHP 8.2 or newer with the extensions required by Laravel
- Composer
- Node.js 18 or newer and npm
- A supported database server; SQLite can be used for development and tests

## Installation

1. Clone the repository and enter its directory.

2. Install backend and frontend dependencies:

   ```bash
   composer install
   npm install
   ```

3. Create the environment file:

   ```bash
   # Linux or macOS
   cp .env.example .env

   # Windows PowerShell
   Copy-Item .env.example .env
   ```

4. Generate the application key:

   ```bash
   php artisan key:generate
   ```

5. Configure the database and mail settings in `.env`, then create the schema and sample data:

   ```bash
   php artisan migrate --seed
   ```

6. Expose files stored on the public disk and build the frontend assets:

   ```bash
   php artisan storage:link
   npm run build
   ```

7. Start the application:

   ```bash
   php artisan serve
   ```

The blog is available at `http://127.0.0.1:8000` and the control panel at `http://127.0.0.1:8000/admin`.

## Local development

Run the application and Vite development server in separate terminals:

```bash
php artisan serve
npm run dev
```

When using an asynchronous queue connection, run a queue worker as well:

```bash
php artisan queue:work
```

To execute scheduled tasks locally:

```bash
php artisan schedule:work
```

## Testing and code style

The test suite uses an in-memory SQLite database by default.

```bash
php artisan test
vendor/bin/pint --test
```

On Windows, Pint can also be run as `vendor\bin\pint --test`.

## API

The API is read-only and uses the `/api` prefix.

| Method | Endpoint | Description |
| --- | --- | --- |
| `GET` | `/api/posts` | List posts |
| `GET` | `/api/posts/{post}` | Retrieve one post |
| `GET` | `/api/categories` | List categories |
| `GET` | `/api/categories/{category}` | Retrieve one category |

The application does not expose an HTTP endpoint for executing Artisan commands.

## Queues and scheduler

The weekly newsletter is scheduled for Sunday at 09:00 in the application's configured timezone. Production environments should:

- use an asynchronous `QUEUE_CONNECTION`;
- keep `php artisan queue:work` running under a process supervisor;
- invoke `php artisan schedule:run` every minute through cron or the platform scheduler.

Example cron entry:

```cron
* * * * * cd /path/to/blog-cms && php artisan schedule:run >> /dev/null 2>&1
```

## Production checklist

- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Use a unique application key and production credentials.
- Serve the application from its `public` directory.
- Configure HTTPS, mail, queue, cache, and backups.
- Run `php artisan migrate --force` during deployment.
- Run `php artisan optimize` after deploying the new release.
- Build assets with `npm ci && npm run build`.

## Screenshots

### Database schema

![Database schema](screenshot/schema-database-blog-cms-Yasser-Elgammal.png)

### Admin panel

![Admin panel](screenshot/admin-panel-admin.png)

### Writer panel

![Writer panel](screenshot/admin-panel-writer.png)

### Public blog

![Public blog](screenshot/blog-front.png)

### Post page

![Post page](screenshot/post-view.png)

## Contributing

Contributions are welcome. Create a focused branch, include tests for behavioral changes, run the test and formatting commands, and open a pull request describing the motivation and impact.

## Author

- [Portfolio](https://www.yasserelgammal.github.io)
- [LinkedIn](https://www.linkedin.com/in/elgammal)
- [YouTube](https://www.youtube.com/@yasser.elgammal)
- [Dev.to](https://dev.to/yasserelgammal)
