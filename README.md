# 📚 Library Management System

A modern, responsive library management system built with PHP and MySQL. This system provides a complete solution for managing books, users, reservations, and library operations with an intuitive web interface.

## 🛠️ Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework**: Bootstrap 5.3.0
- **Icons**: Bootstrap Icons 1.10.0
- **Fonts**: Google Fonts (Inter)
- **Server**: Apache/Nginx (XAMPP/WAMP/LAMP)

## 📋 Project Overview

The Library Management System is a comprehensive web application designed to streamline library operations. It provides an intuitive interface for librarians and users to manage books, track reservations, and maintain an organized digital catalog.

### Key Benefits:
- **Digital Catalog Management** - Easy book addition, editing, and categorization
- **User Management** - Secure user registration and authentication
- **Reservation System** - Track book reservations and availability
- **Admin Dashboard** - Comprehensive overview of library statistics
- **Responsive Design** - Works seamlessly on desktop, tablet, and mobile devices

## ✨ Key Features

### 📖 Book Management
- Add, edit, and delete books with detailed information
- Categorize books by genre/subject
- Track book availability and copies
- Search and filter books by title, author, or category
- ISBN validation and management

### 👥 User Management
- User registration and authentication
- Role-based access control (Admin/User)
- User profile management
- Secure password handling

### 🔖 Reservation System
- Book reservation functionality
- Reservation status tracking (Active/Fulfilled/Cancelled)
- Automatic availability updates
- Reservation history and management

### 📊 Admin Dashboard
- Real-time library statistics
- Book inventory management
- User management
- Reservation oversight
- Category management

### 🎨 Modern UI/UX
- Responsive Bootstrap design
- Modern glassmorphism effects
- Intuitive navigation
- Mobile-friendly interface
- Accessibility features

## 👤 User Roles

### 🔐 Administrator
- **Access**: Full system access
- **Capabilities**:
  - Manage all books (add, edit, delete)
  - View and manage all reservations
  - Access comprehensive dashboard
  - Manage book categories
  - View system statistics
  - User management

### 👤 Regular User
- **Access**: Limited to user features
- **Capabilities**:
  - Browse book catalog
  - Search and filter books
  - Reserve available books
  - View personal reservation history
  - Cancel own reservations
  - Update profile information

## 📁 Project Structure

```
library-management-system/
├── admin/                          # Admin panel files
│   ├── book_add.php               # Add new books
│   ├── book_edit.php              # Edit existing books
│   ├── books.php                  # Manage all books
│   ├── dashboard.php              # Admin dashboard
│   └── reservations.php           # Manage reservations
├── assets/                        # Static assets
│   └── css/
│       └── style.css              # Custom styles
├── config/                        # Configuration files
│   └── database.php               # Database configuration
├── includes/                      # Common includes
│   ├── footer.php                 # Site footer
│   ├── functions.php              # Common functions
│   └── header.php                 # Site header
├── sql/                          # Database files
│   └── database_setup.sql        # Database schema
├── user/                         # User panel files
│   ├── cancel_reservation.php    # Cancel reservations
│   ├── reserve.php               # Reserve books
│   └── reservations.php          # View reservations
├── book_details.php              # Individual book view
├── catalog.php                   # Book catalog
├── index.php                     # Homepage
├── install.php                   # Installation wizard
├── login.php                     # User login
├── logout.php                    # User logout
├── register.php                  # User registration
└── README.md                     # This file
```

## 🚀 Setup Instructions

### Prerequisites
- Web server (Apache/Nginx)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web browser

### Quick Setup (XAMPP)

1. **Download and Extract**
   ```bash
   # Place files in your web server directory
   C:\xampp\htdocs\library-management-system\
   ```

2. **Start Services**
   - Start Apache and MySQL in XAMPP Control Panel

3. **Run Installation**
   - Open browser and navigate to: `http://localhost/library-management-system/install.php`
   - Follow the installation wizard
   - Complete database setup
   - **Note**: The system automatically detects the correct URL format. Even if accessed via `http://localhost:8080/library-management-system/`, it will redirect to `http://localhost/library-management-system/`

4. **Access the System**
   - Homepage: `http://localhost/library-management-system/`
   - Admin Login: `admin` / `admin123`
   - User Login: `johndoe` / `user123`
   - **URL Format**: The system uses `http://localhost/project_name` format automatically (port numbers are automatically removed)

### Manual Setup

1. **Database Setup**
   ```sql
   CREATE DATABASE library_management;
   USE library_management;
   SOURCE sql/database_setup.sql;
   ```

2. **Configuration**
   - Edit `config/database.php`
   - Update database credentials
   - BASE_URL is automatically detected from your server configuration (no manual setup needed)
   - The system automatically uses `http://localhost/project_name` format (port numbers are removed)

3. **File Permissions**
   ```bash
   chmod 755 config/
   chmod 644 config/database.php
   ```

## 📖 Usage

### For Administrators

1. **Login to Admin Panel**
   - Use admin credentials: `admin` / `admin123`
   - Access dashboard for overview

2. **Manage Books**
   - Add new books via "Add Book" button
   - Edit existing books from book list
   - Delete books (with confirmation)

3. **Manage Reservations**
   - View all reservations
   - Mark reservations as fulfilled
   - Cancel reservations if needed

4. **Monitor Statistics**
   - Check dashboard for real-time stats
   - Monitor book availability
   - Track user activity

### For Users

1. **Browse Books**
   - Visit catalog page
   - Use search and filter options
   - View book details

2. **Reserve Books**
   - Click "Reserve" on available books
   - Add optional notes
   - Confirm reservation

3. **Manage Reservations**
   - View personal reservations
   - Cancel active reservations
   - Check reservation status

## 🎯 Intended Use

### Educational Institutions
- School libraries
- University libraries
- Research institutions
- Academic departments

### Small to Medium Libraries
- Public libraries
- Community libraries
- Specialized libraries
- Corporate libraries

### Learning and Development
- Educational projects
- Web development practice
- Database management learning
- PHP/MySQL tutorials

### Personal Use
- Home library management
- Book collection tracking
- Personal reading lists
- Book club management

## 🔧 Customization

### Adding New Features
- Extend the reservation system
- Add book reviews and ratings
- Implement email notifications
- Add advanced reporting

### Styling Modifications
- Edit `assets/css/style.css`
- Modify color variables in CSS
- Update Bootstrap components
- Add custom animations

### Database Extensions
- Add new tables for additional features
- Extend existing table structures
- Implement data import/export
- Add backup functionality

## 🛡️ Security Features

- **Password Hashing**: Secure password storage using PHP's password_hash()
- **SQL Injection Protection**: Prepared statements throughout
- **XSS Prevention**: Input sanitization and output escaping
- **Session Management**: Secure session handling
- **Access Control**: Role-based permissions
- **CSRF Protection**: Token-based form protection

## 📱 Browser Support

- **Chrome**: 90+
- **Firefox**: 88+
- **Safari**: 14+
- **Edge**: 90+
- **Mobile Browsers**: iOS Safari, Chrome Mobile

## 🤝 Contributing

This project is maintained by RiverTheme. For customizations, enhancements, or commercial use, please contact RiverTheme for licensing options.

## 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).
