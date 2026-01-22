# Coffee Valley

## How to Run

1. Make sure that PHP, Composer, and SQLite is installed on the system.
2. Install dependencies

```bash
composer install
```

3. Copy environment file

```bash
cp .env.example .env
```

4. Generate application key

```bash
php artisan key:generate
```

5. Run database migration

```bash
php artisan migrate
```

6. Start the development server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Assumptions

1. No user registration (users are already exist in the database). They can only be created manually from the app console at the moment.
2. No ways to update the catalogue yet (catalogues are pre-inserted to the database). They can only be created manually from the app console at the moment.
3. No sophisticated validations (most of the form fields only use `required` rule)
4. In file upload feature, there is no validation for file type yet

## What can be improved

1. Add user registration form
2. Add create/update/delete forms for modify the beans catalogue
3. Add more validations to the forms (phone format, max length, etc.)
4. Add validation to uploaded file type
