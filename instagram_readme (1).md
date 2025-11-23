# Instagram Mini Social Network Login System

**Assignment 7 - Develop Backend Using PHP**  
**Student Name:** [Your Name]  
**Level:** 6, Year 2  
**Module:** Develop Backend using PHP  
**Date:** November 20, 2025

---

## 📱 Platform Chosen: Instagram

I chose Instagram as my social networking platform because of its clean, minimalist design and widespread popularity. Instagram's dark theme interface provides an excellent foundation for implementing modern web design principles.

---

## ✨ Features Implemented

### 1. **User Interface Design**
- **Sign Up Page** - Complete registration form with Instagram-inspired styling
- **Sign In Page** - Login interface matching Instagram's dark theme
- **Dashboard/Home Page** - Post management system with CRUD operations

### 2. **Sign Up Functionality** ✅
- Fields implemented:
  - Mobile Number or Email
  - Full Name
  - Username
  - Password
  - Confirm Password
  
- **Validation Rules:**
  - ✓ All fields are required (no empty fields)
  - ✓ Email validation using PHP filter_var
  - ✓ Password minimum 6 characters
  - ✓ Password and confirmation must match
  - ✓ Username minimum 3 characters
  - ✓ Check for duplicate username/email in database
  - ✓ Clear error messages for each validation failure

### 3. **Sign In Functionality** ✅
- Login using username OR email + password
- **Error Messages:**
  - ✓ "Wrong password. Please try again."
  - ✓ "Account not found. Please check your username or email."
  - ✓ "Username or Email is required" (empty field)
  - ✓ "Password is required" (empty field)

### 4. **Google Login (Mocked)** ✅
- "Log in with Google" button with Google logo
- Simulates successful login without real API
- Redirects to dashboard after clicking
- Displays "GOOGLE" badge for Google-authenticated users

### 5. **CRUD Operations (Posts Management)** ✅
After successful login, users are redirected to a dashboard with:
- **CREATE** - Add new posts with caption and image URL
- **READ** - View all personal posts in a grid layout
- **UPDATE** - Edit existing posts via modal dialog
- **DELETE** - Remove posts with confirmation

