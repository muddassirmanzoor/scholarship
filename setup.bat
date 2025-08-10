@echo off
echo 🚀 Setting up Scholarship Management System...

REM Check if PHP is installed
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ PHP is not installed. Please install PHP 8.1+ first.
    pause
    exit /b 1
)

REM Check if Composer is installed
composer --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ Composer is not installed. Please install Composer first.
    pause
    exit /b 1
)

REM Check if Node.js is installed
node --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ Node.js is not installed. Please install Node.js first.
    pause
    exit /b 1
)

echo ✅ Prerequisites check passed

REM Install PHP dependencies
echo 📦 Installing PHP dependencies...
composer install --no-interaction

REM Install Node.js dependencies
echo 📦 Installing Node.js dependencies...
npm install

REM Copy environment file
if not exist .env (
    echo 📝 Creating environment file...
    copy .env.example .env
    php artisan key:generate
    echo ✅ Environment file created and configured
) else (
    echo ✅ Environment file already exists
)

REM Database setup
echo 🗄️ Setting up database...
set /p run_migrations="Do you want to run migrations? (y/n): "
if /i "%run_migrations%"=="y" (
    php artisan migrate
    echo ✅ Database migrations completed
)

REM Database seeding
echo 🌱 Setting up sample data...
set /p run_seeds="Do you want to seed the database with sample data? (y/n): "
if /i "%run_seeds%"=="y" (
    php artisan db:seed
    echo ✅ Database seeded with sample data
)

REM Build assets
echo 🔨 Building frontend assets...
npm run build

echo.
echo 🎉 Setup completed successfully!
echo.
echo 📋 Next steps:
echo 1. Configure your database connection in .env file
echo 2. Run: php artisan serve
echo 3. Open http://localhost:8000 in your browser
echo.
echo 🔑 Default admin credentials:
echo    Email: admin@scholarship.com
echo    Password: password
echo.
echo 📚 For more information, check the README.md file
pause 