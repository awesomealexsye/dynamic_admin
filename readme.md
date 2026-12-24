# Dynamic Admin panel

Needs PHP 8+ (with `mysqli`) and MySQL 8.

## Run locally

1. Create the database and user that `config.php` expects:

   ```bash
   mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS dynamic_admin; CREATE USER IF NOT EXISTS 'awesome'@'localhost' IDENTIFIED BY 'awesome@123'; GRANT ALL ON dynamic_admin.* TO 'awesome'@'localhost';"
   ```

2. Create the tables and the admin login (safe to run again):

   ```bash
   php migrate.php
   ```

3. Start the app:

   ```bash
   php -S localhost:8000
   ```

Open http://localhost:8000/ and log in with `arbaz@gmail.com` / `arbaz@123`.
Change this login before putting the app online.

`dynamic_admin.sql` is a full dump with sample data. Importing it drops and recreates its tables.
