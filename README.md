# User & Product Management System with Authentication and Auditing

A complete web application built with Laravel that provides secure user and product management with automatic audit logging.

## Features

- 🔐 **Authentication System** - Secure login/logout with Laravel Jetstream
- 👥 **User Management** - Full CRUD operations with role-based access (Admin/User)
- 📦 **Product Management** - Complete product catalog with image upload to Cloudinary
- 📊 **Audit Logging** - Automatic tracking of all create, update, and delete operations
- 🎨 **Modern UI** - Responsive design with Tailwind CSS

## Tech Stack

- **Backend**: Laravel 11.x
- **Frontend**: Livewire, Alpine.js, Tailwind CSS
- **Authentication**: Laravel Jetstream
- **Database**: MySQL/PostgreSQL/SQLite
- **Image Storage**: Cloudinary
- **Audit Package**: owen-it/laravel-auditing

## Quick Start

### Prerequisites

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL/PostgreSQL/SQLite

### Installation

1. **Install dependencies**
```bash
composer install
npm install
```

2. **Configure environment**
```bash
cp .env.example .env
# Edit .env with your database and Cloudinary credentials
```

3. **Setup application**
```bash
php artisan key:generate
php artisan migrate
php artisan db:seed --class=AdminUserSeeder
npm run build
```

4. **Start server**
```bash
php artisan serve
```

Visit: http://localhost:8000

## Default Credentials

**Admin Account**
- Email: `admin@admin.com`
- Password: `password`

**User Account**
- Email: `user@user.com`
- Password: `password`

## Main Features

### User Management
- Create, read, update, and delete users
- Role assignment (Admin/User)
- Password encryption with bcrypt
- Email validation and uniqueness
- Prevent self-deletion

### Product Management
- Complete CRUD operations
- Image upload to Cloudinary
- Support for JPEG, PNG, JPG, GIF (max 2MB)
- Price validation (up to 999,999,999.99)
- Product details with name, description, price, and image

### Audit System
- Automatic logging of all operations
- Track user actions with timestamp
- Record old and new values for updates
- Filter by user, event type, model, and IP address
- View detailed audit trails
- Immutable audit records

### Dashboard
- System statistics (total users, products, audits)
- Recent activity feed
- Quick access to main features
- User-friendly interface

## Routes

### Users
- `GET /users` - List all users
- `GET /users/create` - Create user form
- `GET /users/{id}` - View user details
- `GET /users/{id}/edit` - Edit user form
- `DELETE /users/{id}` - Delete user

### Products
- `GET /products` - List all products
- `GET /products/create` - Create product form
- `GET /products/{id}` - View product details
- `GET /products/{id}/edit` - Edit product form
- `DELETE /products/{id}` - Delete product

### Audits
- `GET /audits` - View audit logs with filters

## Project Structure

```
app/
├── Http/Controllers/
│   ├── UsersController.php
│   ├── ProductController.php
│   └── AuditController.php
└── Models/
    ├── User.php
    ├── Product.php
    └── Audit.php

resources/views/
├── users/
├── products/
└── audits/

database/
├── migrations/
└── seeders/
```

## Security Features

- ✅ Authentication required for all protected routes
- ✅ Password hashing with bcrypt
- ✅ CSRF protection on forms
- ✅ Server-side validation
- ✅ Role-based access control
- ✅ File upload validation
- ✅ Complete audit trail

## Documentation

For detailed documentation in Spanish, see [DOCUMENTATION.md](DOCUMENTATION.md)

## License

MIT License

## Author

Developed as an educational project for RIWI.


## Author

Developed as an educational project for RIWI.

