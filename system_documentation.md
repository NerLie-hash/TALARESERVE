# TALA Beach Reservation System - Complete Documentation

## System Overview

**TALA Beach Reservation** is a comprehensive web-based booking platform for beach amenities (cabanas and beach beds). The system features a modern user interface for customers and a powerful admin panel for managing bookings, users, and amenities.

---

## Architecture

### Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (Vanilla), Bootstrap 5
- **Backend**: PHP 7.4+
- **Database**: MySQL (via XAMPP)
- **Server**: Apache (XAMPP)
- **Fonts**: Playfair Display, Poppins
- **Icons**: Bootstrap Icons
- **UI Components**: Swiper.js for carousels

### Directory Structure

```
c:\xampp\htdocs\tala\
├── admin/                  # Admin panel
│   ├── inc/               # Admin includes (header, footer, etc.)
│   ├── css/               # Admin stylesheets
│   ├── ajax/              # Admin AJAX handlers
│   ├── login.php          # Admin login page
│   ├── dashboard.php      # Admin dashboard
│   ├── bookings.php       # Booking management
│   ├── users.php          # User management
│   └── settings.php       # System settings
├── ajax/                  # AJAX request handlers
│   ├── login_register.php # Authentication handler
│   ├── booking_handler.php # Booking operations
│   ├── users_crud.php     # User CRUD operations
│   ├── bookings_crud.php  # Booking CRUD operations
│   └── amenities_crud.php # Amenities management
├── tala-backend/          # Backend core
│   └── db_config.php      # Database configuration & helper functions
├── database/              # Database scripts
│   └── migrate_bookings_table.sql # Migration scripts
├── css/                   # Frontend stylesheets
│   └── common.css         # Common styles
├── img/                   # Images
├── index.php              # Main landing page
├── logout.php             # Logout handler
└── tala_db.sql           # Database schema
```

---

## Database Schema

### Tables

#### 1. **user_cred** (User Credentials)
Stores registered user information.

| Column | Type | Description |
|--------|------|-------------|
| `id` | INT (PK, AI) | User ID |
| `name` | VARCHAR(100) | Full name |
| `email` | VARCHAR(150) | Email address |
| `address` | VARCHAR(120) | Physical address |
| `phonenum` | VARCHAR(100) | Phone number |
| `pincode` | INT | Postal code |
| `dob` | DATE | Date of birth |
| `profile` | VARCHAR(100) | Profile picture path |
| `password` | VARCHAR(200) | Hashed password (bcrypt) |
| `is_verified` | INT | Email verification status (0/1) |
| `status` | INT | Account status (0=suspended, 1=active) |
| `datentime` | DATETIME | Registration timestamp |

#### 2. **admin_cred** (Admin Credentials)
Stores administrator accounts.

| Column | Type | Description |
|--------|------|-------------|
| `sr_no` | INT (PK, AI) | Admin ID |
| `admin_name` | VARCHAR(150) | Admin username |
| `admin_pass` | VARCHAR(150) | Admin password (plain text - security concern!) |

**Default Admin**: Username: `admin`, Password: `12345`

#### 3. **bookings** (Booking Records)
Stores all booking transactions.

| Column | Type | Description |
|--------|------|-------------|
| `booking_id` | INT (PK, AI) | Booking ID |
| `user_id` | INT | Foreign key to user_cred |
| `user_name` | VARCHAR(100) | User's name |
| `user_email` | VARCHAR(150) | User's email |
| `user_phone` | VARCHAR(100) | User's phone |
| `amenity_type` | VARCHAR(100) | Type of amenity booked |
| `amenity_price` | DECIMAL | Base price per day |
| `amenity_image` | VARCHAR(255) | Image path |
| `check_in` | DATE | Check-in date |
| `check_out` | DATE | Check-out date |
| `adults` | INT | Number of adults |
| `children` | INT | Number of children |
| `total_days` | INT | Duration of stay |
| `trans_amt` | DECIMAL | Total transaction amount |
| `special_requests` | TEXT | Special requests |
| `booking_status` | ENUM | Status: pending, approved, confirmed, rejected, cancelled, completed |
| `datentime` | DATETIME | Booking creation timestamp |

