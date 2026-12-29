# MEDICINE-ROUTINE-WEBSITE-TU

A simple PHP & MySQL-based web application to manage medicine intake routines, track user activities, and send reminders.

## Features

- User Registration & Login
- User Profile Management
- Medicine Routine Scheduling
- Activity Log for User Actions
- Password Change Functionality
- Automatic Email Reminders via Cron Job
- Secure Session Management

## Files Overview

| File | Description |
|:----|:------------|
| `index.php` | Main dashboard displaying user medicine routines. |
| `login.php` | User login page. |
| `register.php` | User registration page. |
| `profile.php` | User profile page (update profile info, view routines). |
| `change_password.php` | Form to change the current user's password. |
| `logout.php` | Script to log out the current user. |
| `cron_notify.php` | Cron job script to send medicine reminder emails. |
| `db.php` | Database connection script. |
| `DB.sql` | Database structure and initial tables. |

## Database Structure

- **Database**: `medicine_db`
- **Tables**:
  - `users` (`id`, `username`, `email`, `age`, `password`)
  - `medicine_routines` (`id`, `user_id`, `medicine_name`, `dosage`, `time_of_day`, `notes`, `scheduled_at`, `is_taken`, `taken_at`, `status`, `notified`)
  - `activity_log` (`id`, `user_id`, `action`, `timestamp`)

## Setup Instructions

1. **Clone the Repository**  
   ```bash
   git clone https://your-repo-link.git
   ```

2. **Import the Database**  
   - Open your MySQL server (phpMyAdmin or CLI).
   - Create a new database `medicine_db`.
   - Import `DB.sql` to create the necessary tables.

3. **Install PHPMailer**  
   ```bash
   cd phpmailer && composer install
   ```

4. **Configure Database and Email**  
   - Create `config.local.php` next to `db.php` (git ignores it, so passwords stay private):
     ```php
     <?php
     return [
         'DB_USER' => 'your_username',
         'DB_PASS' => 'your_password',
         'SMTP_USER' => 'you@gmail.com',
         'SMTP_PASS' => 'your Gmail app password',
     ];
     ```
   - The same names also work as environment variables.

5. **Set Up Cron Job for Notifications**  
   - Schedule `cron_notify.php` to run periodically using your hosting's cron job manager.
   - Example crontab entry (every 5 minutes, the reminder window):
     ```bash
     */5 * * * * /usr/bin/php /path/to/cron_notify.php
     ```

6. **Run Locally**
   - Start a local server (XAMPP, MAMP, WAMP, etc.)
   - Place the project inside `htdocs` (or the relevant directory).
   - Visit `http://localhost/your_project_folder/` in your browser.

## Requirements

- PHP 8.2 or higher
- Composer
- MySQL 5.7 or higher
- Cron access (for email reminders)
- An SMTP account (for sending emails)

## Security Notes

- Passwords are securely hashed using PHP's `password_hash()`.
- Sessions are properly managed and destroyed on logout.
- Queries use prepared statements and forms carry CSRF tokens.
- Consider enabling HTTPS in production.

## Future Improvements

- Add email verification upon registration.
- Improve password reset functionality.
- Responsive frontend with Bootstrap or TailwindCSS.
- Token-based session validation.

## License

This project is open-source and free to use for educational and non-commercial purposes.
