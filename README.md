# Simple E-commerce Shopping Cart (Laravel + Livewire)

This project is a simple e-commerce shopping cart system built as a practical task using Laravel and Livewire.

It demonstrates product browsing, cart management, order creation, stock tracking, and background jobs (emails & reports), while keeping the implementation clean and minimal.

## Tech Stack

- Backend: Laravel 12, PHP 8.4
- Frontend: Livewire
- Styling: Tailwind CSS
- Database: MySQL
- Queue: Laravel Queue (sync driver)
- Mail: Laravel Mail
- E-commerce Core: Vanilo

## Features
**Products**

- Product catalog with pagination and search
- Product detail page (slug-based routing)
- Stock quantity tracking

**Shopping Cart**

- Cart is associated with the authenticated user
- Add products to cart
- Increment / decrement product quantity
- Automatic removal when quantity reaches zero
- Stock limit enforcement (cannot add more than available)

**Orders**

- Checkout process creates an order from cart items
- Order items store a snapshot of product data (name, price)
- Product stock is reduced atomically inside a DB transaction
- Cart is cleared after successful checkout

**Background Jobs & Scheduling**

- Low Stock Notification
  - Triggered when product stock crosses defined thresholds
  - Implemented using an Enum-based stock alert level system
  - Sends an email to a dummy admin user
- Daily Sales Report
  - Scheduled job that runs every evening
  - Sends a report of all products sold during the day

## Architecture Notes
**Queues**

For simplicity, the application uses Laravel’s built-in sync queue driver.
This allows Jobs to be executed immediately without requiring a queue worker, while keeping the code compatible with async drivers (Redis, database) if needed.
```
QUEUE_CONNECTION=sync
```

**Stock Alerts**

Stock alert levels are calculated using a dedicated Enum, which determines the alert severity based on remaining quantity.
This avoids duplicated logic and keeps thresholds centralized.

## Installation
1. **Clone the repository**
```
   git clone https://dmitrymack@bitbucket.org/dmitrymack/shopping-cart.git
   cd shopping-cart
```

2. **Install dependencies**
```
   php composer.phar install
   npm install
   npm run build
```

3. **Environment setup**
```
   cp .env.example .env
   php artisan key:generate
```

Configure database and mail settings in .env.

4. **Run migrations & seeders**
```
   php artisan migrate --seed
```

Seeders will create example products for testing.

5. **Run the application**
```
   php artisan serve
```

## Mail Configuration

The project uses Laravel’s Mail system.
For local testing, you may use:

- Mailpit

- Log driver

Example:
```
MAIL_MAILER=log
```

## Scheduler

The daily sales report job is registered in the Laravel scheduler.

Laravel scheduler requires a cron entry:
```
* * * * * php artisan schedule:run
```

## Authentication

Laravel’s built-in authentication (via starter kit) is used.

- Cart and orders are tied to the authenticated user
- Guests are prompted to log in before adding items to the cart

## Notes

- This project intentionally avoids overengineering (Redis, supervisors, payment gateways)
- The focus is on clean structure, correct domain logic, and Laravel best practices
- All business-critical operations (checkout, stock update) are wrapped in database transactions

## License

This project is provided as a technical demonstration.
