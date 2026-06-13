# 🎓 Student Record Management System

A complete, professional **full-stack web application** built with **Core PHP 8+, MySQL 8, Bootstrap 5**, and **vanilla JavaScript** — designed to run on the **FREE Laragon 6.0** local server. No frameworks, no Composer, no premium libraries.

---

## ✨ Features

| Feature | Details |
|---|---|
| 🔐 Authentication | Secure login, session management, timeout (30 min) |
| 📊 Dashboard | Stats cards, recent students, course distribution |
| 👥 Student CRUD | Add, View, Edit, Delete with full validation |
| 🔍 Search | Live search across name, email, ID, phone |
| 🔽 Filter | Filter by gender and course |
| 📄 Pagination | 10 records per page with smart pagination |
| 🖼️ Image Upload | Profile photo upload (JPG/PNG/GIF/WEBP, max 2 MB) |
| 📱 Responsive | Mobile-first design with collapsible sidebar |
| 🛡️ Security | PDO prepared statements, XSS protection, session hardening |

---

## 🛠️ Tech Stack

- **Backend:** PHP 8.0+
- **Database:** MySQL 8.0+
- **Frontend:** HTML5, CSS3, Bootstrap 5.3, Font Awesome 6.5
- **Server:** Apache (via Laragon 6.0)
- **No Composer | No Framework | No Premium Libraries**

---

## 🚀 Setup Instructions (Laragon 6.0)

### Step 1 — Download & Place Files

1. Download and extract this project
2. Copy the **`student_management`** folder to:
   ```
   C:\laragon\www\student_management\
   ```

### Step 2 — Start Laragon

1. Open **Laragon**
2. Click **Start All** (Apache + MySQL must both show green)

### Step 3 — Import the Database

**Method A — phpMyAdmin (easiest):**
1. Open browser → `http://localhost/phpmyadmin`
2. Click **New** → Database name: `student_db` → Create
3. Select `student_db` → click **Import** tab
4. Choose file: `database/student_db.sql` → click **Go**

**Method B — Laragon Terminal:**
```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS student_db;"
mysql -u root student_db < C:\laragon\www\student_management\database\student_db.sql
```

### Step 4 — Configure (Optional)

Open `config/db.php` and verify credentials:
```php
define('DB_HOST', 'localhost');   // ← Laragon default
define('DB_USER', 'root');        // ← Laragon default
define('DB_PASS', '');            // ← Laragon default (empty)
define('DB_NAME', 'student_db');
```

If your Laragon MySQL has a password, update `DB_PASS`.

### Step 5 — Run the Project

Open browser: **`http://localhost/student_management/`**

### Step 6 — Login

| Field | Value |
|---|---|
| Username | `admin` |
| Password | `admin123` |

---

## 📁 Project Structure

```
student_management/
├── assets/
│   ├── css/
│   │   └── style.css          ← All custom styles
│   └── js/
│       └── main.js            ← Sidebar, alerts, image preview, validation
├── config/
│   └── db.php                 ← Database connection + helpers
├── database/
│   └── student_db.sql         ← Full DB schema + 20 sample students
├── includes/
│   ├── auth.php               ← Session auth + login/logout functions
│   ├── header.php             ← HTML head + CDN links
│   ├── sidebar.php            ← Sidebar navigation
│   └── footer.php             ← JS scripts closing tags
├── students/
│   ├── add.php                ← Add new student form
│   ├── view.php               ← List all students (search/filter/paginate)
│   ├── edit.php               ← Edit existing student
│   └── delete.php             ← Delete handler
├── uploads/
│   └── profiles/              ← Uploaded student profile images
│       └── .htaccess          ← Blocks PHP execution in uploads
├── index.php                  ← Login page
├── dashboard.php              ← Admin dashboard
├── logout.php                 ← Session destroy + redirect
└── README.md                  ← This file
```

---

## 🗄️ Database Schema

### Table: `admins`
| Column | Type | Notes |
|---|---|---|
| id | INT PK | Auto-increment |
| username | VARCHAR(100) | Unique |
| password | VARCHAR(255) | bcrypt hashed |
| full_name | VARCHAR(150) | |
| email | VARCHAR(150) | Unique |
| created_at | TIMESTAMP | |

### Table: `courses`
| Column | Type | Notes |
|---|---|---|
| id | INT PK | Auto-increment |
| course_name | VARCHAR(150) | |
| course_code | VARCHAR(20) | Unique |
| duration | VARCHAR(50) | e.g. "4 Years" |

### Table: `students`
| Column | Type | Notes |
|---|---|---|
| id | INT PK | Auto-increment |
| student_id | VARCHAR(30) | Unique, e.g. STU-2024-001 |
| full_name | VARCHAR(150) | |
| email | VARCHAR(150) | Unique |
| phone | VARCHAR(20) | |
| gender | ENUM | Male/Female/Other |
| course_id | INT FK | References courses.id |
| address | TEXT | |
| profile_image | VARCHAR(255) | Filename in uploads/profiles/ |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | Auto-updated |

---

## 🔐 Security Features

- **PDO Prepared Statements** — SQL injection prevention
- **`htmlspecialchars()` / `e()`** — XSS output escaping
- **`password_verify()`** — bcrypt password checking
- **`session_regenerate_id()`** — Session fixation prevention
- **`session.cookie_httponly`** — JavaScript can't read session cookie
- **`.htaccess` in uploads/** — Blocks PHP execution in upload folder
- **Session timeout** — Auto-logout after 30 minutes of inactivity

---

## 🔧 Troubleshooting

| Problem | Solution |
|---|---|
| White screen / DB error | Make sure Laragon MySQL is running + DB imported |
| "Access denied" for MySQL | Check `DB_USER`/`DB_PASS` in `config/db.php` |
| Image upload fails | Right-click `uploads/profiles/` → Properties → uncheck Read-only |
| Page not found | Make sure folder is at `C:\laragon\www\student_management\` |
| Login fails | Re-import `student_db.sql` (admin hash must be correct) |

---

## 📋 Resume Feature Summary

This project demonstrates:

- ✅ **Authentication System** — Session-based login/logout with security hardening
- ✅ **CRUD Operations** — Full Create/Read/Update/Delete for student records
- ✅ **Relational Database Design** — Foreign keys, joins, normalized schema
- ✅ **File Upload System** — Validated image upload with server-side MIME check
- ✅ **Search & Filter** — Multi-field live search + dropdown filters
- ✅ **Pagination** — Efficient LIMIT/OFFSET database pagination
- ✅ **Responsive Dashboard** — Mobile-first Bootstrap 5 admin panel
- ✅ **Security Best Practices** — Prepared statements, XSS escaping, session hardening
- ✅ **MVC-like Structure** — Separated concerns (config, includes, views)

---

## 👨‍💻 Built With

- PHP 8+ | MySQL 8 | Bootstrap 5.3 | Font Awesome 6.5
- **100% Free & Open Source** — Runs on Laragon 6.0 (free)

---

*Student Record Management System — Built for learning and portfolio purposes.*
