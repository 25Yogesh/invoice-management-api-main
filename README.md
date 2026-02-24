# Invoice Management API (Laravel 12 + Sanctum + mPDF)

A RESTful Invoice Management System built with Laravel.

Features:

- User Authentication (Register / Login)
- Role-Based Access Control (Admin / User)
- Invoice CRUD
- Pagination
- Invoice PDF generation using mPDF
- 1000 seeded invoices for testing

# Requirements

- PHP 8.2+
- Composer
- MySQL
- Git

# Installation Guide

1. Install Xampp server(php 8.2+) and start apache & mysql.
2. Clone the project from git/extract the zip.
3. Run composer install(Install all dependencies).
4. Run php artisan key:generate(Generate application key).
5. Run php artisan migrate --seed(Run migrations & seed data).
6. Run php artisan serve(Run the appliction & api url is (http://127.0.0.1:8000/api
   ))

# Defulat Users Information

1. Admin
   Name: System Admin
   Email: admin@test.com
   Password: 123456
   Role: Admin

2. User
   Name: Test User
   Email: user@test.com
   Password: 123456
   Role: User

# Apis Information(Use all url after base url)

1. REGISTER
   URL : (POST) /api/register
   Data : {
   "name": "John Doe",
   "email": "john@test.com",
   "password": "123456",
   "role": "User"
   }

2. LOGIN
   URL : (POST) /api/login
   Data : {
   "email": "admin@test.com",
   "password": "123456"
   }

3. REFRESH TOKEN
   URL : (POST) /api/refresh
   Data : {
   "refresh_token": "your_refresh_token"
   }

## All below APIs require - Authorization: Bearer YOUR_ACCESS_TOKEN(on Header)

4. LOGOUT
   URL : (POST) /api/logout

5. CREATE INVOICE
   URL : (POST) /api/invoices
   Data : {
   "customer_name": "Customer Name",
   "customer_email": "customer@email.com",
   "invoice_date": "2024-01-01",
   "total_amount": 1500,
   "status": "Paid"
   }

6. LIST INVOICES
   URL : (GET) /api/invoices(Starting 10 values)
   URL : (GET) /api/invoices?page=3&per_page=20(With page number and per page values)
   URL : (GET) /api/invoices?status=Paid(With status filter)

7. GET SINGLE INVOICE
   URL : (GET) /api/invoices/1(Here 1 is id)

8. UPDATE INVOICE
   URL : (PUT) /api/invoices/{id}
   Data : {
   "customer_name": "Customer Name",
   "customer_email": "customer@email.com",
   "invoice_date": "2024-01-01",
   "total_amount": 1500,
   "status": "Paid"
   }

9. DELETE INVOICE
   URL : (DELETE) /api/invoices/{id}

10. DOWNLOAD INVOICE PDF
    URL : (GET) /api/invoices/{id}/download
