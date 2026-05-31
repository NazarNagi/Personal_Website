# Portfolify: Project Implementation History & Roadmap

This document outlines the cumulative implementation plans and architectural phases that were executed to transform the project from its initial state into the fully functional, dynamic MVC PHP application it is today.

---

## Phase 1: Core Architecture & MVC Foundation
**Goal:** Transition the application from static, procedural scripts into a scalable, object-oriented MVC (Model-View-Controller) architecture.

**Key Implementations:**
- **Bootstrap Initialization:** Created `bootstrap.php` to handle database connections, environment configuration, and dependency injection.
- **Centralized Routing:** Transformed `public/index.php` into the single entry point (Front Controller) for both GET and POST requests.
- **Repository Pattern:** Separated database logic from business logic by introducing Repositories (e.g., `UserRepository`, `ProjectRepository`).
- **Models:** Created strongly-typed PHP classes to represent database tables (e.g., `User`, `Project`, `Course`).

---

## Phase 2: Security & Authentication System
**Goal:** Implement a secure access management system to protect user data and ensure only authorized owners can modify their portfolios.

**Key Implementations:**
- **Auth Layer:** Created `AuthController` and `AuthServices` to handle Signup, Login, and Logout.
- **Session Management:** Enforced strict `$_SESSION` validation across all CRUD operations.
- **Security Protocols:** Implemented secure password hashing (`password_hash`) and validation checks for email/password updates.
- **Error Handling:** Created dedicated system error views (`accessNotAuthorized.php`, `pageNotFound.php`, `accountInactive.php`).

---

## Phase 3: The Admin Dashboard & CRUD Operations
**Goal:** Provide portfolio owners with a secure, centralized dashboard to manage their content.

**Key Implementations:**
- **Dashboard Layout:** Built a unified layout (`app/Views/user/OwnerView/index.php`) featuring a persistent sidebar and top navigation.
- **Entity Management:** Designed standard Create/Read/Update/Delete (CRUD) forms for all entities:
  - Projects
  - Courses & Lectures
  - Blogs & Blog Posts
  - Certifications
  - Media & Assets
- **CSS Standardization:** Applied `public/assets/admin.css` universally to ensure all forms and tables adhere to a clean, modern administrative aesthetic.

---

## Phase 4: Dynamic Guest Portfolios & Routing Fixes (Most Recent Plan)
**Goal:** Allow users to share their portfolios via personalized URLs, ensuring visitors only see content belonging to that specific user.

**Key Implementations:**
- **Dynamic Routing:** Rewrote the routing engine in `public/index.php` to parse `?url=username/subpage` (e.g., `?url=johndoe/projects`).
- **Context Preservation:** Updated the guest navbar (`_navbar.php`) to dynamically extract the portfolio owner's username and inject it into all navigation links, preventing context loss.
- **Controller Filtering:** Updated `UserSiteController.php` to accept a `$userId` argument across all its index methods.
- **Repository Filtering:** Modified repository methods (like `findAllActive($userId)`, `findPublished($limit, $offset, $userId)`) to guarantee queries are isolated to the portfolio owner.

---

## Phase 5: Visitor Interaction & Profile Personalization
**Goal:** Enable visitor engagement and allow portfolio owners to personalize their landing pages.

**Key Implementations:**
- **Contact Messaging:** Implemented `ContactMessageController` and Repositories to allow public visitors to send messages, which populate in the user's secure dashboard.
- **Profile Customization:** Built a `Profile` entity to manage user titles, bios, and automatically generated avatar initials.
- **System Landing Page:** Designed a global system landing page (`app/Views/guest/index.php`) to attract new users to sign up and build their own portfolios.

---

### Current Status
The system is now a robust, multi-tenant SaaS-style platform. Users can securely log in, populate their portfolios via the admin panel, and direct visitors to their dynamically generated, isolated public portfolios.
