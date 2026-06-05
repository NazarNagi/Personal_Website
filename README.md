# Multi-User Portfolio Platform

A custom-built, full-stack multi-user portfolio and content management system developed in **vanilla PHP** — no framework required. It follows a strict **Model → Repository → Service → Controller** architecture. It serves both a private admin dashboard for content creators and dynamically generated public-facing portfolio websites for each user (e.g., `domain.com/{username}`).

---

## ✨ Features

### Public (Guest) Dynamic Portfolios
- **Multi-Tenant Routing** — Automatically routes `/{username}` to a dynamically generated landing page containing that user's projects, certifications, blogs, courses, and media.
- **Projects** — Browse active projects with live demo links, tech stack tags, and media galleries.
- **Certifications** — View credentials with issue/expiry dates, issuing organizations, and online verification links.
- **Blogs & Posts** — Navigate blog feeds and read individual articles in a distraction-free reading view.
- **Courses & Lectures** — Browse published courses and syllabuses. Click any lecture to view its content and video link.
- **Dynamic Navbar & Branding** — Each user's navbar logo and profile photo are dynamically loaded from their media library.
- **Contact System** — Visitors can send contact messages directly to the portfolio owner.

### Private (Admin/User) Dashboard
- **Session-protected** — All dashboard pages require a valid logged-in session.
- **CRUD Operations** — Create, Read, Update, and Delete for every content model (Projects, Blogs, Courses, Certifications, etc.).
- **Parent-Child Enforcement** — Posts must belong to a Blog; Lectures must belong to a Course.
- **Media Library** — Upload and manage images/files; associate media with profiles (navbar logo, profile photo) and projects.
- **Message Inbox** — Read and manage incoming contact messages sent from the public portfolio.
- **Publish / Unpublish** — Toggle visibility of content dynamically.

### Authentication
- **Register** — Create a new user account to start building a portfolio.
- **Login / Logout** — Secure session-based authentication.

---

## 🗂️ Project Structure

```text
Personal_Website/
├── app/
│   ├── Controllers/
│   │   ├── auth/           # Login, Register, Logout
│   │   ├── guest/          # Public landing pages
│   │   └── user/           # Dashboard + per-model CRUDs
│   ├── Core/               # Base Controller & Database classes
│   ├── Models/
│   │   ├── Blog.php, Course.php, Lecture.php, Post.php
│   │   ├── Certification.php, Media.php, Project.php
│   │   ├── Profile.php, ContactMessage.php, User.php
│   │   └── ModelsRepository/  # One repository class per model
│   ├── Services/
│   │   ├── AuthServices/
│   │   ├── GuestServices/
│   │   └── UserServices/   # Business logic and input sanitization
│   └── Views/
│       ├── auth/           # Login, Signup
│       ├── guest/          # Public-facing dynamic portfolio pages
│       ├── partials/       # Reusable components (Navbar, Footer, etc.)
│       └── user/
│           └── OwnerView/  # Admin dashboard and all CRUD form views
├── bootstrap.php           # Dependency injection wiring
├── config/
│   └── database.php        # DB connection configuration
├── database/
│   └── pw_db.sql           # Full database schema
├── public/
│   ├── index.php           # Front controller — handles all HTTP traffic
│   ├── assets/             # CSS, JS, Fonts
│   └── uploads/            # Uploaded media files
└── composer.json           # PHP dependencies
```

---

## 🏗️ Architecture

The codebase follows a strict **4-layer architecture**:

```text
HTTP Request
    ↓
public/index.php  (Front Controller — parses ?action= or /{username})
    ↓
Controller        (Handles request, calls Service)
    ↓
Service           (Business logic & Sanitization, calls Repository)
    ↓
Repository        (PDO SQL queries, returns Model entities)
    ↓
Model             (Plain PHP object with getters/setters)
```

All dependencies are wired together in `bootstrap.php` using factory functions (manual dependency injection). There is **no framework or ORM** — all SQL is hand-written in the repository layer using `PDO`.

---

## 🗃️ Data Models

| Model | Key Features |
|---|---|
| **User** | Authentication, Status, Roles |
| **Profile** | User details, linked Profile Photo & Navbar Logo via `Pivot` |
| **Project** | Live URLs, Tech Stack, Associated Media |
| **Certification** | Issue dates, Expiry dates, Credential Links |
| **Blog & Post** | Feeds and associated HTML articles |
| **Course & Lecture** | Syllabuses, Video URLs, Ordering |
| **Media & Pivot** | Centralized file management; Polymorphic-like relationships |
| **ContactMessage**| Inbox system for portfolio visitors to contact the owner |

---

## 🚦 Routing

All HTTP requests are handled by a **single front controller** at `public/index.php`. 

### Dynamic Portfolio Routes (Guest)
- `/{username}` — User's Landing Page
- `/{username}/projects` — User's Projects
- `/{username}/blogs` — User's Blogs
- `/{username}/courses` — User's Courses
- `/{username}/certifications` — User's Certifications

### Action Routes (Query Parameters)
| Action | Description |
|---|---|
| `?action=dashboard` | User dashboard (requires auth) |
| `?action=create&entity=X` | Show create form for a model |
| `?action=edit&entity=X&id=Y` | Show edit form for a model record |
| `?action=store_X` | Handle form submissions (POST) |
| `?action=delete_X` | Soft-delete or hard-delete a record |

---

## 🛠️ Local Setup

### Requirements
- PHP >= 7.4
- MySQL / MariaDB
- Apache with `mod_rewrite` enabled
- Composer

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/NazarNagi/Personal_Website.git
   cd Personal_Website
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure the database**
   - Create a MySQL database (e.g., `pw_db`).
   - Import the schema:
     ```bash
     mysql -u root -p pw_db < database/pw_db.sql
     ```

4. **Configure Apache & Environment**
   - Point the virtual host document root to the `public/` directory.
   - Ensure `.htaccess` rewrites are enabled (`AllowOverride All`) to support dynamic `/{username}` routing.
   - Configure your environment variables in `.env` (if applicable) or update `config/database.php` with your credentials.

5. **Visit the site**
   - Home / Guest Index: `http://localhost/`
   - Authentication: `http://localhost/?action=login`
   - Example Dynamic Portfolio: `http://localhost/johndoe`

---

## 📦 Dependencies

| Package | Purpose |
|---|---|
| `ext-pdo` | Database access via PDO |
| `ezyang/htmlpurifier` | Prevent XSS in rich text inputs |
| `swiftmailer/swiftmailer` | Email sending capabilities |

---

## 🔒 Security

- **XSS Protection**: Rich text is purified via HTMLPurifier; other outputs use `htmlspecialchars()`.
- **SQL Injection Prevention**: Prepared statements exclusively via PDO.
- **Session Security**: Admin/User routes validated per request.
- **Authorization**: Ensures users can only edit or delete models they own (via Services logic).
