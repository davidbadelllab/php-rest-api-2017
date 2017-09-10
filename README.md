# PHP REST API

RESTful API built with PHP 7.1, PDO, and JWT authentication.

## Features

- ✅ RESTful endpoints (GET, POST, PUT, DELETE)
- ✅ JWT Token authentication
- ✅ MySQL database with PDO
- ✅ CORS headers configured
- ✅ JSON responses
- ✅ Input validation
- ✅ Error handling
- ✅ PSR-4 autoloading

## Requirements

- PHP 7.1+
- MySQL 5.7+
- Composer
- Apache with mod_rewrite

## Installation

```bash
# Install dependencies
composer install

# Configure database
cp .env.example .env
# Edit .env with your database credentials

# Import database
mysql -u root -p < database.sql

# Start server
php -S localhost:8000 -t public
```

## API Endpoints

### Authentication

```
POST /api/auth/register
POST /api/auth/login
```

### Users (Protected)

```
GET    /api/users
GET    /api/users/{id}
POST   /api/users
PUT    /api/users/{id}
DELETE /api/users/{id}
```

### Products (Protected)

```
GET    /api/products
GET    /api/products/{id}
POST   /api/products
PUT    /api/products/{id}
DELETE /api/products/{id}
```

## Example Requests

### Register User

```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "username": "johndoe",
    "email": "john@example.com",
    "password": "secret123"
  }'
```

### Login

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "secret123"
  }'
```

Response:
```json
{
  "success": true,
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
  "user": {
    "id": 1,
    "username": "johndoe",
    "email": "john@example.com"
  }
}
```

### Get Products (Authenticated)

```bash
curl -X GET http://localhost:8000/api/products \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

## PHP 7.1 Features Used

- Type declarations (scalar types, return types)
- Nullable types (?string)
- Void return type
- Class constant visibility
- Multi-catch exception handling
- Iterable pseudo-type

## Project Structure

```
php-rest-api-2017/
├── public/
│   └── index.php          # Entry point
├── src/
│   ├── config/
│   │   ├── Database.php   # PDO connection
│   │   └── Config.php     # App config
│   ├── controllers/
│   │   ├── AuthController.php
│   │   ├── UserController.php
│   │   └── ProductController.php
│   ├── models/
│   │   ├── User.php
│   │   └── Product.php
│   ├── middleware/
│   │   └── AuthMiddleware.php
│   └── Router.php
├── vendor/                # Composer dependencies
├── .htaccess
├── composer.json
└── database.sql
```

## Technologies

- PHP 7.1 (Scalar type hints, Return types, Nullable types)
- PDO (Prepared statements, MySQL)
- JWT (JSON Web Tokens)
- Composer (PSR-4 autoloading)

## Security

- Passwords hashed with `password_hash()` (bcrypt)
- Prepared statements (SQL injection prevention)
- JWT token validation
- CORS headers configured
- Input sanitization and validation

## Author

David Badell - 2017

## License

MIT
