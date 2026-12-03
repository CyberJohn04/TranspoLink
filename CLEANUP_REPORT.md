# Publication cleanup report

The original uploaded archive was left unchanged. All cleanup applies only to this separate repository copy.

Removed: live .env and replaced environment example; vendor and nested htdocs dependencies; runtime storage contents (including payment receipts, logs, sessions and views); generated bootstrap cache; nested backup archive; hosting placeholder file. Personal payment images were replaced with clearly labeled non-payable placeholders.

Preserved: application source, routes, templates, public source assets, composer.json/composer.lock, original migrations and seeder. Added: README, restrictive .gitignore, sanitized .env.example and empty writable-directory placeholders.

Validation: original production credential values were checked against retained text source without printing their values. No matching credential values were found. Archive paths were checked; symbolic links were excluded. This is a static cleanup, not a guarantee against every possible sensitive string or a runtime test.

Scope: website + driver API only. Native Android source still needs separate review and inclusion. Separately hosted public_html content was not provided in this archive.
