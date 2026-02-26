Multi-Company URL Shortener (Laravel 12)

Project Overview

A secure, role-based, multi-company URL Shortener built using Laravel
12.

This project demonstrates: - Clean architecture (Service + Repository
pattern) - Role-based access control (Policies) - Email-based invitation
system - Private URL resolution with hit tracking - Multi-tenant company
structure

Roles & Permissions

SuperAdmin: - Can view all short URLs across all companies - Cannot
create short URLs - Can manage companies - Can invite users

Admin: - Can create short URLs - Can view URLs created within their
company - Can view team members of their company - Can invite members

Member: - Can create short URLs - Can view only their own created URLs -
Can view team members of their company

Key Features

-   Multi-company architecture
-   Role-based authorization using Laravel Policies
-   Invitation system with email notification
-   Token-based invitation acceptance
-   Secure short URL resolution
-   Hit counter tracking
-   Blade UI dashboard
-   Repository-Service pattern

Short URL Flow

1.  User creates short URL
2.  System generates unique short_code
3.  Short URL accessed via /s/{short_code}
4.  System increments hit_count and redirects to original_url

Tech Stack

-   Laravel 12
-   PHP 8.3
-   MySQL
-   Blade UI
-   SMTP Mail
-   Git & GitHub

Database Tables

-   users
-   companies
-   invitations
-   short_urls

Email Configuration (.env)

MAIL_MAILER=smtp MAIL_HOST=smtp.gmail.com MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls MAIL_FROM_ADDRESS=your_email@gmail.com
MAIL_FROM_NAME=“${APP_NAME}”

After updating .env run: php artisan config:clear php artisan
cache:clear

Installation Guide

git clone https://github.com/ershankardorkar-wq/url-shortener.git  cd
url-shortener composer install cp .env.example .env php artisan
key:generate php artisan migrate php artisan serve

Future Improvements

-   URL analytics dashboard
-   QR code generation
-   URL expiry feature
-   API support
-   Rate limiting
-   Docker support
-   Deployment guide








AI Used for Genrating UI That is Blade.php pages 

Author

Shankar Laravel Developer

License

MIT License