# YeaTra Explore Invoice Generator

The original offline invoice remains at the project root as `index.html`.
The Laravel 11 application is in `backend/`; use it when invoices and customer
history must be stored in MySQL.

## Laravel setup

Requirements: PHP 8.2+, Composer, Node.js/npm, and MySQL.

1. Open a terminal in `backend/` and install the dependencies:

   ```powershell
   composer install
   npm.cmd install
   ```

2. Create `.env` if it does not exist:

   ```powershell
   Copy-Item .env.example .env
   ```

   The example is configured for XAMPP MySQL with the `yeartradb` database,
   `root` user, and an empty password. Create `yeartradb`, then set
   `INITIAL_ADMIN_USERNAME` and a unique `INITIAL_ADMIN_PASSWORD` (at least 12
   characters). Email remains an account detail and is not used to sign in.
   Public account registration is disabled.

3. Generate the application key, migrate, and seed the first staff account:

   ```powershell
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   ```

4. Build frontend assets and run the local server:

   ```powershell
   npm.cmd run build
   php artisan serve
   ```

5. Open `http://127.0.0.1:8000/login` and sign in with the initial staff
   username and password configured in `.env`.

The authenticated app starts on invoice history. Create invoices there to save
customer details, line items, discounts, deposits, notes, and generated invoice
numbers. A matching phone number reuses its customer record. Search/filter
invoices or open a customer profile to see previous invoices and balances.
Each invoice stores the entered customer name, phone, and address as a
historical snapshot, so later customer detail changes do not rewrite older
invoices.
`Save as PDF` saves the invoice first, then opens the browser print dialog for
the A4 invoice.

Uploaded company logo, KHQR, and seller signature images are stored on Laravel's
public disk. The browser must be online to use the authenticated backend; use
the root `index.html` when you need the standalone offline generator.
