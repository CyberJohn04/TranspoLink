# TranspoLink — Website Source

TranspoLink: A Web-Based Passenger Booking and Bus Trip Management System with GPS Location Technology for San Miguel Transport Cooperative.

This repository copy was prepared from the supplied cPanel `transpolink.zip`. It contains the Laravel website and driver API source, not the native Android application. Add the reviewed Android project in a separate `driver-app/` directory before describing this repository in the paper as the complete website AND driver application source.

## Included
- Laravel controllers, models, services, routes, views, configuration and supplied migrations/seeder.
- Public assets included in the supplied archive, including third-party browser libraries and their license notices.
- Composer manifest and lock file; sanitized environment template.

## Excluded / replaced
- Production environment configuration and application key.
- Composer vendor dependencies and the nested htdocs dependency copy.
- Runtime logs, sessions, cached views and bootstrap cache.
- Private uploads and payment receipts; nested backup ZIP.
- Original payment QR/screen images, replaced by non-payable placeholders.
- No live database records, API secrets or native Android source are included.

## Local setup
1. Install PHP 8.2 or a compatible supported version, Composer, and MySQL/MariaDB.
2. Enter `website/` and run `composer install`.
3. Copy `.env.example` to `.env`; set your LOCAL database credentials and URL.
4. Run `php artisan key:generate`.
5. Create your local database, review the supplied migrations, then run `php artisan migrate` and optionally `php artisan db:seed`.
6. Create an admin using `php artisan transpolink:create-admin`.
7. Run `php artisan serve`.

The supplied migration history must be checked against the current deployed schema before expecting every recently added feature to run on a fresh database. Do not import production passenger/payment data for a public repository. Assets residing only in a separate hosting `public_html` folder were not part of this archive and have not been merged here.

Configure your own payment images and credentials privately. Payment confirmation and QR eligibility checks remain in the source; replacing images does not enable payments. Xendit integration is included as code, not a claim that a live merchant account or webhook has been verified.

## Paper reference
Link to the repository URL after upload. This snapshot has been statically reviewed for publication cleanup; it has not been deployed or runtime-tested as a fresh installation.
