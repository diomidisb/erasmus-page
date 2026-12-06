# Erasmus+ Application Portal

A web application that moves the whole Erasmus+ student-mobility process online: students check their eligibility, apply and upload their documents, and administrators set the application period, review and filter applications, accept candidates and publish the results.

Built as a university project for the University of Peloponnese.

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-10.4-003545?logo=mariadb&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-FB7A24?logo=xampp&logoColor=white)

---

## Overview

**The problem.** Erasmus+ applications are often handled with paper forms and emails. Students don't know in advance whether they qualify, and staff have to collect documents, compare candidates by hand and announce results separately.

**The solution.** A single portal with two roles. Students get an instant eligibility check, a pre-filled application form and document upload. Administrators get a dashboard to manage the application window, the list of partner universities and the selection of candidates, and can publish the results with one click.

---

## Features

### Visitors
- Information pages about Erasmus+, with downloadable guides (PDF), photos and a video presentation.
- **Eligibility checker**: enter year of study, % of passed courses, GPA and English level, and get an instant answer listing every unmet requirement (client-side JavaScript).
- Public list of accepted students, visible only after the administrator publishes the results.

### Students (registered users)
- Sign-up with validation on both client (JavaScript) and server (PHP): student ID format, 10-digit phone, valid email, password strength, password confirmation, unique username.
- Login / logout with PHP sessions.
- **Application form**, available only inside the application period set by the admin:
  - Name, surname and student ID are filled in automatically from the profile and locked.
  - % passed courses, GPA, English level (A1–C2), other languages.
  - Up to three partner universities, loaded from the database.
  - Upload of transcript (required), English certificate and multiple other language certificates.
- **Profile page** to update personal details and, optionally, the password.

### Administrators
- **Application period**: set the start and end date; outside it the form is closed with an explanatory message.
- **Application review**: table with all applications and links to uploaded documents.
  - Filter by minimum % of passed courses and by chosen university.
  - Sort by GPA (ascending / descending).
  - Tick the accepted candidates and save.
- **Publish / hide results**: a toggle that shows or hides the accepted-students page (and its menu link) for everyone.
- **Partner universities (CRUD)**: add, edit and delete universities through a small JSON REST API (`GET`, `POST`, `PUT`, `DELETE`) consumed with `fetch()`.

---

## Tech Stack

| Layer      | Technology                                                   |
|------------|--------------------------------------------------------------|
| Backend    | PHP 8.2 (procedural, `mysqli`)                               |
| Database   | MariaDB 10.4 / MySQL, `utf8mb4`                              |
| Frontend   | HTML5, CSS3 (responsive stylesheet), vanilla JavaScript      |
| API        | REST-style JSON endpoint for universities (`fetch` API)      |
| Dev env    | XAMPP (Apache + MariaDB + phpMyAdmin)                        |

---

## Security Practices

- **Password hashing** with `password_hash()` / `password_verify()` (bcrypt); plain-text passwords are never stored.
- **Prepared statements** (`mysqli::prepare` + `bind_param`) for login, registration, profile update, application submission and the universities API, to prevent SQL injection.
- **Output escaping** with `htmlspecialchars()` in PHP and a custom `escapeHtml()` in JavaScript, to prevent XSS.
- **Role-based access control**: admin pages check `$_SESSION['role'] === 'admin'`; the application form requires a logged-in user.
- **Validation on both sides**: the same rules run in JavaScript (fast feedback) and in PHP (cannot be bypassed).
- **Unique file names** for uploads (`uniqid()` prefix), so uploaded files never overwrite each other.
- **Database constraints**: `UNIQUE` keys on `username` and `email`.

---

## Architecture

```
                        ┌───────────────────────────────┐
   Browser              │  Apache + PHP                 │       MariaDB
 ┌───────────┐  HTTP    │                               │      ┌────────────────────┐
 │ HTML/CSS  │ ───────▶ │  Public pages   (*.php)       │ ───▶ │ users              │
 │ JavaScript│          │  Form handlers  (backend/)    │      │ applications       │
 │  fetch()  │ ◀─────── │  JSON API  universities_api   │ ◀─── │ universities       │
 └───────────┘  JSON    │  Uploads   backend/uploads/   │      │ application_period │
                        └───────────────────────────────┘      │ settings           │
                                                               └────────────────────┘
```

### Database schema

