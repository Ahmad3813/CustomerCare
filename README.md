# Customer Care

A Laravel support portal where customers can view assigned projects, open support tickets, and follow replies. Administrators manage companies, projects, users, roles, and tickets.

## Sales Management integration

[Sales Management](https://github.com/Ahmad3813/SalesManagement) sends technology contracts to `POST /api/sales`. Customer Care creates an active project and links the company and customer contacts. A repeated request with the same `source_contract_uuid` returns the existing project ID.

Set up and migrate Customer Care first, then configure the Sales Management endpoint. The import route currently lacks application-level service authentication. Keep it on a trusted local network and add authentication before deploying it.

## Local setup

Use PHP 8.5 for the test suite, Composer, Node.js 24, and a separate local MySQL database for this application.

1. Run `composer install` and copy `.env.example` to `.env`.
2. Set `APP_URL` and the MySQL connection values in `.env`.
3. Run `php artisan key:generate` and `php artisan migrate`.
4. Run `npm ci` and `npm run build`.
5. Open the site in Laravel Herd. If you use the included development seeder to create a local login, do so only in a disposable environment.

## Tests

Run `php artisan test`. The test configuration uses SQLite in memory. Run `npm run build` to verify the frontend assets.
