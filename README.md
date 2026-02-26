# InDrive Clone - Ride Hailing Platform Backend

A complete Laravel-based backend system for a ride-hailing platform similar to inDrive, featuring a robust API for mobile applications and a comprehensive web admin panel.

## 🚀 Features

### Core Functionality
- **User Management**: Support for three roles (Admin, Driver, Client)
- **Driver Approval System**: Admin can approve, reject, or suspend drivers
- **Real-time Driver Availability**: Drivers can toggle online/offline status
- **Ride Management**: Complete ride lifecycle (request, accept, start, complete, cancel)
- **Wallet System**: Driver earnings and transaction management
- **Commission System**: Configurable commission percentage
- **Vehicle Management**: Drivers can register multiple vehicles

### API Features
- RESTful API endpoints for mobile apps
- Laravel Sanctum authentication
- Comprehensive request validation
- Structured JSON responses
- Role-based access control

### Admin Panel Features
- Dashboard with key statistics
- User management
- Driver approval workflow
- Ride monitoring
- System settings configuration
- Modern, responsive UI

## 📋 Requirements

- PHP 8.2 or higher
- Composer
- SQLite (or MySQL/PostgreSQL)
- Node.js & NPM (for assets)

## 🛠️ Installation

### 1. Clone the repository
```bash
cd indrive
```

### 2. Install dependencies
```bash
composer install
```

### 3. Configure environment
The `.env` file should already be configured. Verify the database settings:
```env
DB_CONNECTION=sqlite
```

### 4. Generate application key
```bash
php artisan key:generate
```

### 5. Run migrations
```bash
php artisan migrate
```

### 6. Seed the database
```bash
php artisan db:seed
```

This will create:
- Admin user: `admin@indrive.com` / `password123`
- Default system settings

### 7. Start the development server
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## 📚 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/              # API controllers for mobile apps
│   │   │   ├── AuthController.php
│   │   │   ├── RideController.php
│   │   │   ├── DriverController.php
│   │   │   └── WalletController.php
│   │   └── Admin/            # Admin panel controllers
│   │       ├── DashboardController.php
│   │       ├── UserController.php
│   │       ├── DriverManagementController.php
│   │       ├── RideManagementController.php
│   │       └── SettingsController.php
│   ├── Middleware/           # Custom middleware
│   ├── Requests/             # Form request validation
│   └── Resources/            # API resources
├── Models/                   # Eloquent models
│   ├── User.php
│   ├── DriverProfile.php
│   ├── Vehicle.php
│   ├── Ride.php
│   ├── Wallet.php
│   ├── Transaction.php
│   └── SystemSetting.php
└── Services/                 # Business logic
    ├── RideService.php
    └── WalletService.php

database/
├── migrations/               # Database migrations
└── seeders/                  # Database seeders

routes/
├── api.php                   # API routes for mobile
└── web.php                   # Web routes for admin

resources/
└── views/
    ├── layouts/
    │   └── admin.blade.php   # Admin layout
    └── admin/                # Admin views
        ├── dashboard.blade.php
        ├── users/
        ├── drivers/
        ├── rides/
        └── settings/
```

## 🔐 Authentication

### Admin Panel
Access the admin panel at: `http://localhost:8000/admin/dashboard`

**Default credentials:**
- Email: `admin@indrive.com`
- Password: `password123`

### API Authentication
The API uses Laravel Sanctum for token-based authentication.

1. Register or login via API
2. Use the returned token in subsequent requests
3. Include token in Authorization header: `Bearer YOUR_TOKEN`

## 📖 API Documentation

Complete API documentation is available in `API_DOCUMENTATION.md`

### Quick API Overview

**Base URL:** `http://localhost:8000/api`

**Key Endpoints:**
- `POST /register` - Register new user
- `POST /login` - User login
- `GET /me` - Get current user
- `POST /rides` - Create ride (Client)
- `GET /rides/available` - Get available rides (Driver)
- `POST /rides/{id}/accept` - Accept ride (Driver)
- `POST /rides/{id}/complete` - Complete ride (Driver)
- `GET /wallet` - Get wallet info
- `POST /driver/toggle-online` - Toggle driver status

## 🗄️ Database Schema

### Key Tables
- `users` - User accounts (admin, driver, client)
- `driver_profiles` - Driver-specific information
- `vehicles` - Driver vehicles
- `rides` - Ride records
- `wallets` - User wallet balances
- `transactions` - Financial transactions
- `system_settings` - Configurable system settings

## 🎯 User Roles

### Admin
- Full access to admin panel
- Manage users and drivers
- Approve/reject driver applications
- View all rides and statistics
- Configure system settings

### Driver
- API access only (mobile app)
- Must be approved by admin
- Can toggle online/offline
- Accept and complete rides
- View earnings and wallet

### Client
- API access only (mobile app)
- Create ride requests
- View ride history
- Cancel rides

## 🔧 Configuration

### Commission Settings
Configure commission percentage in Admin Panel → Settings

Default: 10%

### Other Settings
- App name
- Support email/phone
- Minimum withdrawal amount
- Maximum search radius

## 🚦 Ride Status Flow

```
pending → accepted → started → completed
  ↓
cancelled (can happen at any stage before completion)
```

## 👥 Driver Status Flow

```
pending → approved (can go online/offline)
  ↓            ↓
rejected    suspended
```

## 💰 Commission System

When a ride is completed:
1. Final price is confirmed
2. Commission is calculated (percentage * final price)
3. Driver earnings = Final price - Commission
4. Driver wallet is credited with earnings
5. Transaction is recorded

## 🔒 Security Features

- Password hashing with bcrypt
- API token authentication
- Role-based middleware
- CSRF protection
- Input validation
- SQL injection prevention (Eloquent ORM)

## 🧪 Testing

Run the test suite:
```bash
php artisan test
```

## 🔄 Future Enhancements

The system architecture supports future additions:
- Real-time updates via WebSockets/Pusher
- Push notifications
- Payment gateway integration (Stripe, PayPal)
- Ratings and reviews
- In-app chat
- Geolocation-based driver search
- Multiple payment methods
- Ride scheduling
- Promo codes and discounts
- Trip insurance

## 📝 API Response Format

### Success Response
```json
{
  "success": true,
  "message": "Operation successful",
  "data": { }
}
```

### Error Response
```json
{
  "success": false,
  "message": "Error message",
  "error": "Detailed error info"
}
```

## 🐛 Troubleshooting

### Migration Issues
```bash
php artisan migrate:fresh --seed
```

### Cache Issues
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

### Permission Issues
Make sure storage and bootstrap/cache directories are writable:
```bash
chmod -R 775 storage bootstrap/cache
```

## 📞 Support

For issues and questions:
- Email: support@indrive.com
- Phone: +1234567890

## 📄 License

This project is open-sourced software licensed under the MIT license.

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

---

**Version:** 1.0.0  
**Last Updated:** February 14, 2026  
**Framework:** Laravel 12.0  
**PHP Version:** 8.2+
