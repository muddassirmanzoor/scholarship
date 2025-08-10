# Scholarship Management API Documentation

Complete API reference for the Scholarship Management System with Cost Tracking.

## Base URL
```
http://localhost:8000/api
```

## Authentication

The API uses Laravel Sanctum for token-based authentication. Include the Bearer token in the Authorization header for protected endpoints.

```
Authorization: Bearer {your_token}
```

## Response Format

All API responses follow a consistent format:

### Success Response
```json
{
    "message": "Operation successful",
    "data": {
        // Response data
    }
}
```

### Error Response
```json
{
    "message": "Error description",
    "errors": {
        "field": ["Validation error message"]
    }
}
```

## Endpoints

### 1. Authentication

#### Register Student
```http
POST /register
```

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Response:**
```json
{
    "message": "User registered successfully",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "role": "student",
            "status": "active"
        },
        "token": "1|abc123..."
    }
}
```

#### Login
```http
POST /login
```

**Request Body:**
```json
{
    "email": "admin@scholarship.com",
    "password": "password"
}
```

**Response:**
```json
{
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "Admin User",
            "email": "admin@scholarship.com",
            "role": "admin",
            "status": "active"
        },
        "token": "1|abc123..."
    }
}
```

#### Logout
```http
POST /logout
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Logged out successfully"
}
```

### 2. Public Endpoints

#### List Active Scholarships
```http
GET /scholarships
```

**Response:**
```json
{
    "message": "Scholarships retrieved successfully",
    "data": [
        {
            "id": 1,
            "title": "Academic Excellence Scholarship",
            "description": "For outstanding academic performance",
            "max_amount": 5000.00,
            "deadline": "2024-12-31",
            "status": "active",
            "created_at": "2024-01-01T00:00:00.000000Z",
            "updated_at": "2024-01-01T00:00:00.000000Z"
        }
    ]
}
```

#### View Scholarship Details
```http
GET /scholarships/{id}
```

**Response:**
```json
{
    "message": "Scholarship retrieved successfully",
    "data": {
        "id": 1,
        "title": "Academic Excellence Scholarship",
        "description": "For outstanding academic performance",
        "max_amount": 5000.00,
        "deadline": "2024-12-31",
        "status": "active",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

### 3. Student Endpoints (Authenticated)

#### View Profile
```http
GET /profile
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Profile retrieved successfully",
    "data": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "role": "student",
        "status": "active",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

#### Update Profile
```http
PUT /profile
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
    "name": "Updated Name",
    "email": "updated@example.com"
}
```

