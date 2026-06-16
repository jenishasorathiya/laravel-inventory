# 📦 Laravel Inventory Management System

## 📌 Overview

A role-based Inventory Management System built with Laravel that helps organizations manage products, categories, stock, orders, users, notifications, and reporting.

The system follows Laravel MVC architecture and demonstrates real-world business workflows including inventory tracking, stock adjustments, order processing, role-based access control, and activity monitoring.

---

## 🚀 Tech Stack

* Laravel 12
* PHP 8+
* MySQL
* Bootstrap 5
* Blade Templates
* Eloquent ORM
* Laravel Notifications
* JavaScript

---

## 👤 User Roles

### Admin

* Full system access
* Manage users
* Manage categories
* Manage products
* Manage stock
* Create and manage orders
* View reports
* Access activity logs

### Staff

* Limited access
* View products
* Create orders
* View assigned data
* Receive notifications

---

## 🔐 User & Role Management

### Features

* Login / Logout
* User Registration
* Forgot Password
* Reset Password
* Change Password
* Role-based Middleware
* Activate / Deactivate Users
* Last Login Tracking
* Role-based Dashboard

---

## 📊 Dashboard Module

### Admin Dashboard

* Total Products
* Total Categories
* Total Orders
* Low Stock Alerts
* Daily Order Summary
* Monthly Order Summary

### Staff Dashboard

* Product Count
* My Orders Count
* Low Stock Products

---

## 📂 Category Management

### Features

* Add Category
* Edit Category
* Delete Category
* Enable / Disable Category
* Category Status Tracking

### Business Rules

* Disabled categories cannot be used for new products
* Categories with linked products cannot be deleted

---

## 📦 Product Management

### Features

* Add Product
* Edit Product
* Delete Product
* Product Image Upload
* Search & Filtering
* Pagination
* Active / Inactive Toggle

### Business Rules

* SKU must be unique
* Inactive products cannot be ordered

---

## 📉 Stock Management

### Features

* Manual Stock Increase
* Manual Stock Decrease
* Stock History Logs
* Stock Adjustment Service

### Business Rules

* Stock cannot become negative
* Automatic stock deduction during order creation

---

## 🧾 Order Management

### Features

* Create Orders
* Multiple Products per Order
* Automatic Total Calculation
* Order Details Page
* Order Status Tracking

### Order Status

* Pending
* Processing
* Completed
* Cancelled

### Business Rules

* Stock deducted automatically when order is created
* Orders validated against available stock

---

## 🔔 Notification System

### Features

* Low Stock Alerts
* Order Notifications
* In-App Notifications
* Mark as Read

---

## 📜 Activity Logs

### Tracks

* User Login
* User Logout
* Product Operations
* Category Operations
* Stock Adjustments
* Order Creation
* User Status Changes

---

## 📊 Reports Module (In Progress)

### Planned Reports

* Stock Report
* Sales Report
* Category-wise Report

### Planned Exports

* PDF Export
* Excel Export

---

## 🛡 Security & Access Control

### Features

* Role-based Middleware
* Permission-based Access Control
* Session Protection
* Activity Logging

Example:

```php
Route::middleware('permission:create-product');
```

---

## 🗄 Database Tables

```text
roles
users
password_resets

categories
products

stock_logs

orders
order_items

notifications

settings

activity_logs
```

---

## 📷 Screenshots

### 🔐 Login Page

![Login Page](screenshots/login.png)

---

### 🔑 Change Password

![Change Password](screenshots/change-password.png)

---

### 📊 Admin Dashboard

![Admin Dashboard](screenshots/admin-dashboard.png)

---

### 👤 Staff Dashboard

![Staff Dashboard](screenshots/user-dashboard.png)

---

### 📦 Product Management

![Products](screenshots/products.png)

---

### 📂 Category Management

![Categories](screenshots/categories.png)

---

### 🧾 Order Management

![Orders](screenshots/orders.png)

---

### 📄 Order Details

![Order Details](screenshots/order-detail.png)

---

### 📈 Sales Report

![Sales Report](screenshots/sales-report.png)


---

## ⚙ Installation

```bash
git clone <repository-url>

cd inventory-management

composer install

cp .env.example .env

php artisan key:generate

php artisan migrate

php artisan db:seed

php artisan storage:link

php artisan serve
```

---

## 📌 Future Enhancements

* REST API Integration
* Laravel Sanctum Authentication
* Advanced Reporting Dashboard
* Chart.js Analytics
* Email Notifications
* PDF & Excel Exports
* Mobile App Support

---

## 👨‍💻 Author

Built using Laravel to demonstrate enterprise-level inventory management workflows and role-based system architecture.
