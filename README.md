# Scholarship Management API

A comprehensive RESTful API for managing scholarship applications, awards, and cost tracking built with Laravel 12.

## 🚀 Features

### Core Features
- **User Management**: Admin and Student roles with authentication
- **Scholarship Programs**: Create, manage, and track scholarship opportunities
- **Application System**: Students can apply for scholarships with document uploads
- **Review Process**: Admin review and approval workflow with audit logs
- **Award Management**: Track approved applications and fund allocations

### Cost Tracking Features
- **Cost Categories**: Define expense types (tuition, stipend, travel, accommodation)
- **Budget Management**: Set and track planned budgets per scholarship and category
- **Fund Commitment**: Commit funds when approving awards
- **Disbursement Scheduling**: Plan and track payment schedules
- **Payment Processing**: Record actual disbursements with idempotency
- **Receipt Verification**: Upload and verify receipts against disbursements
- **Financial Reporting**: Generate comprehensive financial reports

## 🏗️ Architecture

The system follows clean architecture principles:

```
Controller → Service → Repository → Model
```

- **Controllers**: Handle HTTP requests and responses
- **Services**: Business logic and validation
- **Repositories**: Data access and database operations
- **Models**: Eloquent models with relationships
- **Policies**: Authorization rules
- **Resources**: API response formatting
- **Middleware**: Request filtering and authentication

## 📋 Requirements

- PHP 8.1+
- Laravel 12+
- MySQL 8.0+ or SQLite
- Composer
- Node.js & NPM (for frontend assets)

## 🛠️ Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd scholarship-api
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database configuration**
   ```bash
   # Update .env with your database credentials
   php artisan migrate
   php artisan db:seed
   ```

6. **Storage setup**
   ```bash
   php artisan storage:link
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   ```

## 🗄️ Database Schema

### Core Tables
- `users` - User accounts with roles (admin/student)
- `scholarships` - Scholarship programs and details
- `applications` - Student applications to scholarships
- `documents` - Uploaded application documents
- `review_logs` - Admin review actions and notes

### Cost Tracking Tables
- `cost_categories` - Expense categories (tuition, stipend, etc.)
- `scholarship_budgets` - Planned budgets per scholarship and category
- `application_awards` - Approved applications
- `application_award_allocations` - Fund commitments per category
- `disbursement_schedules` - Planned payment schedules
- `disbursements` - Actual payments (idempotent)
- `receipts` - Proof of spend documents
- `finance_logs` - Immutable financial audit trail

## 🔐 Authentication

The API uses Laravel Sanctum for token-based authentication.

### Endpoints
- `POST /api/register` - Register as a student
- `POST /api/login` - Login (both roles)
- `POST /api/logout` - Logout (requires authentication)

### Usage
Include the Bearer token in the Authorization header:
```
Authorization: Bearer {your_token}
```

## 📡 API Endpoints

### Public Endpoints
- `GET /api/scholarships` - List active scholarships
- `GET /api/scholarships/{id}` - View scholarship details

### Student Endpoints (Authenticated)
- `GET /api/profile` - View profile
- `PUT /api/profile` - Update profile
- `POST /api/applications` - Apply for scholarship
- `GET /api/my-applications` - View own applications
- `GET /api/applications/{id}` - View application details
- `GET /api/applications/{id}/logs` - View review logs
- `POST /api/applications/{id}/documents` - Upload documents
- `GET /api/my-awards` - View approved awards
- `GET /api/awards/{id}/disbursements` - View disbursements
- `GET /api/disbursements/{id}` - View disbursement details
- `POST /api/disbursements/{id}/receipts` - Upload receipts

### Admin Endpoints (Authenticated + Admin Middleware)
- `POST /api/scholarships` - Create scholarship
- `PUT /api/scholarships/{id}` - Update scholarship
- `DELETE /api/scholarships/{id}` - Delete scholarship
- `GET /api/admin/applications` - View all applications
- `GET /api/admin/applications/{id}` - View specific application
- `POST /api/admin/applications/{id}/review` - Review application
- `POST /api/admin/applications/{id}/award` - Create award
- `GET /api/users` - View all users
- `POST /api/users` - Create user

