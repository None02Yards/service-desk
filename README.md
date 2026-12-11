# Service Desk

An enterprise IT Service Desk application built with Laravel 13, PHP 8.3+, PostgreSQL and Blade.

## Product scope

The first release focuses on incident and service-request management:

- Requester, technician, team and department management
- Ticket lifecycle, categorization, priorities and assignment
- Internal notes, requester-visible comments and activity history
- SLA policies, response/resolution clocks and breach tracking
- Asset inventory and ticket-to-asset relationships
- Role-based access control and auditable operations
- Operational dashboards and reporting

## Architecture

The application is a modular monolith. Business capabilities are separated by domain boundaries while sharing one deployable Laravel application and PostgreSQL database.

See docs/architecture.md and docs/database-schema.md.

## Requirements

- PHP 8.3+
- Composer 2
- PostgreSQL 16+
- Node.js 22+ and npm (for asset compilation)
- Redis (recommended for production queues and cache)

Required PHP extensions include pdo_pgsql, mbstring, openssl, tokenizer, xml, ctype, json, fileinfo and bcmath.

## Local setup

1. Install dependencies: composer install
2. Copy .env.example to .env
3. Generate an application key: php artisan key:generate
4. Configure PostgreSQL connection values in .env
5. Run migrations: php artisan migrate
6. Start the server: php artisan serve

The web server document root must point to public/.

## Engineering principles

- Controllers coordinate HTTP; they do not own business rules.
- State transitions happen through explicit application services.
- Mutations that span multiple records run in database transactions.
- Concurrency-sensitive operations use row-level locks and unique constraints.
- All important ticket changes are auditable.
- SLA calculations use an explicit calendar/timezone policy.
- Automated tests cover domain rules, authorization and transactional behavior.

## Current implementation status

The Laravel foundation and initial ticket-domain schema are being introduced on the rebuild/laravel-enterprise-foundation branch. Legacy CodeIgniter starter files are retained temporarily for migration review and will be removed as the Laravel bootstrap is completed.