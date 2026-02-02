# Student Achievement Management System - Setup Guide

## 🐛 Issues Fixed

### Database Column Mismatch Error
**Problem**: `Fatal error: Uncaught mysqli_sql_exception: Unknown column 'email' in 'where clause'`

**Root Cause**: The database table uses `mail` as the column name, but some PHP files were trying to query `email`.

**Files Fixed**:
- ✅ `admin/signup.php` - Updated WHERE clause and INSERT statement to use `mail` instead of `email`

**All Files Verified**:
- ✅ `login.php` - Uses correct `mail` column
- ✅ `admin/login.php` - Uses correct `mail` column  
- ✅ `signup.php` - Uses correct `mail` column
- ✅ `admin/signup.php` - **FIXED** to use correct `mail` column

## 🚀 How to Run the Application

### Prerequisites
1. **Local Server Environment** (choose one):
   - **XAMPP** (recommended for Windows) - https://www.apachefriends.org/
   - **WAMP** (Windows)
   - **MAMP** (Mac)
   - **LAMP** (Linux)

2. **Web Browser** (Chrome, Firefox, Edge, etc.)

### Step-by-Step Setup

#### 1. Install Local Server
- Download and install XAMPP from https://www.apachefriends.org/
- Start Apache and MySQL services from the XAMPP Control Panel

#### 2. Set Up Database
- Open phpMyAdmin at `http://localhost/phpmyadmin`
- Create a new database named `sams_db`
- Import the `student.sql` file to populate the database with tables and sample data

#### 3. Deploy Application Files
- Copy all project files to your web server's document root:
  - **XAMPP**: `C:\xampp\htdocs\sams` (create 'sams' folder)
  - **WAMP**: `C:\wamp64\www\sams`

#### 4. Test Database Connection
- Navigate to `http://localhost/sams/test_connection.php`
- This will verify your database connection and show sample data

#### 5. Access the Application
- **Main Login**: `http://localhost/sams/login.html`
- **Admin Dashboard**: `http://localhost/sams/admin/admin_dashboard.php`
- **Teacher Dashboard**: `http://localhost/sams/teacher/teacher_dashboard.php`
- **Student Dashboard**: `http://localhost/sams/student/student_dashboard.php`

### Demo Accounts
- **Admin**: admin@sams.com / admin123
- **Teacher**: teacher@sams.com / teacher123  
- **Student**: student@sams.com / student123

## 🔧 Database Configuration

The `db.php` file is pre-configured for local MySQL:
```php
$servername = "127.0.0.1";
$username = "root";         
$password = "";             
$dbname = "sams_db";
```

**If your MySQL setup is different**, update these credentials in:
- `db.php`
- `admin/db.php`
- `student/db.php`
- `teacher/db.php`
- `Achieve/dbconnect.php`

## 📁 Project Structure

```
Student-Achievement-Management-System/
├── login.html              # Main login page
├── login.php              # Main login handler
├── signup.php             # Main registration
├── db.php                 # Database connection
├── student.sql            # Database schema and data
├── test_connection.php    # Database connection test
├── admin/                 # Admin panel
│   ├── admin_dashboard.php
│   ├── login.html
│   ├── login.php
│   ├── signup.php
│   └── db.php
├── teacher/               # Teacher panel
│   ├── teacher_dashboard.php
│   └── db.php
├── student/               # Student panel
│   ├── student_dashboard.php
│   └── db.php
└── Achieve/               # Social features module
    ├── user.php
    ├── main.php
    └── dbconnect.php
```

## 🎯 Key Features

- **Student Activity Tracking** with real-time pie charts
- **Grade Management System**
- **Achievement Certificate Uploads**
- **Interactive Social Feed**
- **Comprehensive Admin/Teacher Dashboards**

## 🛠️ Troubleshooting

### Common Issues:
1. **"Unknown column 'email'" Error**: Fixed in this version
2. **Database Connection Failed**: Check MySQL credentials in db.php files
3. **"File not found"**: Ensure all files are in the correct directory
4. **"Access denied"**: Verify database user permissions

### Testing:
- Run `test_connection.php` to verify database connectivity
- Check that all demo accounts work with their respective dashboards

## ✅ Verification Checklist

- [ ] XAMPP/WAMP installed and running
- [ ] Apache and MySQL services started
- [ ] Database `sams_db` created
- [ ] `student.sql` imported successfully
- [ ] Files deployed to web server directory
- [ ] `test_connection.php` shows successful connection
- [ ] Demo accounts work properly
- [ ] All dashboards accessible

The application is now ready to run! 🎉