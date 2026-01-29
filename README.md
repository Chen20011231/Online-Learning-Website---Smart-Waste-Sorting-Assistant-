# CodeIgniter 4 Framework

## What is CodeIgniter?

CodeIgniter is a PHP full-stack web framework that is light, fast, flexible and secure.
More information can be found at the [official site](https://codeigniter.com).

This repository holds the distributable version of the framework.
It has been built from the
[development repository](https://github.com/codeigniter4/CodeIgniter4).

More information about the plans for version 4 can be found in [CodeIgniter 4](https://forum.codeigniter.com/forumdisplay.php?fid=28) on the forums.

You can read the [user guide](https://codeigniter.com/user_guide/)
corresponding to the latest version of the framework.

## Important Change with index.php

`index.php` is no longer in the root of the project! It has been moved inside the *public* folder,
for better security and separation of components.

This means that you should configure your web server to "point" to your project's *public* folder, and
not to the project root. A better practice would be to configure a virtual host to point there. A poor practice would be to point your web server to the project root and expect to enter *public/...*, as the rest of your logic and the
framework are exposed.

**Please** read the user guide for a better explanation of how CI4 works!

## Repository Management

We use GitHub issues, in our main repository, to track **BUGS** and to track approved **DEVELOPMENT** work packages.
We use our [forum](http://forum.codeigniter.com) to provide SUPPORT and to discuss
FEATURE REQUESTS.

This repository is a "distribution" one, built by our release preparation script.
Problems with it can be raised on our forum, or as issues in the main repository.

## Contributing

We welcome contributions from the community.

Please read the [*Contributing to CodeIgniter*](https://github.com/codeigniter4/CodeIgniter4/blob/develop/CONTRIBUTING.md) section in the development repository.

## How to Run This System

1. **Place the Project in XAMPP**

   Copy or move the entire project folder into your XAMPP `htdocs` directory (usually `C:\xampp\htdocs`). For example:
   ```
   C:\xampp\htdocs\your-project-folder
   ```

2. **Install Dependencies**

   Make sure [Composer](https://getcomposer.org/) is installed. Open a command prompt in your project root and run:
   ```bash
   composer install
   ```

3. **Set Up Environment Variables**

   Copy the `env` file and rename it to `.env`. Edit the `.env` file to configure your database and other settings:
   ```
   copy env .env
   ```
   (You can also copy and rename manually in Windows Explorer.)

4. **Set Up the Database**

   Create a new database in phpMyAdmin or MySQL. Update the database settings in your `.env` file accordingly.

5. **Run Database Migrations and Seeds** (if needed)

   In the command prompt, run:
   ```bash
   php spark migrate
   php spark db:seed MainSeeder
   ```
   (Skip `db:seed` if you do not have seeders.)

6. **Set Upload Directory Permissions** (if your app uses file uploads)

   Make sure the `public/uploads` directory exists and is writable.

7. **Access the Application**

   If using XAMPP, start Apache from the XAMPP control panel. Then open your browser and go to:
   ```
   http://localhost/your-project-folder/public
   ```
   If you use the built-in server for development, you can also run:
   ```bash
   php spark serve
   ```
   and visit [http://localhost:8080](http://localhost:8080)

## Server Requirements

PHP version 8.1 or higher is required, with the following extensions installed:

- [intl](http://php.net/manual/en/intl.requirements.php)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)

> [!WARNING]
> - The end of life date for PHP 7.4 was November 28, 2022.
> - The end of life date for PHP 8.0 was November 26, 2023.
> - If you are still using PHP 7.4 or 8.0, you should upgrade immediately.
> - The end of life date for PHP 8.1 will be December 31, 2025.

Additionally, make sure that the following extensions are enabled in your PHP:

- json (enabled by default - don't turn it off)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) if you plan to use MySQL
- [libcurl](http://php.net/manual/en/curl.requirements.php) if you plan to use the HTTP\CURLRequest library
