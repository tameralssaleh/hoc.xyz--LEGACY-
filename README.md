# House of Code (houseofcode.xyz) (Legacy Site Codebase)

Legacy PHP/MySQL codebase for the original House of Code community website.

This project includes user authentication, profile management, file sharing, and community forum posting. It is a legacy implementation and contains hardcoded production paths/URLs that should be reviewed before deployment.

## What this project does

- User signup, login, logout, and password reset
- User dashboard and profile pages
- File/script upload and browsing
- Forum post creation and browsing
- Public developer profile viewing
- Basic account settings (profile, email, password, privacy)

## Tech stack

- PHP (procedural + small utility class)
- MySQL (via mysqli)
- HTML/CSS/JavaScript
- Prism.js for syntax highlighting on file viewer pages

## High-level structure

- `index.php`: Landing page and site-wide counters (users/files/forums)
- `dashboard.php`: Authenticated user dashboard
- `files.php`: File listing and search
- `forums.php`: Forum listing and search
- `view-file.php`: File detail + syntax-highlighted source view
- `view-profile.php`: Public profile page
- `upload-file.php`: File upload form
- `upload-forum.php`: Forum creation form
- `settings.php`: Account/profile settings UI
- `php/config.php`: Database connection class + shared helpers
- `php/*.php`: Authentication, upload, and profile handlers
- `scripts/`: Frontend behavior scripts
- `styles/`: CSS stylesheets and icon/background assets

## Requirements

- PHP 8.x recommended
- MySQL 8.x or MariaDB equivalent
- Apache/Nginx with PHP support
- SMTP or local mail setup if password reset emails are needed

## Local setup

1. Place this project in your web server document root.
2. Create a MySQL database for the app.
3. Update database credentials in `php/config.php`:
   - host
   - user
   - password
   - dbname
4. Replace the password hash algorithm placeholder in `php/signup_handler.php`:
   - `HASHING_ALGORITHM_GOES_HERE` -> `PASSWORD_DEFAULT`
5. Create required tables (`Users`, `Files`, `Forums`) with the minimum columns listed below.
6. Ensure upload target folders are writable by PHP.
   - Current code writes to a path based on `$_SERVER["DOCUMENT_ROOT"]/cdn.houseofcode.xyz/users/...`
   - For local usage, update upload paths in:
     - `php/_upload_file.php`
     - `php/_upload_forum.php`
7. Review hardcoded production URLs (`https://www.houseofcode.xyz/...`) and replace them with local/dev URLs where needed.
8. Open the site in a browser through your local server.

## Minimum expected database columns

The app references at least the following columns. You still must create your own database schema and tables with these columns, but the app does not include any migrations or schema management.

### Users

- `id`
- `first_name`
- `last_name`
- `display_name`
- `email_address`
- `pass_word`
- `bio`
- `show_names`
- `pfp_path`
- `github`
- `discord`
- `twitter`
- `join_date`
- `reset_token`
- `reset_expires`
- `followers_count`
- `following_count`
- `likes_count`
- `replies_count`
- `files_count`
- `forums_count`
- `projects_count`
- `contributions_count`

### Files

- `id`
- `user_id`
- `author`
- `title`
- `description`
- `filename`
- `extension`
- `path`
- `date`

### Forums

- `id`
- `user_id`
- `author`
- `title`
- `body`
- `filename` (nullable)
- `extension` (nullable)
- `path` (nullable)
- `date`

## Legacy caveats and known issues

- Hardcoded absolute URLs target production domain (`houseofcode.xyz`).
- Some file paths are server-specific (for example profile photo path replacement in `settings.php`).
- `forums.php` includes `php/database.php`, but the repository uses `php/config.php` for DB access.
- Several features are partial/in-progress (example: account deletion).
- `FILTER_SANITIZE_STRING` is deprecated in modern PHP versions and should be replaced.

## Security notes

- Keep `display_errors` disabled in production.
- Validate and restrict upload MIME/content more strictly before production usage.
- Consider adding CSRF protection for form submissions.
- Use environment variables/secrets management for DB and mail credentials.

## Suggested modernization path

1. Centralize configuration in environment variables.
2. Remove hardcoded domains and server filesystem assumptions.
3. Introduce migrations for database schema management.
4. Add routing, service layers, and automated tests.
5. Add stronger input validation and security middleware.

## Status

NOTE: THIS IS A LEGACY CODEBASE FOR THE FIRST VERSION OF THE OFFICIAL (House of Code)[https://www.houseofcode.xyz] COMMUNITY WEBSITE. PLEASE SEE THE FOLLOWING NOTES BELOW!

This project is no longer maintained and is provided for reference and historical purposes. It may contain security vulnerabilities and is not recommended for production use without significant review and refactoring.

You are welcome to fork and modernize this codebase for your own purposes, but please be aware of the legacy issues and security considerations outlined above. You are also welcome to use this project as a learning resource for web development using PHP and MySQL.

You are also.. of course.. welcome to download this repository, and deploy it onto your own local or remote server given you satisfy the technical requirements and are aware of the legacy caveats and security notes.

Please enjoy exploring the old codebase for the official House of Code community website!

## License
This project is licensed under the MIT License. See the [LICENSE](LICENSE) file for details.
