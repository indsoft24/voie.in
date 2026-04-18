# Voie E-Commerce Platform - Setup Guide

## Overview
A complete e-commerce platform for kitchen and bathroom fittings, built with Laravel. Features include:
- Product listing and detail pages (similar to Ruhe India)
- Shopping cart functionality
- Admin panel for product management
- Customer authentication
- Order management

## Installation Steps

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup
Update your `.env` file with database credentials, then run:
```bash
php artisan migrate
php artisan db:seed
```

### 4. Storage Link
Create a symbolic link for storage:
```bash
php artisan storage:link
```

### 5. Build Assets
```bash
npm run build
# or for development
npm run dev
```

### 6. Start Server
```bash
php artisan serve
```

## Default Credentials

### Admin Account
- Email: `admin@voie.com`
- Password: `password`

### Customer Account
- Email: `customer@voie.com`
- Password: `password`

## Features Implemented

### Frontend
- ✅ Home page with hero section, shop by area, best sellers, and new arrivals
- ✅ Product listing page with filters (price, category, color, material)
- ✅ Product detail page with image gallery, specifications, and related products
- ✅ Shopping cart with quantity management
- ✅ User authentication (login/register)
- ✅ Responsive design

### Admin Panel
- ✅ Dashboard with statistics
- ✅ Product management (CRUD)
- ✅ Order management
- ✅ Admin middleware protection

### Database Structure
- Categories
- Areas (Toilet, Kitchen, Shower, Grooming)
- Products with full attributes
- Product Images
- Cart Items
- Orders and Order Items
- Users with role-based access

## Routes

### Frontend
- `/` - Home page
- `/products` - Product listing
- `/products/area/{slug}` - Products by area
- `/products/{slug}` - Product detail
- `/cart` - Shopping cart
- `/login` - Login page
- `/register` - Registration page

### Admin
- `/admin/dashboard` - Admin dashboard
- `/admin/products` - Product management
- `/admin/orders` - Order management

## Next Steps

1. **Add Product Images**: Upload product images to `storage/app/public/products/`
2. **Configure Payment Gateway**: Integrate payment processing
3. **Email Notifications**: Set up order confirmation emails
4. **Search Functionality**: Enhance search with better algorithms
5. **Reviews System**: Add customer reviews and ratings
6. **Wishlist**: Implement wishlist functionality
7. **Checkout Process**: Complete checkout flow

## Notes

- Product images should be uploaded through the admin panel
- Make sure to set proper file permissions for storage directory
- The application uses SQLite by default, but can be configured for MySQL/PostgreSQL

