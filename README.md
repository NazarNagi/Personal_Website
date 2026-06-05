# Personal Portfolio Website

A custom-built, full-stack personal portfolio and content management system developed in **vanilla PHP** — no framework required. It follows a strict **Model → Repository → Service → Controller** architecture and serves both a private admin dashboard and a public-facing guest website.

---

## ✨ Features

### Public (Guest) Side
- **Portfolio / Projects** — Browse all active projects with live demo links, tech stack tags, and media galleries.
- **Certifications** — View all credentials with issue/expiry dates, issuing organizations, and links to verify online.
- **Blogs & Posts** — Navigate blog feeds and read individual articles in a distraction-free reading view.
- **Courses & Lectures** — Browse published courses and their syllabus. Click any lecture to view its content and video link.
- **Dynamic Navbar** — All navigation links are data-driven and route to the correct public pages.

### Private (Admin) Dashboard
- **Session-protected** — All admin pages require a valid logged-in session. Unauthenticated users are redirected to the login page.
- **CRUD Operations** — Create, Read, Update, and Delete for every content model.
- **Parent-Child Enforcement** — The "Add Post" button is disabled unless at least one Blog Feed exists. The "Add Lecture" button is disabled unless at least one Course exists.
- **Live View Buttons** — Each record in the dashboard has a teal **"Live View"** button that opens its public-facing page directly in a new tab.
- **Media Library** — Upload and manage images/files; associate media with projects.
- **Publish / Unpublish** — Toggle the publish state of Posts and the active/hidden state of any model.

### Authentication
- **Register** — Create a new user account.
- **Login / Logout** — Session-based authentication.

---

## 🗂️ Project Structure

```
Personal_Website/
├── app/
│   ├── Controllers/
│   │   ├── auth/           # Login, Register, Logout
│   │   ├── guest/          # UserSiteController (public page routing)
│   │   └── user/           # DashboardController + per-model CRUDs
│   ├── Core/               # Base Controller & Model classes
│   ├── Models/
│   │   ├── Blog.php        # Blog feed model
│   │   ├── BlogPost.php    # Blog post model
│   │   ├── Certification.php
│   │   ├── Course.php
│   │   ├── Lecture.php
│   │   ├── Media.php
│   │   ├── Project.php
│   │   └── User.php
│   │   └── ModelsRepository/  # One repository class per model
│   ├── Services/
│   │   └── UserServices/   # One service class per model (business logic)
│   └── Views/
│       ├── auth/           # login.php, register.php
│       ├── guest/          # Public-facing pages
│       │   ├── Blog/
│       │   │   ├── index.php        # Lists all Blog Feeds
│       │   │   ├── show.php         # Lists Posts inside a Blog
│       │   │   └── Posts/
│       │   │       └── show.php     # Single post reading view
│       │   ├── Certifications/
│       │   │   ├── index.php
│       │   │   └── show.php
│       │   ├── Courses/
│       │   │   ├── index.php
│       │   │   ├── show.php         # Syllabus / lecture list
│       │   │   └── Lectures/
│       │   │       ├── index.php    # Global lecture index
│       │   │       └── show.php     # Single lecture view
│       │   └── Projects/
│       │       ├── index.php
│       │       └── show.php
│       ├── partials/
│       │   ├── _navbar.php
│       │   └── _footer.php
│       └── user/
│           └── OwnerView/  # Admin dashboard and all CRUD form views
├── bootstrap.php           # Dependency injection wiring (all factories)
├── config/
│   └── database.php        # DB connection config
├── database/
│   └── pw_db.sql           # Full database schema
├── public/
│   ├── index.php           # Front controller — all HTTP traffic goes here
│   └── uploads/            # Uploaded media files
└── .env                    # Environment variables
```

---

## 🏗️ Architecture

The codebase follows a strict **4-layer architecture**:

```
HTTP Request
    ↓
public/index.php  (Front Controller — reads ?action= and dispatches)
    ↓
Controller        (Validates input, calls Service)
    ↓
Service           (Business logic, calls Repository)
    ↓
Repository        (SQL queries, returns Model objects)
    ↓
Model             (Plain PHP object with getters/setters)
```

All dependencies are wired together in `bootstrap.php` using factory functions (manual dependency injection). There is **no framework or ORM** — all SQL is hand-written in the repository layer using `PDO`.

---

## 🗃️ Data Models

