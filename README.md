# Payment Task

A small PHP and MySQL checkout that creates a payment with the Gate-E API and shows the result.

## Requirements
PHP, MySQL, phpMyAdmin (I used MAMP).

## Setup
1. Copy `config.example.php` to `config.php` and fill in your database details and API settings.
2. Create a database named `payment_task` and import `payment_task.sql`.
3. Open `index.php` in the browser.

## How it works
1. The customer fills the form in `index.php`.
2. After clicking Pay Now, the customer is saved in the database and the Gate-E payment page opens in an iframe on the same page.
3. `callback.php` checks the payment with the API and shows the payment status on the same page.
4. `payments.php` lists all payments. The View button opens a modal with details from the database and from the gateway API.

## Test data
Card: 1111 2222 3333 4444, expiry 12/30. CVV 123 = success, CVV 999 = failure.

## Notes
- `config.php` is not uploaded because it has the private API key.