**Response:**
```json
{
    "message": "Profile updated successfully",
    "data": {
        "id": 1,
        "name": "Updated Name",
        "email": "updated@example.com",
        "role": "student",
        "status": "active",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

#### Apply for Scholarship
```http
POST /applications
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
    "scholarship_id": 1,
    "motivation": "I am a dedicated student with a strong academic record and a passion for learning. I believe this scholarship will help me achieve my educational goals and contribute to society.",
    "requested_amount": 2500.00
}
```

**Response:**
```json
{
    "message": "Application submitted successfully",
    "data": {
        "id": 1,
        "student_id": 1,
        "scholarship_id": 1,
        "motivation": "I am a dedicated student...",
        "requested_amount": 2500.00,
        "status": "pending",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

#### View My Applications
```http
GET /my-applications
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Applications retrieved successfully",
    "data": [
        {
            "id": 1,
            "scholarship": {
                "id": 1,
                "title": "Academic Excellence Scholarship"
            },
            "status": "pending",
            "requested_amount": 2500.00,
            "created_at": "2024-01-01T00:00:00.000000Z"
        }
    ]
}
```

#### View Application Details
```http
GET /applications/{id}
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Application retrieved successfully",
    "data": {
        "id": 1,
        "student_id": 1,
        "scholarship_id": 1,
        "motivation": "I am a dedicated student...",
        "requested_amount": 2500.00,
        "status": "pending",
        "scholarship": {
            "id": 1,
            "title": "Academic Excellence Scholarship",
            "description": "For outstanding academic performance"
        },
        "documents": [],
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

#### View Application Review Logs
```http
GET /applications/{id}/logs
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Review logs retrieved successfully",
    "data": [
        {
            "id": 1,
            "application_id": 1,
            "admin_id": 1,
            "action": "reviewed",
            "notes": "Application under review",
            "created_at": "2024-01-01T00:00:00.000000Z"
        }
    ]
}
```

#### Upload Document
```http
POST /applications/{id}/documents
```

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body (multipart/form-data):**
```
document_type: transcript
description: Academic transcript for scholarship application
file: [file upload]
```

**Response:**
```json
{
    "message": "Document uploaded successfully",
    "data": {
        "id": 1,
        "application_id": 1,
        "document_type": "transcript",
        "description": "Academic transcript for scholarship application",
        "file_path": "documents/transcript_123.pdf",
        "created_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

#### View My Awards
```http
GET /my-awards
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Awards retrieved successfully",
    "data": [
        {
            "id": 1,
            "application_id": 1,
            "scholarship": {
                "id": 1,
                "title": "Academic Excellence Scholarship"
            },
            "total_amount": 2500.00,
            "allocations": [
                {
                    "cost_category": "Tuition Fees",
                    "amount": 2000.00
                },
                {
                    "cost_category": "Stipend",
                    "amount": 500.00
                }
            ],
            "created_at": "2024-01-01T00:00:00.000000Z"
        }
    ]
}
```

#### View Award Disbursements
```http
GET /awards/{id}/disbursements
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Disbursements retrieved successfully",
    "data": [
        {
            "id": 1,
            "award_id": 1,
            "cost_category": "Tuition Fees",
            "scheduled_amount": 1000.00,
            "paid_amount": 1000.00,
            "scheduled_date": "2024-01-15",
            "payment_date": "2024-01-15",
            "status": "paid",
            "receipt": {
                "id": 1,
                "status": "verified",
                "file_path": "receipts/receipt_123.pdf"
            }
        }
    ]
}
```

#### View Disbursement Details
```http
GET /disbursements/{id}
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Disbursement retrieved successfully",
    "data": {
        "id": 1,
        "award_id": 1,
        "cost_category": "Tuition Fees",
        "scheduled_amount": 1000.00,
        "paid_amount": 1000.00,
        "scheduled_date": "2024-01-15",
        "payment_date": "2024-01-15",
        "status": "paid",
        "notes": "Payment processed successfully",
        "receipt": {
            "id": 1,
            "status": "verified",
            "file_path": "receipts/receipt_123.pdf",
            "description": "Receipt for tuition payment"
        }
    }
}
```

#### Upload Receipt
```http
POST /disbursements/{id}/receipts
```

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body (multipart/form-data):**
```
receipt_type: tuition_payment
description: Receipt for tuition payment
file: [file upload]
```

**Response:**
```json
{
    "message": "Receipt uploaded successfully",
    "data": {
        "id": 1,
        "disbursement_id": 1,
        "receipt_type": "tuition_payment",
        "description": "Receipt for tuition payment",
        "file_path": "receipts/receipt_123.pdf",
        "status": "pending",
        "created_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

### 4. Admin Endpoints (Authenticated + Admin Middleware)

#### Create Scholarship
```http
POST /scholarships
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
    "title": "New Scholarship Program",
    "description": "A new scholarship program for outstanding students",
    "max_amount": 5000.00,
    "deadline": "2024-12-31",
    "status": "active"
}
```

**Response:**
```json
{
    "message": "Scholarship created successfully",
    "data": {
        "id": 2,
        "title": "New Scholarship Program",
        "description": "A new scholarship program for outstanding students",
        "max_amount": 5000.00,
        "deadline": "2024-12-31",
        "status": "active",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

#### Update Scholarship
```http
PUT /scholarships/{id}
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
    "title": "Updated Scholarship Program",
    "description": "Updated description for the scholarship program",
    "max_amount": 6000.00,
    "deadline": "2024-12-31",
    "status": "active"
}
```

**Response:**
```json
{
    "message": "Scholarship updated successfully",
    "data": {
        "id": 1,
        "title": "Updated Scholarship Program",
        "description": "Updated description for the scholarship program",
        "max_amount": 6000.00,
        "deadline": "2024-12-31",
        "status": "active",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

#### Delete Scholarship
```http
DELETE /scholarships/{id}
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Scholarship deleted successfully"
}
```

#### View All Applications
```http
GET /admin/applications
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Applications retrieved successfully",
    "data": [
        {
            "id": 1,
            "student": {
                "id": 1,
                "name": "John Doe",
                "email": "john@example.com"
            },
            "scholarship": {
                "id": 1,
                "title": "Academic Excellence Scholarship"
            },
            "status": "pending",
            "requested_amount": 2500.00,
            "created_at": "2024-01-01T00:00:00.000000Z"
        }
    ]
}
```

#### View Specific Application
```http
GET /admin/applications/{id}
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Application retrieved successfully",
    "data": {
        "id": 1,
        "student": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com"
        },
        "scholarship": {
            "id": 1,
            "title": "Academic Excellence Scholarship",
            "description": "For outstanding academic performance"
        },
        "motivation": "I am a dedicated student...",
        "requested_amount": 2500.00,
        "status": "pending",
        "documents": [
            {
                "id": 1,
                "document_type": "transcript",
                "description": "Academic transcript",
                "file_path": "documents/transcript_123.pdf"
            }
        ],
        "created_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

#### Review Application
```http
POST /admin/applications/{id}/review
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
    "status": "approved",
    "notes": "Application approved after thorough review"
}
```

**Response:**
```json
{
    "message": "Application reviewed successfully",
    "data": {
        "id": 1,
        "status": "approved",
        "review_log": {
            "id": 1,
            "action": "reviewed",
            "notes": "Application approved after thorough review",
            "admin_id": 1,
            "created_at": "2024-01-01T00:00:00.000000Z"
        }
    }
}
```

#### Create Award
```http
POST /admin/applications/{id}/award
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
    "allocations": [
        {
            "cost_category_id": 1,
            "amount": 2000.00
        },
        {
            "cost_category_id": 2,
            "amount": 500.00
        }
    ]
}
```

**Response:**
```json
{
    "message": "Award created successfully",
    "data": {
        "id": 1,
        "application_id": 1,
        "total_amount": 2500.00,
        "allocations": [
            {
                "id": 1,
                "cost_category_id": 1,
                "amount": 2000.00,
                "cost_category": {
                    "id": 1,
                    "name": "Tuition Fees"
                }
            },
            {
                "id": 2,
                "cost_category_id": 2,
                "amount": 500.00,
                "cost_category": {
                    "id": 2,
                    "name": "Stipend"
                }
            }
        ],
        "created_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

#### View All Users
```http
GET /users
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Users retrieved successfully",
    "data": [
        {
            "id": 1,
            "name": "Admin User",
            "email": "admin@scholarship.com",
            "role": "admin",
            "status": "active",
            "created_at": "2024-01-01T00:00:00.000000Z"
        }
    ]
}
```

#### Create User
```http
POST /users
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
    "name": "New Admin User",
    "email": "newadmin@scholarship.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "admin",
    "status": "active"
}
```

**Response:**
```json
{
    "message": "User created successfully",
    "data": {
        "id": 2,
        "name": "New Admin User",
        "email": "newadmin@scholarship.com",
        "role": "admin",
        "status": "active",
        "created_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

### 5. Cost Management (Admin Only)

#### Create Cost Category
```http
POST /admin/cost-categories
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
    "name": "Tuition Fees",
    "description": "Academic tuition and course fees"
}
```

**Response:**
```json
{
    "message": "Cost category created successfully",
    "data": {
        "id": 1,
        "name": "Tuition Fees",
        "description": "Academic tuition and course fees",
        "created_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

#### List Cost Categories
```http
GET /admin/cost-categories
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Cost categories retrieved successfully",
    "data": [
        {
            "id": 1,
            "name": "Tuition Fees",
            "description": "Academic tuition and course fees",
            "created_at": "2024-01-01T00:00:00.000000Z"
        }
    ]
}
```

#### Set Scholarship Budgets
```http
POST /admin/scholarships/{id}/budgets
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
    "budgets": [
        {
            "cost_category_id": 1,
            "planned_amount": 10000.00
        },
        {
            "cost_category_id": 2,
            "planned_amount": 5000.00
        }
    ]
}
```

**Response:**
```json
{
    "message": "Budgets set successfully",
    "data": [
        {
            "id": 1,
            "scholarship_id": 1,
            "cost_category_id": 1,
            "planned_amount": 10000.00,
            "committed_amount": 0.00,
            "paid_amount": 0.00,
            "cost_category": {
                "id": 1,
                "name": "Tuition Fees"
            }
        }
    ]
}
```

#### View Scholarship Budgets
```http
GET /admin/scholarships/{id}/budgets
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Budgets retrieved successfully",
    "data": [
        {
            "id": 1,
            "scholarship_id": 1,
            "cost_category_id": 1,
            "planned_amount": 10000.00,
            "committed_amount": 2000.00,
            "paid_amount": 1000.00,
            "cost_category": {
                "id": 1,
                "name": "Tuition Fees"
            }
        }
    ]
}
```

### 6. Disbursement Management (Admin Only)

#### Create Disbursement Schedule
```http
POST /admin/awards/{id}/schedules
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
    "schedules": [
        {
            "cost_category_id": 1,
            "amount": 1000.00,
            "scheduled_date": "2024-01-15",
            "description": "First semester tuition payment"
        },
        {
            "cost_category_id": 1,
            "amount": 1000.00,
            "scheduled_date": "2024-05-15",
            "description": "Second semester tuition payment"
        }
    ]
}
```

**Response:**
```json
{
    "message": "Disbursement schedules created successfully",
    "data": [
        {
            "id": 1,
            "award_id": 1,
            "cost_category_id": 1,
            "amount": 1000.00,
            "scheduled_date": "2024-01-15",
            "description": "First semester tuition payment",
            "status": "scheduled",
            "cost_category": {
                "id": 1,
                "name": "Tuition Fees"
            }
        }
    ]
}
```

#### Mark Disbursement as Paid
```http
POST /admin/disbursements/{id}/pay
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
    "amount": 1000.00,
    "idempotency_key": "payment_12345_20240115",
    "payment_date": "2024-01-15",
    "notes": "Payment processed successfully"
}
```

**Response:**
```json
{
    "message": "Disbursement marked as paid successfully",
    "data": {
        "id": 1,
        "award_id": 1,
        "cost_category_id": 1,
        "scheduled_amount": 1000.00,
        "paid_amount": 1000.00,
        "scheduled_date": "2024-01-15",
        "payment_date": "2024-01-15",
        "status": "paid",
        "idempotency_key": "payment_12345_20240115",
        "notes": "Payment processed successfully"
    }
}
```

#### View Admin Disbursements
```http
GET /admin/disbursements
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Disbursements retrieved successfully",
    "data": [
        {
            "id": 1,
            "award_id": 1,
            "cost_category": "Tuition Fees",
            "scheduled_amount": 1000.00,
            "paid_amount": 1000.00,
            "scheduled_date": "2024-01-15",
            "payment_date": "2024-01-15",
            "status": "paid",
            "student": {
                "id": 1,
                "name": "John Doe"
            }
        }
    ]
}
```

### 7. Receipt Management (Admin Only)

#### Verify Receipt
```http
POST /admin/receipts/{id}/verify
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
    "status": "verified",
    "notes": "Receipt verified and matches disbursement amount"
}
```

**Response:**
```json
{
    "message": "Receipt verified successfully",
    "data": {
        "id": 1,
        "disbursement_id": 1,
        "receipt_type": "tuition_payment",
        "description": "Receipt for tuition payment",
        "file_path": "receipts/receipt_123.pdf",
        "status": "verified",
        "notes": "Receipt verified and matches disbursement amount",
        "verified_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

### 8. Reports (Admin Only)

#### Scholarship Report
```http
GET /admin/reports/scholarships/{id}
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Report generated successfully",
    "data": {
        "scholarship": {
            "id": 1,
            "title": "Academic Excellence Scholarship"
        },
        "budget_summary": {
            "total_planned": 15000.00,
            "total_committed": 5000.00,
            "total_paid": 2000.00,
            "total_receipted": 1000.00
        },
        "category_breakdown": [
            {
                "category": "Tuition Fees",
                "planned": 10000.00,
                "committed": 3000.00,
                "paid": 1500.00,
                "receipted": 1000.00
            }
        ]
    }
}
```

#### Award Report
```http
GET /admin/reports/awards/{id}
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Report generated successfully",
    "data": {
        "award": {
            "id": 1,
            "total_amount": 2500.00
        },
        "student": {
            "id": 1,
            "name": "John Doe"
        },
        "allocations": [
            {
                "category": "Tuition Fees",
                "amount": 2000.00,
                "disbursements": [
                    {
                        "scheduled_amount": 1000.00,
                        "paid_amount": 1000.00,
                        "status": "paid"
                    }
                ]
            }
        ]
    }
}
```

## Error Codes

| Status Code | Description |
|-------------|-------------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request |
| 401 | Unauthorized |
| 403 | Forbidden |
| 404 | Not Found |
| 422 | Validation Error |
| 500 | Internal Server Error |

## Rate Limiting

The API implements rate limiting to prevent abuse:
- **Authentication endpoints**: 5 requests per minute
- **General endpoints**: 60 requests per minute
- **File uploads**: 10 requests per minute

## File Upload Limits

- **Maximum file size**: 10MB
- **Allowed file types**: PDF, JPG, PNG, DOC, DOCX
- **Storage location**: `storage/app/public/`

## Testing

Use the provided Postman collection to test all endpoints. The collection includes:
- Pre-configured requests for all endpoints
- Example request bodies
- Environment variables for easy testing
- Organized by functionality

## Support

For API support and questions:
- Check the test suite for usage examples
- Review the error responses for troubleshooting
- Ensure proper authentication headers are included
- Verify request format matches the examples 