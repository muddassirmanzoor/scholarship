#!/bin/bash

echo "🚀 Setting up Scholarship Management System..."

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "❌ PHP is not installed. Please install PHP 8.1+ first."
    exit 1
fi

# Check if Composer is installed
if ! command -v composer &> /dev/null; then
    echo "❌ Composer is not installed. Please install Composer first."
    exit 1
fi

# Check if Node.js is installed
if ! command -v node &> /dev/null; then
    echo "❌ Node.js is not installed. Please install Node.js first."
    exit 1
fi

echo "✅ Prerequisites check passed"

# Install PHP dependencies
echo "📦 Installing PHP dependencies..."
composer install --no-interaction

# Install Node.js dependencies
echo "📦 Installing Node.js dependencies..."
npm install

# Copy environment file
if [ ! -f .env ]; then
    echo "📝 Creating environment file..."
    cp .env.example .env
    php artisan key:generate
    echo "✅ Environment file created and configured"
else
    echo "✅ Environment file already exists"
fi

# Database setup
echo "🗄️ Setting up database..."
read -p "Do you want to run migrations? (y/n): " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    php artisan migrate
    echo "✅ Database migrations completed"
fi

# Database seeding
echo "🌱 Setting up sample data..."
read -p "Do you want to seed the database with sample data? (y/n): " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    php artisan db:seed
    echo "✅ Database seeded with sample data"
fi

# Build assets
echo "🔨 Building frontend assets..."
npm run build

# Set permissions
echo "🔐 Setting file permissions..."
chmod -R 775 storage bootstrap/cache

echo ""
echo "🎉 Setup completed successfully!"
echo ""
echo "📋 Next steps:"
echo "1. Configure your database connection in .env file"
echo "2. Run: php artisan serve"
echo "3. Open http://localhost:8000 in your browser"
echo ""
echo "🔑 Default admin credentials:"
echo "   Email: admin@scholarship.com"
echo "   Password: password"
echo ""
echo "📚 For more information, check the README.md file" 