#### 4. **amenities** (Amenity Catalog)
Stores available amenities for rent.

| Column | Type | Description |
|--------|------|-------------|
| `id` | INT (PK, AI) | Amenity ID |
| `name` | VARCHAR(150) | Amenity name |
| `price` | INT | Price per day |
| `icon` | VARCHAR(200) | Icon/image path |
| `description` | VARCHAR(300) | Description |

---

## Core Features

### 1. User Authentication System

#### Registration Flow
**File**: `ajax/login_register.php`

1. User fills registration form with:
   - Name, Email, Phone, Address, PIN code, DOB, Password
2. System validates:
   - Password match confirmation
   - Email/phone uniqueness
3. Password is hashed using `password_hash()` with bcrypt
4. User account created with `is_verified=1` and `status=1`
5. JSON response returned

#### Login Flow
**Files**: `ajax/login_register.php`, `index.php`

1. User enters email/mobile/username and password
2. System checks `user_cred` table
3. If not found, checks `admin_cred` table
4. Password verified using `password_verify()`
5. Session variables set:
   - **User**: `$_SESSION['login']`, `$_SESSION['uId']`, `$_SESSION['uName']`, `$_SESSION['uEmail']`, `$_SESSION['uPhone']`
   - **Admin**: `$_SESSION['adminLogin']`, `$_SESSION['adminId']`
6. JSON response with role information

#### Admin Login
**File**: `admin/login.php`

- Separate admin login page with modern gradient UI
- Posts to `ajax/login_register.php` with `admin_login` flag
- Redirects to `admin/dashboard.php` on success

### 2. Booking System

#### Booking Creation Flow
**File**: `ajax/booking_handler.php` (create_booking)

1. **Authentication Check**: Verifies user is logged in
2. **Date Validation**:
   - Check-in cannot be in the past
   - Check-out must be after check-in
3. **Price Calculation**:
   ```php
   total_days = check_out - check_in
   extra_charge = 200 × (adults + children)
   trans_amt = (total_days × amenity_price) + extra_charge
   ```
4. **Database Insert**: Creates booking with status='pending'
5. **Response**: Returns booking details including `booking_id`

#### Viewing User Bookings
**File**: `ajax/booking_handler.php` (get_user_bookings)

- Fetches all bookings for logged-in user
- Ordered by creation date (newest first)
- Returns JSON array of booking objects

#### Booking Cancellation
**File**: `ajax/booking_handler.php` (cancel_booking)

1. Verifies booking belongs to user
2. Checks status is 'pending'
3. Updates status to 'cancelled'
4. Returns success/error response

### 3. Frontend User Interface

#### Main Landing Page (`index.php`)

**Sections**:

1. **Navigation Bar**
   - Logo/Brand
   - Links: Home, Amenities, Contact Us, About
   - Login/Register buttons (if not logged in)
   - User dropdown with logout (if logged in)

2. **About Us Section**
   - Swiper carousel with beach images
   - Typewriter animation for description text
   - Describes TALA Beach features

3. **Availability Check Form**
   - Check-in/Check-out date pickers
   - Adults/Children count
   - Real-time availability checking

4. **Amenities Display**
   - Cards for each amenity type:
     - **VIP Cabana**: ₱1,500/day (3 variants)
     - **Deluxe Cabana**: ₱1,200/day
     - **Premium Beach Bed**: ₱800/day
     - **Standard Beach Bed**: ₱500/day
   - Features, facilities, and ratings
   - "Book Now" buttons

5. **Feedbacks Section**
   - Customer testimonials with ratings

6. **Modals**:
   - Login Modal
   - Registration Modal
   - Booking Modal (with price calculator)
   - My Bookings Modal (booking history)
   - Booking Confirmation Modal

#### JavaScript Functionality

**Key Functions**:

