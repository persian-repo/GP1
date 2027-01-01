# Laravel E-Commerce Platform

A custom-built, single-vendor e-commerce platform developed with Laravel.

The project provides a complete online shopping experience, including product management, order processing, customer accounts, payment integration, content management, and an administration panel.

## Features

### Storefront
- Responsive storefront design.
- Product catalog and category management.
- Product search and filtering.
- Shopping cart.
- Guest checkout and authenticated checkout.
- Multi-step checkout process.
- Customer accounts and order history.
- Order tracking.
- Product reviews and comments.
- Blog and content management.

### Administration
- Custom administration panel.
- Product and category management.
- Order and customer management.
- Inventory and warehouse management.
- Role and permission management.
- Homepage section management.
- Blog and media management.
- Customer support ticket system.
- Configurable store settings.

### Business Logic
- Automatic inventory updates during order processing.
- Stock restoration when applicable orders are cancelled.
- OTP-based authentication.
- Payment gateway integration.
- SMS notification infrastructure.
- Location-based shipping calculations.
- Shipping cost calculation using distance and traffic information.
- API endpoints for application integrations.

## Technology Stack

- **Backend:** PHP / Laravel
- **Frontend:** Blade, JavaScript, CSS
- **Database:** MySQL
- **Build Tool:** Vite
- **Authentication:** OTP-based authentication
- **API:** RESTful API

## Requirements

- PHP and Composer
- MySQL
- Node.js and npm
- A web server compatible with Laravel

## Installation

Clone the repository:

```bash
git clone https://github.com/persian-repo/GP1.git
cd GP1
```

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

Create the environment file:

```bash
cp .env.example .env
```

Configure your database and other environment settings in `.env`.

Generate the application key:

```bash
php artisan key:generate
```

Run database migrations and seeders:

```bash
php artisan migrate --seed
```

Create the storage symbolic link:

```bash
php artisan storage:link
```

Build frontend assets:

```bash
npm run build
```

Start the development server:

```bash
php artisan serve
```

## Configuration

External services such as payment gateways, SMS providers, and shipping services require their respective credentials and configuration.

Never commit production credentials, API keys, or private environment files to the repository.

## Project Structure

```text
app/
  Http/
    Controllers/
      Admin/
      Api/
      Front/
    Resources/
  Models/
  Services/

config/
database/
  factories/
  migrations/
  seeders/

public/
resources/
  css/
  js/
  views/
routes/
tests/
```

## License

This project is currently provided without an open-source license. All rights are reserved by the author unless otherwise stated.
