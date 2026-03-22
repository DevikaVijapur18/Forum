# iDiscuss 💬

A community-driven developer forum web application built with PHP and MySQL. iDiscuss lets developers explore categorised discussion threads, post questions, comment on topics, and search across all content — all wrapped in a clean, modern dark-themed UI.

---

## 🖥️ Live Pages

| Page | File | Description |
|------|------|-------------|
| Homepage | `index.php` | Hero section, search bar, popular topics grid |
| All Categories | `all_categories.php` | Searchable forum category listing |
| Thread List | `threadlist.php` | Threads per category with sidebar |
| Thread Detail | `thread.php` | Full post view + comment system |
| Search | `search.php` | Cross-entity search (categories, threads, comments) |
| Forgot Password | `forgot_password.php` | Email-based OTP request |
| Verify OTP | `verify_otp.php` | OTP verification + password reset |
| About | `about.php` | Platform info, stats, and features |
| Contact | `contact.php` | Contact form with DB storage |

---

## ⚙️ Tech Stack

- **Backend:** PHP 8
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **UI Framework:** Bootstrap 5.3
- **Icons:** Bootstrap Icons 1.11
- **Email / OTP:** PHPMailer
- **Font:** Google Fonts – Poppins

---

## 📁 Project Structure

```
iDiscuss/
├── index.php
├── all_categories.php
├── threadlist.php
├── thread.php
├── search.php
├── forgot_password.php
├── verify_otp.php
├── about.php
├── contact.php
├── img/                        # Category images
└── partials/
    ├── _header.php
    ├── _footer.php
    ├── _dbconnect.php
    ├── _handleForgotPassword.php
    └── _handleResetPassword.php
```

---

## 🚀 Getting Started

### Prerequisites
- PHP 8+
- MySQL 5.7+
- A local server (XAMPP / WAMP / Laragon)
- Composer (for PHPMailer)

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/your-username/iDiscuss.git
   cd iDiscuss
   ```

2. **Set up the database**
   - Create a MySQL database named `idiscuss`
   - Import the provided SQL file:
     ```bash
     mysql -u root -p idiscuss < idiscuss.sql
     ```

3. **Configure database connection**
   - Open `partials/_dbconnect.php` and update your credentials:
     ```php
     $conn = mysqli_connect("localhost", "root", "", "idiscuss");
     ```

4. **Configure PHPMailer**
   - Install via Composer:
     ```bash
     composer require phpmailer/phpmailer
     ```
   - Update SMTP credentials in `partials/_handleForgotPassword.php`

5. **Start your local server** and navigate to `http://localhost/iDiscuss`

---

## ✨ Features

- 🔍 **Cross-entity search** — searches categories, threads, and comments simultaneously with keyword highlighting
- 🔐 **Secure password recovery** — OTP sent via PHPMailer, session-guarded reset flow
- 🗂️ **Category-based forums** — organised discussion threads per topic
- 💬 **Comment system** — threaded replies on every discussion post
- 📱 **Responsive design** — mobile-friendly layout using Bootstrap 5
- 🌑 **Dark theme UI** — consistent dark palette with CSS animations across all pages

---

## 🔒 Security

- All user inputs sanitised with `mysqli_real_escape_string()`
- Output encoded with `htmlspecialchars()` to prevent XSS
- Passwords hashed before storage — never stored in plain text
- Session guards on sensitive pages (e.g., OTP verification)
- Time-sensitive OTPs for password reset

---





---

