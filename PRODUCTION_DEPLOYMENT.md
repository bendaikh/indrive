# Production Deployment Guide - InDrive Clone

## ✅ Files Created for Production

### Root Directory Files
1. **index.php** - Main entry point that loads Laravel from root
2. **.htaccess** - Apache configuration with security rules and redirects to public folder

## 🚀 Production Deployment Checklist

### 1. Server Requirements
- PHP >= 8.2
- MySQL >= 8.0
- Apache with mod_rewrite enabled
- Composer installed

### 2. Environment Configuration

Update your `.env` file for production:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=your-production-host
DB_PORT=3306
DB_DATABASE=your-production-database
DB_USERNAME=your-production-username
DB_PASSWORD=your-secure-password
```

### 3. Pre-Deployment Commands

Run these commands before deploying:

```bash
# Install production dependencies
composer install --optimize-autoloader --no-dev

# Generate application key (if not already set)
php artisan key:generate

# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Build frontend assets
npm install
npm run build
```

### 4. File Permissions

Set proper permissions:

```bash
# Storage and cache folders need write access
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# Web server user should own the files
chown -R www-data:www-data /path/to/your/app
```

### 5. Apache Configuration

#### Option A: Root Directory Setup (Current)
Your app is now configured to work from the root directory. When users visit `yourdomain.com`, Apache will automatically redirect to the `public` folder internally.

#### Option B: Public Folder as Document Root (Recommended)
For better security, set your Apache VirtualHost DocumentRoot to the `public` folder:

```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    DocumentRoot /path/to/indrive/public

    <Directory /path/to/indrive/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/indrive-error.log
    CustomLog ${APACHE_LOG_DIR}/indrive-access.log combined
</VirtualHost>
```

### 6. Security Measures

✅ Already Implemented:
- `.env` file protection
- Hidden files protection
- Directory listing disabled
- Security headers configured
- Sensitive files blocked

Additional recommendations:
- Use HTTPS (SSL certificate)
- Enable firewall
- Keep PHP and dependencies updated
- Regular backups
- Enable CSRF protection (Laravel default)

### 7. Database Migration

On production server:

```bash
# Run migrations
php artisan migrate --force

# (Optional) Seed data
php artisan db:seed --force
```

### 8. Troubleshooting

**500 Internal Server Error:**
- Check Apache error logs
- Verify file permissions
- Clear all caches: `php artisan optimize:clear`
- Check `.env` configuration

**404 Not Found:**
- Ensure mod_rewrite is enabled: `sudo a2enmod rewrite`
- Restart Apache: `sudo systemctl restart apache2`
- Verify `.htaccess` files exist

**Database Connection Error:**
- Verify database credentials in `.env`
- Check database server is running
- Verify host allows remote connections

## 📁 Directory Structure

```
indrive/
├── .env                    # Environment configuration (protected)
├── .htaccess              # Root Apache config (redirects to public)
├── index.php              # Root entry point
├── public/                # Public assets
│   ├── .htaccess         # Public folder Apache config
│   └── index.php         # Public entry point
├── app/                   # Application code
├── config/                # Configuration files
├── database/              # Migrations and seeds
├── routes/                # Route definitions
├── storage/               # Logs and cache (needs write permission)
└── vendor/                # Composer dependencies
```

## 🔒 Security Headers Configured

- `X-Content-Type-Options: nosniff` - Prevents MIME sniffing
- `X-Frame-Options: SAMEORIGIN` - Prevents clickjacking
- `X-XSS-Protection: 1; mode=block` - XSS protection

## 📝 Post-Deployment

1. Test all routes and functionality
2. Monitor error logs
3. Set up automated backups
4. Configure monitoring/alerting
5. Document any environment-specific configurations

## 🆘 Support

For issues, check:
- Laravel logs: `storage/logs/laravel.log`
- Apache logs: `/var/log/apache2/error.log`
- PHP error logs: Check `php.ini` for location

---

**Note:** Always test in a staging environment before deploying to production!