### 6. **Platform Style Matching** ✅
The interface closely resembles Instagram with:
- **Colors:** Black background (#000), dark gray borders (#262626), blue accent (#4267B2)
- **Layout:** Centered boxes with borders, clean spacing
- **Typography:** Instagram-style font family
- **Button Styles:** Rounded corners, hover effects
- **Error Messages:** Instagram-inspired error boxes with red borders

---

## 🛠️ Technical Implementation

### Technologies Used
- **Backend:** PHP 7.4+
- **Database:** MySQL (PDO)
- **Frontend:** HTML5, CSS3, JavaScript
- **Session Management:** PHP Sessions

### Database Structure

#### Users Table
```sql
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- username (VARCHAR(50), UNIQUE)
- email (VARCHAR(100), UNIQUE)
- password (VARCHAR(255), HASHED)
- fullname (VARCHAR(100))
- created_at (TIMESTAMP)
```

#### Posts Table
```sql
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- user_id (VARCHAR(100))
- caption (TEXT)
- image_url (VARCHAR(500))
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

### Security Features
- Password hashing using `password_hash()` and `password_verify()`
- SQL injection prevention using PDO prepared statements
- XSS protection using `htmlspecialchars()`
- Session-based authentication
- Input validation and sanitization

---

## 📸 Screenshots

### 1. Sign Up Page
![Sign Up Page](screenshots/signup.png)
- Instagram-style registration form
- Google login button
- Field validation with error messages
- Link to sign in page

### 2. Sign In Page
![Sign In Page](screenshots/signin.png)
- Clean login interface
- Username/Email input
- Password field
- "Forgot password?" link
- Link to sign up page

### 3. Dashboard - Welcome Section
![Dashboard Welcome](screenshots/dashboard-welcome.png)
- Personalized welcome message
- User info with Google badge (if applicable)
- Logout button

### 4. Dashboard - Create Post
![Create Post](screenshots/dashboard-create.png)
- Caption textarea
- Image URL input field
- Create button

### 5. Dashboard - Posts Grid
![Posts Grid](screenshots/dashboard-posts.png)
- Grid layout of user posts
- Post images (or placeholder)
- Captions and dates
- Edit and Delete buttons

### 6. Validation Errors
![Validation Errors](screenshots/validation-errors.png)
- Multiple error messages displayed
- Red error boxes
- User-friendly error descriptions

### 7. Edit Post Modal
![Edit Modal](screenshots/edit-modal.png)
- Modal dialog for editing
- Pre-filled form fields
- Update button

---

## 🚀 Installation Instructions

### Prerequisites
- XAMPP/WAMP/LAMP server
- PHP 7.4 or higher
- MySQL database

### Setup Steps

1. **Start your server** (Apache & MySQL)

2. **Create the database**
   ```bash
   - Open phpMyAdmin
   - Import database.sql file
   - Database 'instagram_clone' will be created
   ```

3. **Place files in server directory**
   ```
   htdocs/instagram_clone/
   ├── signup.php
   ├── signin.php
   ├── dashboard.php
   ├── logout.php
   └── database.sql
   ```

4. **Configure database connection** (if needed)
   - Edit the database credentials in each PHP file:
   ```php
   $host = 'localhost';
   $dbname = 'instagram_clone';
   $username = 'root';
   $password = '';
   ```

5. **Access the application**
   ```
   http://localhost/instagram_clone/signup.php
   ```

---

## 🎯 How to Use

### Registration
1. Go to `signup.php`
2. Fill in all required fields:
   - Email or phone number
   - Full name
   - Username (min 3 characters)
   - Password (min 6 characters)
   - Confirm password
3. Click "Sign up"
4. You'll be redirected to login page

### Login
1. Go to `signin.php`
2. Enter username/email and password
3. Click "Log in" OR click "Log in with Google" for mock login
4. You'll be redirected to dashboard

### Managing Posts
1. **Create:** Fill caption and optional image URL, click "Create Post"
2. **View:** See all your posts in grid layout
3. **Edit:** Click "Edit" button, modify in modal, click "Update Post"
4. **Delete:** Click "Delete" button, confirm deletion

### Logout
- Click "Log out" button in header to end session

---

## 🧪 Testing Credentials

You can create your own account or use SQL to insert test data:

```sql
INSERT INTO users (username, email, password, fullname) 
VALUES ('testuser', 'test@example.com', 
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
'Test User');
```
- **Username:** testuser
- **Password:** password

---

## 💡 Challenges Faced & Solutions

### Challenge 1: Password Confirmation Validation
**Problem:** Initially, password matching was checked only on client side  
**Solution:** Added server-side validation to ensure passwords match before database insertion

### Challenge 2: Session Management for Google Login
**Problem:** Simulating Google login without actual OAuth implementation  
**Solution:** Created a mock system that sets session variables when "Google Login" button is clicked, with a unique identifier badge

### Challenge 3: CRUD Operations Security
**Problem:** Users could potentially edit other users' posts  
**Solution:** Added `user_id` check in all UPDATE and DELETE queries to ensure users can only modify their own content

### Challenge 4: Form Data Persistence
**Problem:** Losing form data when validation fails  
**Solution:** Preserved user input using PHP variables and repopulating form fields on error

### Challenge 5: Real-time Error Display
**Problem:** Users didn't know what was wrong when validation failed  
**Solution:** Implemented comprehensive error array that displays all validation issues in a user-friendly format

---

## 🎨 Design Decisions

### Color Scheme
- **Primary Background:** Pure black (#000) for Instagram's dark mode
- **Secondary Background:** Very dark gray (#121212) for cards
- **Borders:** Medium gray (#262626) for subtle separation
- **Accent Color:** Instagram blue (#4267B2) for buttons
- **Error Color:** Instagram red (#ed4956)
- **Success Color:** Green (#00c853)

### Typography
- **Font Family:** System fonts (-apple-system, BlinkMacSystemFont, Segoe UI)
- **Logo Font:** Brush Script MT (cursive) for Instagram-style branding

### Layout
- **Centered Design:** All main content centered with max-width
- **Card-based:** Bordered containers for form sections
- **Responsive Grid:** Flexible post grid that adapts to screen size

---

## 📂 File Structure

```
instagram_clone/
│
├── signup.php           # Registration page with validation
├── signin.php           # Login page with authentication
├── dashboard.php        # Main CRUD dashboard for posts
├── logout.php          # Session destruction and redirect
├── database.sql        # MySQL database schema
├── README.md           # This documentation file
│
└── screenshots/        # UI screenshots folder
    ├── signup.png
    ├── signin.png
    ├── dashboard-welcome.png
    ├── dashboard-create.png
    ├── dashboard-posts.png
    ├── validation-errors.png
    └── edit-modal.png
```

---

## 🔒 Security Measures

1. **Password Security**
   - Passwords hashed using `password_hash()` with bcrypt
   - Never stored in plain text

2. **SQL Injection Prevention**
   - All queries use PDO prepared statements
   - User input parameterized

3. **XSS Protection**
   - Output escaped using `htmlspecialchars()`
   - Prevents script injection

4. **Session Security**
   - Session-based authentication
   - User ID stored in session
   - Automatic logout functionality

5. **Input Validation**
   - Server-side validation for all forms
   - Email format validation
   - Length requirements enforced

---

## 🚀 Future Enhancements

If I had more time, I would add:
- Real Google OAuth 2.0 integration
- Profile picture upload functionality
- Like and comment system on posts
- Follow/unfollow users
- News feed showing posts from followed users
- Password reset functionality via email
- Image upload instead of URL only
- Responsive mobile design
- Real-time notifications
- Search functionality

---

## 📝 Conclusion

This project successfully implements a Mini Instagram Social Network Login System with complete CRUD functionality. All assignment requirements have been met:

✅ UI mockups created  
✅ Sign up page with validation  
✅ Sign in page with error handling  
✅ Google login (mocked)  
✅ CRUD operations for posts  
✅ Platform-inspired styling  
✅ Complete documentation  

The system demonstrates understanding of PHP backend development, MySQL database management, form validation, session handling, and security best practices.

---

## 📧 Repository Information

**GitHub Repository:** [Your GitHub URL]  
**Submission Email:** ydiasniyonshuti@yahoo.fr

---

**Thank you for reviewing my assignment! 🎓**