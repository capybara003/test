# Lucidya SMO Portal

## Requirements
- Composer 2.4.1
- PHP 8.2.22
- Node v22.13.0
- NPM 10.9.2

## Deployment

First, copy the source code to the root folder of the Apache/Nginx vhost.

Install the PHP dependencies
```bash
  composer install
```

Install the node dependencies
```bash
  npm install
```

Compile assets
```bash
  npm run build
```

Migrate the database
```bash
  php artisan migrate
```

Running the server
```bash
  php artisan serve
```

## Environment Variables

To run this project, you will need a .env file, you can use the .env.example provided.


The most relevant environment variables are
| Variable              | Description                                                                 |
|-----------------------|-----------------------------------------------------------------------------|
| `APP_NAME`            | Name for the application                                                    |
| `APP_ENV`             | Environment where the app is being executed                                 |
| `APP_KEY`             | Key for encription process. You can regenerate with `php artisan key:generate` |
| `APP_DEBUG`           | For see errors                                                              |
| `APP_URL`             | URL for the application                                                     |
| `DB_CONNECTION`       | Driver of connection for Database                                           |
| `DB_HOST`             | IP/URL of Database server                                                   |
| `DB_PORT`             | Port of Database server                                                     |
| `DB_DATABASE`         | Database name                                                               |
| `DB_USERNAME`         | User for Database                                                           |
| `DB_PASSWORD`         | User password for Database                                                  |
| `MAIL_MAILER`         | Mail protocol                                                               |
| `MAIL_HOST`           | IP/URL of Mail server                                                       |
| `MAIL_PORT`           | Port of Mail server                                                         |
| `MAIL_USERNAME`       | Username for Mail server                                                    |
| `MAIL_PASSWORD`       | User password for username                                                  |
| `MAIL_FROM_ADDRESS`   | Email used for the app                                                      |
| `MAIL_FROM_NAME`      | From name when email is sent                                                |