- `checkLoginToBook(amenityType, price, image)`: Checks if user is logged in before booking
- `submitBooking()`: Handles booking form submission via AJAX
- `calculatePrice()`: Real-time price calculation based on dates and guests
- `submitLogin()`: Processes login form
- `submitRegister()`: Processes registration form
- `cancelBooking(bookingId)`: Cancels a booking

### 4. Admin Panel

#### Dashboard (`admin/dashboard.php`)

**Statistics Cards**:
- **Total Users**: Count of registered users
- **Total Bookings**: All-time booking count
- **Revenue (Month)**: Current month's revenue (excluding cancelled)
- **Active Now**: Currently active reservations (confirmed + within date range)

**Quick Actions**:
- Manage Users
- View Bookings
- Settings

#### Bookings Management (`admin/bookings.php`)

- View all bookings in table format
- Filter by status
- Update booking status (approve, confirm, reject, complete)
- View booking details
- Delete bookings

#### Users Management (`admin/users.php`)

- View all registered users
- Search and filter users
- Suspend/Activate accounts
- Delete users
- View user details

#### Settings (`admin/settings.php`)

- System configuration
- General settings
- Appearance customization

---

## Backend Core Functions

### Database Helper Functions (`tala-backend/db_config.php`)

#### Connection
```php
$hname = 'localhost';
$uname = 'root';
$pass = '';
$db = 'tala_db';
$con = mysqli_connect($hname, $uname, $pass, $db);
```

#### Helper Functions

1. **filteration($data)**
   - Sanitizes input data
   - Trims, strips slashes, HTML special chars, and tags

2. **select($sql, $values, $datatypes)**
   - Prepared statement SELECT query
   - Returns result set

3. **insert($sql, $values, $datatypes)**
   - Prepared statement INSERT query
   - Returns affected rows

4. **update($sql, $values, $datatypes)**
   - Prepared statement UPDATE query
   - Returns affected rows

5. **delete($sql, $values, $datatypes)**
   - Prepared statement DELETE query
   - Returns affected rows

6. **selectAll($table)**
   - Simple SELECT * query
   - Returns all records from table

---

## Security Features

### Implemented

1. **Password Hashing**: bcrypt algorithm for user passwords
2. **Prepared Statements**: All database queries use prepared statements (SQL injection prevention)
3. **Input Sanitization**: `filteration()` function cleans all user input
4. **Session Management**: Proper session handling for authentication
5. **CSRF Protection**: Static modals prevent auto-submission

### Security Concerns

⚠️ **Critical Issues**:

1. **Admin Password Storage**: Stored in plain text (should be hashed)
2. **No HTTPS Enforcement**: Credentials transmitted in plain text
3. **No Rate Limiting**: Vulnerable to brute force attacks
4. **Session Fixation**: No session regeneration on login
5. **No CSRF Tokens**: Forms lack CSRF protection
6. **Error Display**: Detailed error messages exposed to users

---

## Booking Status Workflow

```
pending → approved → confirmed → completed
   ↓          ↓          ↓
cancelled  rejected  cancelled
```

**Status Definitions**:
- **pending**: Initial state after booking creation
- **approved**: Admin has approved the booking
- **confirmed**: Payment confirmed, booking active
- **rejected**: Admin rejected the booking
- **cancelled**: User or admin cancelled
- **completed**: Booking finished successfully

---

## Price Calculation Logic

```javascript
Base Price = amenity_price × total_days
Extra Charge = 200 × (adults + children)
Total Amount = Base Price + Extra Charge
```

**Example**:
- VIP Cabana: ₱1,500/day
- 3 days, 2 adults, 1 child
- Calculation: (1,500 × 3) + (200 × 3) = ₱5,100

---

## AJAX Request/Response Format

### Standard JSON Response
```json
{
  "status": "success" | "error",
  "message": "Human-readable message",
  "data": { /* optional data object */ }
}
```

### Example Booking Creation Response
```json
{
  "status": "success",
  "message": "Booking Successful!",
  "data": {
    "booking_id": 123,
    "amenity_type": "VIP CABANA",
    "amenity_price": 1500,
    "check_in": "2025-12-10",
    "check_out": "2025-12-13",
    "adults": 2,
    "children": 1,
    "total_days": 3,
    "trans_amt": 5100,
    "booking_status": "pending"
  }
}
```