```
users                     applications                    universities
──────────────            ─────────────────────           ────────────────
id (PK)                   id (PK)                         university_id (PK)
name, surname             username ──▶ users.username      university_name
am (student ID)           name, surname, am               country
phone, email (UNIQUE)     passed_percentage, gpa
username (UNIQUE)         english_level, other_languages  application_period
password (bcrypt)         uni1, uni2, uni3                ────────────────
role (user | admin)       grades_file, english_cert_file  id, start_date, end_date
                          other_certs_files
                          terms_accepted, accepted        settings
                          created_at                      ────────────────
                                                          name = 'results_published'
                                                          value (0 | 1)
```

### Application flow

```
Sign up ─▶ Log in ─▶ Check eligibility ─▶ Apply (inside period) ─▶ Upload documents
                                                                        │
Admin: set period ─▶ review & filter ─▶ accept candidates ─▶ publish ◀──┘
                                                                │
                                         Public "accepted students" page
```

---

## Getting Started

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (or any Apache + PHP 8 + MySQL/MariaDB setup)

### Installation

1. **Copy the project** into the web root:
   ```bash
   git clone https://github.com/<your-github-username>/erasmus-portal.git C:/xampp/htdocs/erasmus
   ```
   (or copy the folder manually into `C:/xampp/htdocs/`).

2. **Start Apache and MySQL** from the XAMPP Control Panel.

3. **Create the database.** Open <http://localhost/phpmyadmin>, create a database named `erasmustsel` and import `erasmustsell.sql`. Or from the command line:
   ```bash
   mysql -u root -e "CREATE DATABASE erasmustsel CHARACTER SET utf8mb4"
   mysql -u root erasmustsel < erasmustsell.sql
   ```

4. **Open the app:** <http://localhost/erasmus/index.php>

5. **Create an admin.** Sign up through the site, then promote your account:
   ```sql
   UPDATE users SET role = 'admin' WHERE username = 'your-username';
   ```

> The database connection uses the XAMPP defaults (`localhost`, user `root`, empty password). Change them in the PHP files if your setup differs.

---

## Project Structure

```
.
├── index.php                 # Home page
├── reqs.php                  # Minimum requirements + eligibility checker
├── more.php                  # Erasmus+ info, links, photos, video
├── login.php                 # Login form
├── sign-up.php               # Registration form
├── aplication.php            # Application form (logged-in users, inside period)
├── succsesors.php            # Public list of accepted students (after publishing)
├── navigation.php            # Shared navbar, changes by login state and role
├── erasmustsell.sql          # Database schema + sample data
│
├── backend/
│   ├── login.php             # Authenticates user, starts session
│   ├── logout.php            # Destroys session
│   ├── register.php          # Validates and stores new user (hashed password)
│   ├── profile.php           # Profile page
│   ├── update-profile.php    # Server-side validation + profile update
│   ├── submit-aplication.php # Stores application and uploaded files
│   ├── set_period.php        # Admin: set application period
│   ├── view_applications.php # Admin: filter, sort, accept applications
│   ├── save_accepted.php     # Admin: save accepted candidates
│   ├── publish_results.php   # Admin: show / hide results
│   ├── manage_universities.php # Admin: universities UI (fetch API)
│   ├── universities_api.php  # JSON REST API for universities (CRUD)
│   ├── noaccses.php          # Access-denied page
│   └── uploads/              # Uploaded student documents
│
├── scripts/
│   ├── reqs.js               # Eligibility checker logic
│   └── signup.js             # Client-side sign-up validation
│
├── styles/                   # One stylesheet per page + rensposive.css
└── media/                    # Images, icons, PDF guides, video
```

---

## What I Learned

- Designing a relational schema for a real process and connecting it to a PHP backend.
- Implementing authentication with sessions, password hashing and role-based authorization.
- Protecting against SQL injection and XSS with prepared statements and output escaping.
- Handling file uploads (single and multiple) safely on the server.
- Building a small REST API and consuming it asynchronously with `fetch()`.
- Validating input on both client and server, and why the server-side check is the one that matters.
- Splitting a site into reusable parts (shared navigation) and pages that change based on state (application period, published results).

---

## Possible Improvements

- Move database credentials to a single config file / environment variables instead of repeating them in every script.
- Use prepared statements everywhere (a few admin queries still build SQL strings), and protect the universities API with an admin check.
- Add CSRF tokens to forms and regenerate the session ID on login.
- Validate uploaded files by type and size, and store them outside the public web root.
- Link applications to universities by ID (foreign keys) instead of by name.
- Prevent duplicate applications from the same student, and let students see the status of their own application.
- Refactor into an MVC structure (e.g. Laravel) with automated tests.

---

## Author

**Diomidis Bris** · [GitHub](https://github.com/<your-github-username>)
