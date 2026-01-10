# NIGHTWING X1 - Drone Product Website

![NIGHTWING X1 Banner](https://images.unsplash.com/photo-1473968512647-3e447244af8f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80)

A modern, responsive drone product website built with Laravel, Blade templates, Tailwind CSS, and MySQL. This project showcases the premium NIGHTWING X1 drone with stunning animations and interactive features.

🌐 **Live Demo:** [drone.free.nf](http://drone.free.nf)

## 🚀 Features

### 📱 Core Pages
- **Home/Landing Page** - Hero section with product showcase and animations
- **Specifications Page** - Detailed technical specs with interactive elements
- **Gallery Page** - Media showcase with lightbox and filtering
- **Pricing Page** - Bundle options with shopping cart functionality
- **404 Error Page** - Custom error page with animations

### 💫 Key Features
- **Dark Tech Aesthetic** - Modern black theme with neon accents
- **Responsive Design** - Fully optimized for all devices
- **Animations & Transitions** - Smooth scroll, hover effects, and page transitions
- **Interactive Elements** - Filtering, lightbox, shopping cart, calculators
- **MySQL Database** - Product data, user management, and order tracking
- **Laravel Features** - MVC architecture, Blade templating, Eloquent ORM

## 🛠️ Technology Stack

### Backend
- **PHP 8.1+** - Server-side programming language
- **Laravel 10.x** - PHP framework (MVC architecture)
- **MySQL 8.0+** - Database management system
- **Eloquent ORM** - Database abstraction layer

### Frontend
- **Tailwind CSS 3.3+** - Utility-first CSS framework
- **Blade Templates** - Laravel's templating engine
- **JavaScript (ES6+)** - Interactive functionality
- **Font Awesome 6** - Icon library
- **Google Fonts** - Typography (Inter, Orbitron, Cinzel)

### Tools & Services
- **Composer** - PHP dependency manager
- **NPM** - Package management
- **Git** - Version control
- **cPanel** - Hosting control panel
- **GitHub** - Code repository

## 📁 Project Structure

```
drone-website/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php
│   │   │   ├── ProductController.php
│   │   │   ├── GalleryController.php
│   │   │   └── CartController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── Product.php
│   │   ├── Order.php
│   │   └── User.php
│   └── View/
│       └── Components/
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php
│   │   ├── home/
│   │   │   └── index.blade.php
│   │   ├── specs/
│   │   │   └── index.blade.php
│   │   ├── gallery/
│   │   │   └── index.blade.php
│   │   ├── pricing/
│   │   │   └── index.blade.php
│   │   └── errors/
│   │       └── 404.blade.php
│   └── css/
│       └── app.css
├── public/
│   ├── css/
│   ├── js/
│   └── images/
├── database/
│   ├── migrations/
│   │   ├── 2023_create_products_table.php
│   │   ├── 2023_create_orders_table.php
│   │   └── 2023_create_users_table.php
│   └── seeders/
│       └── ProductSeeder.php
├── routes/
│   └── web.php
├── .env.example
├── composer.json
├── package.json
├── tailwind.config.js
└── README.md
```

## 🚀 Installation & Setup

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL 8.0 or higher
- Node.js & NPM
- Git

### Step 1: Clone the Repository
```bash
git clone https://github.com/yourusername/nightwing-x1-drone.git
cd nightwing-x1-drone
```

### Step 2: Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install

# Build assets
npm run build
```

### Step 3: Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 4: Database Setup
```bash
# Create database
mysql -u root -p
CREATE DATABASE nightwing_drone;

# Update .env file with database credentials
DB_DATABASE=nightwing_drone
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Run migrations and seeders
php artisan migrate
php artisan db:seed
```

### Step 5: Start Development Server
```bash
# Run the development server
php artisan serve

# Or with specific host and port
php artisan serve --host=0.0.0.0 --port=8000
```

Visit `http://localhost:8000` to see the application running.

## 🎨 Customization

### Colors & Theme
Edit `tailwind.config.js` to modify the color scheme:
```javascript
theme: {
  extend: {
    colors: {
      'onyx': '#0a0a0a',
      'charcoal': '#1a1a1a',
      'gunmetal': '#2a2a2a',
      'electric': '#00F5FF',
      'neon': '#FF00FF',
    }
  }
}
```

### Animations
Custom animations are defined in `tailwind.config.js` under the `extend.animation` section.

### Database Content
Edit `database/seeders/ProductSeeder.php` to modify product data, pricing, and specifications.

## 📱 Pages Overview

### 1. Home Page (`/`)
- Hero section with animated drone showcase
- Feature highlights with hover effects
- Technical specifications overview
- Call-to-action buttons

### 2. Specifications Page (`/specs`)
- Detailed technical specifications
- Interactive comparison tables
- Expandable sections
- Downloadable documentation

### 3. Gallery Page (`/gallery`)
- Filterable media gallery
- Lightbox functionality
- Category-based organization
- Download options for media

### 4. Pricing Page (`/pricing`)
- Bundle options with pricing
- Interactive shopping cart
- Financing calculator
- FAQ section
- Comparison table

### 5. 404 Error Page
- Custom animated error page
- Search functionality
- Helpful navigation links

## 🗄️ Database Schema

### Products Table
```sql
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255),
    description TEXT,
    price DECIMAL(10, 2),
    category ENUM('drone', 'accessory', 'bundle'),
    specifications JSON,
    images JSON,
    stock INT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Orders Table
```sql
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    total_amount DECIMAL(10, 2),
    status ENUM('pending', 'processing', 'shipped', 'delivered'),
    items JSON,
    shipping_address TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Users Table
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255),
    email VARCHAR(255) UNIQUE,
    password VARCHAR(255),
    role ENUM('customer', 'admin'),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

## 🔧 API Endpoints

### Product Endpoints
```php
// Get all products
GET /api/products

// Get single product
GET /api/products/{id}

// Get products by category
GET /api/products/category/{category}

// Create order
POST /api/orders
```

## 🎯 Performance Optimizations

- **Laravel Caching**: Redis/Memcached for database queries
- **Asset Optimization**: Minified CSS/JS in production
- **Image Optimization**: WebP format with fallbacks
- **Lazy Loading**: Images and components loaded on demand
- **Database Indexing**: Optimized queries with proper indexes

## 🔒 Security Features

- **CSRF Protection**: Laravel built-in CSRF tokens
- **SQL Injection Prevention**: Eloquent ORM parameter binding
- **XSS Protection**: Blade template escaping
- **Input Validation**: Form request validation
- **Secure Authentication**: Laravel Sanctum for API auth

## 📈 SEO Optimization

- **Meta Tags**: Dynamic title, description, and Open Graph tags
- **Structured Data**: Product schema markup
- **Sitemap**: Dynamic XML sitemap generation
- **Mobile-Friendly**: Responsive design for all devices
- **Fast Loading**: Optimized assets and lazy loading

## 🧪 Testing

```bash
# Run PHPUnit tests
php artisan test

# Run feature tests
php artisan test --testsuite=Feature

# Run browser tests
php artisan dusk
```

## 🚀 Deployment to cPanel

### Step 1: Prepare for Production
```bash
# Generate optimized assets
npm run production

# Clear cache
php artisan optimize:clear

# Generate application key (if not done)
php artisan key:generate --force
```

### Step 2: Upload to cPanel
1. Compress the project (excluding node_modules and vendor)
2. Upload via cPanel File Manager
3. Extract to public_html or subdirectory
4. Set proper permissions (755 for directories, 644 for files)

### Step 3: Configure cPanel
1. Create MySQL database and user
2. Import database schema if needed
3. Update `.env` file with production credentials
4. Set document root if using subdirectory

### Step 4: Final Steps
```bash
# Run in cPanel terminal
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 📝 Environment Variables

```env
APP_NAME=NIGHTWING_X1
APP_ENV=production
APP_KEY=base64:...
APP_DEBUG=false
APP_URL=https://drone.free.nf

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- [Laravel](https://laravel.com) - The PHP Framework For Web Artisans
- [Tailwind CSS](https://tailwindcss.com) - A utility-first CSS framework
- [Unsplash](https://unsplash.com) - Beautiful free images
- [Font Awesome](https://fontawesome.com) - Icons
- [Google Fonts](https://fonts.google.com) - Typography

## 📧 Contact

Project Link: [https://github.com/mohimanul15/laravel-drone-project](https://github.com/mohimanul15/laravel-drone-project)

Live Demo: [http://drone.free.nf](http://drone.free.nf)

---

**⭐ Star this repository if you found it useful!**

Built with ❤️ using Laravel, Blade, Tailwind CSS, and MySQL.