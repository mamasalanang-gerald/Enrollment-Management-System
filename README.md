# Enrollment Management System

A comprehensive enrollment management system with Role-Based Access Control (RBAC), Backup/Restore functionality, and System Maintenance features.

## Features

### ✅ Role-Based Access Control (RBAC)
Three distinct user tiers with unique permissions:
- **Super Admin**: Full system oversight, user management, backup/restore, and maintenance access
- **Faculty**: Administrative and academic management (courses, sections, students, enrollments)
- **Student**: View-only access to courses, sections, and enrollment information

### ✅ Advanced Backup & Restore
- Create full database backups with one click
- Validate backup files before restoration
- Restore from existing backups or upload external backup files
- Backup tracking and history
- Supports migration to fresh system installations

### ✅ System Maintenance
- Database optimization (OPTIMIZE TABLE)
- Table repair functionality
- Audit log management with cleanup
- System status dashboard
- PHP and MySQL version information

### ✅ Prerequisite Validation
- Automatic prerequisite checking during enrollment
- Shows missing prerequisites with course details
- Admin override option for special cases
- Prevents duplicate enrollments

### ✅ Full Process Workflow
- Step-by-step enrollment process demonstration
- Student selection → Course selection → Prerequisite check → Enrollment → Reports

### ✅ Security Features
- CSRF protection on all forms
- Password hashing with bcrypt
- Session-based authentication
- Audit logging for all actions
- Role-based permission checks

## Installation

### 1. Database Setup
Run the SQL schema in your MySQL database:

```sql
-- Run the main schema first (if not already done)
-- Then run the updates:
SOURCE src/schema_updates.sql;
```

Or manually execute `src/schema_updates.sql` in phpMyAdmin.

### 2. Default Login Credentials

| Role | Username | Password |
|------|----------|----------|
| Super Admin | admin | admin123 |
| Faculty | faculty | faculty123 |
| Student | student | student123 |

### 3. Configuration
Edit `src/config.php` if needed:
```php
$db_host = '127.0.0.1';
$db_name = 'dbenrollment';
$db_user = 'root';
$db_pass = '';
```

## Project Structure

```
DBA/
├── public/              # Web-accessible files
│   ├── index.php        # Dashboard
│   ├── login.php        # Authentication
│   ├── users.php        # User management (Admin)
│   ├── backup.php       # Backup & Restore (Admin)
│   ├── maintenance.php  # System maintenance (Admin)
│   ├── audit.php        # Audit logs (Admin)
│   ├── process.php      # Full enrollment workflow
│   ├── students.php     # Student CRUD
│   ├── courses.php      # Course CRUD
│   ├── enrollments.php  # Enrollment CRUD with prereq validation
│   └── assets/          # CSS and JS
├── src/                 # Backend code
│   ├── auth.php         # Authentication & RBAC
│   ├── config.php       # Database configuration
│   ├── prerequisites.php # Prerequisite validation
│   ├── header.php       # Page header with nav
│   ├── footer.php       # Page footer
│   └── schema_updates.sql # Database schema for new features
├── backups/             # Backup storage directory
└── archive/             # Original files backup
```

## Usage

### Super Admin Features
1. **User Management**: Create, edit, delete users and assign roles
2. **Backup/Restore**: Create backups, restore from files, manage backup history
3. **System Maintenance**: Optimize tables, repair database, clear old logs
4. **Audit Logs**: View all system activity with filtering

### Faculty Features
1. Manage courses, sections, and prerequisites
2. Manage students and enrollments
3. Export data to CSV, Excel, or PDF
4. Use the enrollment process workflow

### Student Features
1. View available courses and sections
2. View enrollment information
3. Read-only access to academic data

## API Endpoints

### Healthcheck
```
GET /public/healthcheck.php
```
Returns JSON with table status and row counts.

## Security Notes

- Change default passwords immediately after installation
- Backup files contain sensitive data - secure the `/backups` directory
- Audit logs track all user actions for accountability
- CSRF tokens protect against cross-site request forgery

## Requirements

- PHP 7.4+
- MySQL 5.7+ or MariaDB 10.3+
- XAMPP, WAMP, or similar local server
- FPDF library (included in `src/lib/`)
