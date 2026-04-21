# 🎓 Student Digital Complaint System
### Final Year Project | HTML + CSS + JS + PHP + MySQL

---

## 📁 Folder Structure

```
student_complaint_system/
│
├── index.html                  ← Main Login Page (Admin/Staff/Student)
│
├── css/
│   └── dashboard.css           ← Shared dashboard styles
│
├── php/
│   ├── login_process.php       ← Login handler
│   ├── logout.php              ← Logout handler
│   └── student_register_process.php ← Registration handler
│
├── sql/
│   └── database.sql            ← Full database schema + sample data
│
├── includes/
│   └── config.php              ← DB connection + helper functions
│
├── student/
│   ├── register.php            ← Student Registration Page
│   ├── dashboard.php           ← Student Dashboard
│   ├── complaint.php           ← Submit New Complaint
│   ├── my_complaints.php       ← View All My Complaints
│   ├── feedback.php            ← Submit Feedback
│   └── profile.php             ← Student Profile
│
├── staff/
│   ├── dashboard.php           ← Staff Dashboard
│   ├── my_complaints.php       ← Assigned Complaints List
│   ├── update_complaint.php    ← Update Complaint Status
│   └── resolved.php            ← Resolved Complaints
│
└── admin/
    ├── dashboard.php           ← Admin Dashboard (Stats Overview)
    ├── complaints.php          ← Manage All Complaints
    ├── resolved_complaints.php ← View Resolved Complaints
    ├── feedback.php            ← View All Feedback
    ├── students.php            ← Manage Students
    ├── staff.php               ← View All Staff
    └── staff_register.php     ← Add New Staff Member
```

---

## ⚙️ Setup Instructions

### Step 1: Install XAMPP / WAMP
- Download XAMPP: https://www.apachefriends.org
- Start Apache and MySQL

### Step 2: Copy Project
- Copy `student_complaint_system/` folder to `C:/xampp/htdocs/`

### Step 3: Create Database
- Open phpMyAdmin: http://localhost/phpmyadmin
- Click "Import" → Select `sql/database.sql`
- Click "Go" to import

### Step 4: Configure Database
- Edit `includes/config.php`
- Set your DB credentials (default: root, no password)

### Step 5: Run Project
- Open browser: http://localhost/student_complaint_system/

---

## 🔐 Default Login Credentials

| Role    | Username | Password |
|---------|----------|----------|
| Admin   | admin    | password |
| Staff   | STF001   | password |
| Staff   | STF002   | password |
| Student | Register new account |

---

## ✅ Features

### Student Portal
- 📝 Register new account
- 🔐 Login with Student ID
- 📋 Submit complaints (category, priority, description)
- 📊 Track complaint status in real-time
- 💬 Submit feedback with star rating
- 👤 View profile

### Staff Portal
- 🔐 Login with Staff ID
- 📋 View assigned complaints
- ✏️ Update complaint status (In Progress / Resolved)
- 📝 Add staff remarks

### Admin Portal
- 🔐 Secure admin login
- 📊 Dashboard with statistics
- 📋 View and manage ALL complaints
- ✅ Mark complaints resolved/rejected
- 👤 Assign complaints to staff
- 👥 Manage students and staff
- ➕ Add new staff members
- 💬 View all student feedback

---

## 🛠️ Technologies Used
- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP 7+
- **Database**: MySQL
- **Icons**: Font Awesome 6
- **Fonts**: Google Fonts (Playfair Display, DM Sans)
- **Server**: Apache (XAMPP/WAMP)

---

## 📝 Notes
- All passwords are hashed using PHP `password_hash()` (bcrypt)
- Session-based authentication for all roles
- SQL Injection prevention with `mysqli_real_escape_string()`
- Responsive design for mobile and desktop

---

*Developed as Final Year Project - Student Digital Complaint System*
