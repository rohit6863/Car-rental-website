# 🚗 Car Rental System

A comprehensive web-based car rental management system built with PHP, MySQL, and modern web technologies. This system provides a complete solution for car rental businesses with user management, vehicle booking, payment processing, and administrative controls.

## ✨ Features

### 🎯 Core Features
- **User Management**: Registration, authentication, and profile management
- **Vehicle Catalog**: Comprehensive vehicle listing with detailed information
- **Booking System**: Online vehicle booking with date-based availability
- **Payment Processing**: Secure payment handling with multiple methods
- **Receipt Generation**: Automated receipt creation for completed bookings
- **Admin Panel**: Complete administrative control over the system

### 🚀 Advanced Features
- **Real-time Availability**: Dynamic availability checking
- **Search & Filter**: Advanced vehicle search with multiple criteria
- **Responsive Design**: Mobile-friendly interface
- **Security**: Password encryption, SQL injection prevention
- **Email Notifications**: Automated email alerts
- **Contact Management**: Customer support system

## 🛠️ Technology Stack

- **Backend**: PHP 5.5+
- **Database**: MySQL 5.6+
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework**: Custom MVC-like architecture
- **Server**: Apache/Nginx
- **Security**: PDO, Session management

## 📋 Prerequisites

Before running this project, ensure you have:

- PHP 5.5 or higher
- MySQL 5.6 or higher
- Apache/Nginx web server
- Modern web browser
- File upload support enabled
- Email server configuration (optional)

## 🚀 Installation

### Step 1: Clone the Repository
```bash
git clone https://github.com/yourusername/car-rental-system.git
cd car-rental-system
```

### Step 2: Database Setup
1. Create a MySQL database named `carrental`
2. Import the database schema:
```bash
mysql -u your_username -p carrental < sqlfile/carrental.sql
```

### Step 3: Configuration
1. Navigate to `includes/` directory
2. Edit `config.php` with your database credentials:
```php
$host = "localhost";
$dbname = "carrental";
$username = "your_username";
$password = "your_password";
```

### Step 4: Web Server Configuration
1. Point your web server to the project directory
2. Ensure proper file permissions
3. Configure URL rewriting if needed

### Step 5: Admin Setup
- Default admin credentials:
  - Username: `admin`
  - Password: `admin123`
- **Important**: Change default password after first login

## 📁 Project Structure

```
car-rental-system/
├── admin/                 # Admin panel files
├── assets/               # CSS, JS, images
├── includes/             # Configuration and utilities
├── sqlfile/             # Database schema
├── index.php            # Home page
├── car-listing.php      # Vehicle catalog
├── vehical-details.php  # Vehicle details
├── my-booking.php       # User bookings
├── profile.php          # User profile
├── contact-us.php       # Contact page
├── generate-receipt.php # Receipt generation
└── README.md           # This file
```

## 🗄️ Database Schema

### Core Tables
- `tblusers` - User information
- `tblvehicles` - Vehicle details
- `tblbrands` - Vehicle brands
- `tblbooking` - Booking information
- `tblpayments` - Payment records
- `tblpages` - Static content
- `admin` - Admin credentials

### Key Relationships
- Users → Bookings (1:Many)
- Vehicles → Bookings (1:Many)
- Brands → Vehicles (1:Many)
- Bookings → Payments (1:1)
- Bookings → Receipts (1:1)

## 🎮 Usage

### For Users
1. **Registration**: Create an account
2. **Browse Vehicles**: View available vehicles
3. **Book Vehicle**: Select dates and make booking
4. **Payment**: Complete payment process
5. **Receipt**: Download booking receipt

### For Administrators
1. **Dashboard**: Overview of system
2. **Vehicle Management**: Add/edit vehicles
3. **Booking Management**: Approve/reject bookings
4. **User Management**: Manage user accounts
5. **Payment Confirmation**: Confirm payments
6. **Content Management**: Update pages

## 🔧 Configuration

### Database Configuration
Edit `includes/config.php`:
```php
$host = "localhost";
$dbname = "carrental";
$username = "your_username";
$password = "your_password";
```

### Email Configuration
Configure email settings in admin panel for notifications.

### File Upload Settings
Ensure proper permissions for vehicle image uploads.

## 🔒 Security Features

- Password encryption using MD5
- SQL injection prevention with PDO
- XSS protection
- Session management
- Input validation
- Secure file uploads

## 🎨 Customization

### Styling
- Modify CSS files in `assets/` directory
- Update color schemes and layouts
- Customize responsive design

### Functionality
- Add new payment methods
- Implement additional vehicle features
- Extend booking system
- Add new admin features

## 🐛 Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Verify database credentials
   - Check MySQL service status
   - Ensure database exists

2. **File Upload Issues**
   - Check file permissions
   - Verify upload directory exists
   - Check PHP upload settings

3. **Session Issues**
   - Clear browser cache
   - Check session configuration
   - Verify cookie settings

## 📝 API Documentation

### Booking Endpoints
- `POST /book-vehicle.php` - Create new booking
- `GET /my-booking.php` - Get user bookings
- `GET /generate-receipt.php` - Generate receipt

### Vehicle Endpoints
- `GET /car-listing.php` - Get vehicle list
- `GET /vehical-details.php` - Get vehicle details
- `GET /check_availability.php` - Check availability





## 👥 Authors

- **rohit patil** - *Initial work* - (https://github.com/rohit6863)

## 🙏 Acknowledgments

- PHP community for excellent documentation
- Open source contributors





## 📊 Roadmap

- [ ] Mobile app development
- [ ] Advanced analytics
- [ ] Multi-language support
- [ ] API development
- [ ] Cloud deployment
- [ ] Advanced reporting

---