### Cost Management (Admin Only)
- `POST /api/admin/cost-categories` - Create cost category
- `GET /api/admin/cost-categories` - List cost categories
- `POST /api/admin/scholarships/{id}/budgets` - Set scholarship budgets
- `GET /api/admin/scholarships/{id}/budgets` - View scholarship budgets

### Disbursement Management (Admin Only)
- `POST /api/admin/awards/{id}/schedules` - Create disbursement schedule
- `POST /api/admin/disbursements/{id}/pay` - Mark disbursement as paid
- `GET /api/admin/disbursements` - View all disbursements

### Receipt Management (Admin Only)
- `POST /api/admin/receipts/{id}/verify` - Verify receipt

### Reports (Admin Only)
- `GET /api/admin/reports/scholarships/{id}` - Scholarship financial report
- `GET /api/admin/reports/awards/{id}` - Award financial report

## 📊 Financial Workflow

1. **Budget Planning**: Admins set planned budgets per scholarship and cost category
2. **Application Review**: Admins review and approve applications
3. **Award Creation**: Create awards with fund allocations per category
4. **Disbursement Scheduling**: Plan payment schedules for approved awards
5. **Payment Processing**: Record actual payments with idempotency
6. **Receipt Verification**: Students upload receipts, admins verify them
7. **Financial Reporting**: Generate reports showing planned vs. committed vs. paid vs. receipted

## 🔒 Security Features

- **Role-based Access Control**: Admin and Student role separation
- **Middleware Protection**: Admin endpoints protected by AdminMiddleware
- **Policy-based Authorization**: Model-level permission checks
- **Input Validation**: Comprehensive request validation
- **SQL Injection Protection**: Eloquent ORM with parameter binding
- **File Upload Security**: Secure file handling and storage

## 🧪 Testing

Run the test suite:
```bash
php artisan test
```

The system includes comprehensive tests covering:
- User authentication and authorization
- Scholarship CRUD operations
- Application workflow
- Financial operations
- API endpoint validation

## 📁 File Structure

```
app/
├── Contracts/          # Repository interfaces
├── Http/
│   ├── Controllers/    # API controllers
│   ├── Middleware/     # Custom middleware
│   ├── Requests/       # Form request validation
│   └── Resources/      # API response formatting
├── Models/             # Eloquent models
├── Policies/           # Authorization policies
├── Providers/          # Service providers
├── Repositories/       # Data access layer
└── Services/           # Business logic layer

database/
├── factories/          # Model factories for testing
├── migrations/         # Database schema
└── seeders/           # Database seeders

routes/
└── api.php            # API route definitions

tests/                  # Test suite
```

## 🚀 Deployment

1. **Production environment setup**
   ```bash
   composer install --optimize-autoloader --no-dev
   npm run build
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

2. **Database migration**
   ```bash
   php artisan migrate --force
   ```

3. **Storage permissions**
   ```bash
   chmod -R 775 storage/
   chmod -R 775 bootstrap/cache/
   ```

## 📚 API Documentation

Import the provided Postman collection (`Scholarship_Management_API.postman_collection.json`) to test all endpoints with pre-configured examples.

### Environment Variables
- `base_url`: Your API base URL (e.g., `http://localhost:8000`)
- `auth_token`: Authentication token (obtain via login endpoint)

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Ensure all tests pass
6. Submit a pull request

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🆘 Support

For support and questions:
- Create an issue in the repository
- Check the API documentation
- Review the test suite for usage examples

## 🔄 Changelog

### Version 1.0.0
- Initial release with complete scholarship management system
- Full cost tracking and financial workflow
- Comprehensive API with authentication and authorization
- Complete test coverage
- Postman collection for API testing
#   s c h o l a r s h i p  
 