---

## UI/UX Features

### Design Elements

1. **Color Scheme**:
   - Primary: `#2ec1ac` (Teal)
   - Accent: `#274b46ff` (Dark teal)
   - Gradients: Modern gradient backgrounds

2. **Typography**:
   - Headings: Playfair Display (serif)
   - Body: Poppins (sans-serif)

3. **Animations**:
   - Typewriter effect on landing page
   - Fade-in animations on admin cards
   - Smooth scroll behavior
   - Hover effects on buttons

4. **Responsive Design**:
   - Bootstrap 5 grid system
   - Mobile-friendly navigation
   - Adaptive forms and modals

### User Experience

- **Real-time Price Calculation**: Updates as user changes dates/guests
- **Instant Feedback**: AJAX responses without page reload
- **Visual Status Indicators**: Color-coded booking statuses
- **Smooth Navigation**: Sticky header, anchor links
- **Image Carousels**: Swiper.js for smooth image browsing

---

## Development History (Based on Conversation Logs)

The system has undergone significant evolution:

1. **Initial Setup**: Basic booking system with amenities
2. **Admin Panel Modernization**: Premium UI with gradients and modern design
3. **Booking System Fixes**: Multiple iterations to fix booking creation and display
4. **My Bookings Feature**: Added user booking history with cancellation
5. **Confirmation Modal**: Post-booking confirmation with immediate cancellation option
6. **Number Formatting**: Added thousand separators for prices
7. **Authentication Fixes**: Resolved login/logout issues
8. **Database Migrations**: Added booking statuses and amenity images

---

## Common Workflows

### User Booking Journey

1. User visits `index.php`
2. Browses amenities
3. Clicks "Book Now" on desired amenity
4. System checks login status
5. If not logged in → Login/Register modal
6. If logged in → Booking modal opens with pre-filled amenity
7. User enters dates, guests, special requests
8. System calculates price in real-time
9. User clicks "PAY NOW"
10. Booking created with status='pending'
11. Confirmation modal shows booking details
12. User can cancel immediately or view in "My Bookings"

### Admin Booking Management

1. Admin logs in via `admin/login.php`
2. Views dashboard statistics
3. Navigates to `admin/bookings.php`
4. Sees all bookings in table
5. Can filter by status
6. Updates booking status (approve/confirm/reject)
7. Views detailed booking information
8. Can delete bookings if needed

---

## File Dependencies

### Critical Files

1. **Database Connection**: `tala-backend/db_config.php` (required by all backend files)
2. **Session Management**: Session started in `index.php` and all admin pages
3. **Admin Authentication**: `admin/inc/essentials.php` (checks admin login)
4. **Styling**: Bootstrap 5 CDN + custom CSS files

### Include Chain

```
index.php
└── (session_start)

admin/dashboard.php
├── admin/inc/essentials.php (adminLogin check)
├── tala-backend/db_config.php
├── admin/inc/links.php (CSS/JS)
├── admin/inc/header.php (navigation)
└── admin/inc/footer.php
```

---

## Deployment Checklist

### Production Readiness

- [ ] Hash admin passwords
- [ ] Enable HTTPS
- [ ] Add CSRF tokens to forms
- [ ] Implement rate limiting
- [ ] Remove debug logging
- [ ] Set proper error reporting (no display_errors)
- [ ] Add session regeneration on login
- [ ] Implement email verification
- [ ] Add payment gateway integration
- [ ] Set up automated backups
- [ ] Configure proper file permissions
- [ ] Add input validation on server side
- [ ] Implement audit logging
- [ ] Add password reset functionality
- [ ] Set up monitoring and alerts

---

## Conclusion

The TALA Beach Reservation System is a feature-rich booking platform with a modern interface and comprehensive admin panel. While functional, it requires security hardening before production deployment. The system demonstrates good separation of concerns with dedicated AJAX handlers, reusable database functions, and a clean MVC-like structure.