| Model | Key Fields |
|---|---|
| **User** | `user_id`, `username`, `email`, `password_hash`, `status` |
| **Project** | `project_id`, `name`, `description`, `live_url`, `tech_stack`, `project_status` |
| **Certification** | `cert_id`, `name`, `issuing_organization`, `issue_date`, `expiration_date`, `credential_id`, `cert_url`, `certification_status` |
| **Blog** | `blog_id`, `user_id`, `title`, `description`, `blog_status` |
| **BlogPost** | `post_id`, `blog_id`, `title`, `content`, `publish_state` |
| **Course** | `course_id`, `user_id`, `title`, `description`, `status` |
| **Lecture** | `lecture_id`, `course_id`, `title`, `content`, `order_index`, `video_url`, `lecture_status` |
| **Media** | `media_id`, `user_id`, `file_name`, `file_url`, `media_type`, `file_size_bytes`, `media_status` |

> Parent-child relationships are enforced at the UI level: child content (Posts, Lectures) cannot be created unless a parent (Blog, Course) already exists.

---

## 🚦 Routing

All HTTP requests are handled by a **single front controller** at `public/index.php`. Routes are driven by the `?action=` query parameter.

### Public Routes (no login required)
| Action | Description |
|---|---|
| `?action=home` | Homepage |
| `?action=projects` | All active projects |
| `?action=project_show&id=X` | Single project detail |
| `?action=certifications` | All certifications |
| `?action=certification_show&id=X` | Single certification detail |
| `?action=blogs` | All blog feeds |
| `?action=blog_show&id=X` | Posts inside a blog feed |
| `?action=post_show&id=X` | Single post reading view |
| `?action=courses` | All published courses |
| `?action=course_show&id=X` | Course syllabus (lecture list) |
| `?action=lecture_show&id=X` | Single lecture detail |
| `?action=lectures` | Global index of all lectures |

### Auth Routes
| Action | Description |
|---|---|
| `?action=login` | Login page (GET) / Handle login (POST) |
| `?action=register` | Register page (GET) / Handle register (POST) |
| `?action=logout` | End session and redirect |

### Admin Routes (requires authenticated session)
| Action | Description |
|---|---|
| `?action=dashboard&page=X` | Dashboard with a specific tab active |
| `?action=create&entity=X` | Show create form for a model |
| `?action=edit&entity=X&id=Y` | Show edit form for a model record |
| `?action=delete_project&id=X` | Soft-delete or disable a record |
| `?action=publish_post&id=X` | Publish a blog post |
| `?action=unpublish_post&id=X` | Unpublish a blog post |

---

## 🛠️ Local Setup

### Requirements
- PHP >= 7.4
- MySQL / MariaDB
- Apache with `mod_rewrite` enabled (XAMPP recommended)

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/NazarNagi/Personal_Website.git
   cd Personal_Website
   ```

2. **Configure the database**
   - Create a MySQL database (e.g. `pw_db`).
   - Import the schema:
     ```bash
     mysql -u root -p pw_db < database/pw_db.sql
     ```
   - Copy `.env.example` to `.env` and update your credentials:
     ```env
     DB_HOST=localhost
     DB_NAME=pw_db
     DB_USER=root
     DB_PASS=
     ```

4. **Configure Apache**
   - Point the virtual host document root to the `public/` directory.
   - Make sure `.htaccess` rewrites are enabled (`AllowOverride All`).

5. **Visit the site**
   - Guest site: `http://localhost/`
   - Admin dashboard: `http://localhost/?action=login`

---

## 📦 Dependencies

This project uses only **built-in PHP extensions** — no external packages or frameworks:

| Extension | Purpose |
|---|---|
| `ext-pdo` | Database access via PDO |
| `ext-session` | PHP session management |
| `ext-json` | JSON encoding/decoding |
| `ext-mbstring` | Multibyte string handling |
| `ext-ctype` | Character type functions |

All dependencies are standard PHP extensions that come with most PHP installations.

---

## 🔒 Security Notes

- All user inputs are sanitised with `htmlspecialchars()` before output.
- SQL queries use **prepared statements** exclusively — no raw string interpolation.
- Passwords are hashed using `password_hash()` / `password_verify()`.
- Admin pages check for an active session on every request; unauthenticated requests are redirected immediately.
- Uploaded files are validated by type and stored outside of the web root's logic path.

---

## 👤 Author

**Nazar Nagi** — [GitHub](https://github.com/NazarNagi)
