# Food Website - Laravel Food Ordering System

A modern, feature-rich food ordering web application built with Laravel 12, featuring role-based authentication, order management, and a sleek dark-themed UI.

## 🚀 Features

- **User Authentication & Authorization**
  - Role-based access control (Admin, Delivery, User)
  - Secure login and registration system
  - Session management with CSRF protection

- **Food Management**
  - Browse food items by categories
  - Add items to cart with quantity selection
  - Edit cart quantities
  - Place and track orders

- **Admin Panel**
  - CRUD operations for food items
  - Category management
  - Image upload for food items
  - Order management and assignment
  - User management

- **Delivery Dashboard**
  - View assigned orders
  - Update order status
  - Track deliveries

- **Modern UI/UX**
  - Premium dark theme
  - Responsive design
  - Smooth animations and transitions
  - Glassmorphism effects

## 📋 Prerequisites

Before you begin, ensure you have the following installed on your system:

- **PHP** >= 8.2
- **Composer** (latest version)
- **Node.js** >= 18.x and **npm**
- **SQLite** (comes with PHP)
- **Git**

### Checking Prerequisites

```bash
# Check PHP version
php -v

# Check Composer
composer --version

# Check Node.js and npm
node -v
npm -v
```

## 🛠️ Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/cyborg58-2003/Food-Website-.git
cd Food-Website-
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Node.js Dependencies

```bash
npm install
```

### 4. Environment Configuration

Copy the example environment file and configure it:

```bash
# On Windows (PowerShell)
copy .env.example .env

# On Linux/Mac
cp .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Database Setup

The application uses SQLite by default. Create the database file:

```bash
# On Windows (PowerShell)
New-Item -ItemType File -Path database\database.sqlite -Force

# On Linux/Mac
touch database/database.sqlite
```

### 7. Run Database Migrations

```bash
php artisan migrate
```

### 8. Create Storage Symlink

Link the storage directory for public file access:

```bash
php artisan storage:link
```

### 9. Set Proper Permissions (Linux/Mac only)

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 10. Build Frontend Assets

```bash
npm run build
```

## 🚀 Running the Application

### Development Mode

You can run the application in development mode using one of these methods:

#### Option 1: Using Laravel's Built-in Server

```bash
# Terminal 1: Start Laravel server
php artisan serve

# Terminal 2: Start Vite dev server (for hot reload)
npm run dev
```

The application will be available at `http://localhost:8000`

#### Option 2: Using XAMPP

1. Copy the project to `C:\xampp\htdocs\Food_website`
2. Start Apache from XAMPP Control Panel
3. Run Vite dev server: `npm run dev`
4. Access via `http://localhost/Food_website/public`

#### Option 3: Using Composer Script (Recommended)

```bash
composer run dev
```

This will start the server, queue worker, logs, and Vite dev server concurrently.

### Production Mode

```bash
# Build assets for production
npm run build

# Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start server
php artisan serve
```

## 👤 Default User Accounts

After running migrations, you may need to create user accounts. You can do this through the registration page or by using Laravel Tinker:

```bash
php artisan tinker
```

Then create users:

```php
// Create Admin User
$admin = new App\Models\User();
$admin->name = 'Admin';
$admin->email = 'admin@food.com';
$admin->password = bcrypt('password');
$admin->usertype = 'admin';
$admin->save();

// Create Delivery User
$delivery = new App\Models\User();
$delivery->name = 'Delivery';
$delivery->email = 'delivery@food.com';
$delivery->password = bcrypt('password');
$delivery->usertype = 'delivery';
$delivery->save();

// Create Regular User
$user = new App\Models\User();
$user->name = 'User';
$user->email = 'user@food.com';
$user->password = bcrypt('password');
$user->usertype = 'user';
$user->save();
```

## 📁 Project Structure

```
Food_website/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── HomeController.php      # Main application logic
│   │       └── AdminController.php     # Admin panel logic
│   └── Models/                         # Eloquent models
├── database/
│   ├── migrations/                     # Database migrations
│   └── database.sqlite                 # SQLite database file
├── public/
│   ├── foodimage/                      # Uploaded food images
│   ├── categoryimage/                  # Category images
│   └── index.php                       # Application entry point
├── resources/
│   ├── views/                          # Blade templates
│   │   ├── admin/                      # Admin views
│   │   ├── delivery/                   # Delivery views
│   │   └── home/                       # User views
│   └── css/                            # Stylesheets
├── routes/
│   └── web.php                         # Application routes
└── storage/                            # File storage
```

## 🔧 Configuration

### Database Configuration

The application uses SQLite by default. To use MySQL instead, update your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=food_website
DB_USERNAME=root
DB_PASSWORD=
```

Then run migrations:

```bash
php artisan migrate:fresh
```

### Mail Configuration

To enable email notifications, configure your mail settings in `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Session Configuration

The application uses database sessions. Ensure this is set in `.env`:

```env
SESSION_DRIVER=database
SESSION_LIFETIME=120
```

## 🧪 Testing

Run the test suite:

```bash
composer test
```

Or using PHPUnit directly:

```bash
./vendor/bin/phpunit
```

## 📝 Common Issues & Troubleshooting

### Issue: "Class not found" errors

**Solution:** Clear and regenerate autoload files

```bash
composer dump-autoload
php artisan clear-compiled
php artisan config:clear
php artisan cache:clear
```

### Issue: Permission denied errors

**Solution:** Set proper permissions (Linux/Mac)

```bash
chmod -R 775 storage bootstrap/cache
```

### Issue: Database connection errors

**Solution:** Ensure database file exists and has proper permissions

```bash
# Windows
New-Item -ItemType File -Path database\database.sqlite -Force

# Linux/Mac
touch database/database.sqlite
chmod 664 database/database.sqlite
```

### Issue: Images not displaying

**Solution:** Create storage symlink

```bash
php artisan storage:link
```

### Issue: CSS/JS not loading

**Solution:** Rebuild frontend assets

```bash
npm run build
```

## 🔐 Security

- All routes are protected with CSRF tokens
- Passwords are hashed using bcrypt
- Role-based middleware protects admin and delivery routes
- SQL injection prevention through Eloquent ORM
- XSS protection through Blade templating

## 📚 Additional Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Laravel 12 Release Notes](https://laravel.com/docs/12.x/releases)
- [Blade Templates](https://laravel.com/docs/blade)
- [Eloquent ORM](https://laravel.com/docs/eloquent)

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 👨‍💻 Author

**Hamza Tariq**
- GitHub: [@cyborg58-2003](https://github.com/cyborg58-2003)

## 🙏 Acknowledgments

- Laravel Framework
- Bootstrap for UI components
- All contributors and testers

---

**Note:** This is a learning project built for educational purposes. For production use, ensure proper security audits and testing.
