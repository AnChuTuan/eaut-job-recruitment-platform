# CVMOI — Online Job Recruitment Platform

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=flat&logo=tailwind-css&logoColor=white)](https://tailwindcss.com/)
[![Railway](https://img.shields.io/badge/Deployed_on-Railway-0B0D0E?style=flat&logo=railway&logoColor=white)](https://eaut-job-recruitment-platform-production.up.railway.app)

**CVMOI** is a full-stack web-based recruitment platform built with **Laravel 13 (MVC)**, **Tailwind CSS**, and **MySQL 8.0**. Developed by **Group 6 (Class DCIT.14.2)** at East Asia University of Technology (EAUT), the platform streamlines the end-to-end hiring workflow across **Candidates**, **Employers**, and **Administrators** with strict Role-Based Access Control (RBAC), KYC company verification, FIFO job moderation, and immutable audit logging.

- **Live Production URL:** [https://eaut-job-recruitment-platform-production.up.railway.app](https://eaut-job-recruitment-platform-production.up.railway.app)
- **Source Code Repository:** [https://github.com/AnChuTuan/eaut-job-recruitment-platform](https://github.com/AnChuTuan/eaut-job-recruitment-platform)

---

## Key Features

### 1. Guest & Candidate Portal
- **Multi-Criteria Job Search & JD Viewing (UC1):** Filter active jobs by keyword (Vietnamese diacritic-insensitive), city, salary range, experience, level, and employment type, with persistent pagination and 6 fallback recommendations when no results match.
- **One-Click Job Application (UC2):** Apply via modal using a saved CV or direct upload (`PDF`, `DOC`, `DOCX` $\le$ 5MB). Enforces duplicate-application prevention at both application and database (`UNIQUE(job_id, user_id)`) layers inside a database transaction.
- **Candidate Profile & CV Manager (UC9):** Manage up to **5 CVs** (set default/delete), toggle profile visibility (`is_searchable`), and track dynamic profile `completion_score` (0–100%).

### 2. Employer Portal
- **Company Profile Management (UC5):** Create and update company information (name, tax ID, address, website, size, and logo upload).
- **Company KYC Verification (UC3):** Upload business license documents (`PDF`) for Admin review. Prevents duplicate submissions while `pending` or `verified`.
- **Job Posting & Lifecycle Management (UC7):** Create drafts (`draft`), preview, and submit jobs for moderation (`pending`) once KYC-verified. Validates future deadlines and salary bounds (`salary_max >= salary_min`), and automatically reverts edited `active` jobs to `pending` for re-moderation.
- **Applicant Management (UC4):** View applicants per job with server-side ownership checks (`403 Forbidden` on cross-company access), preview CVs, and transition statuses (`Pending` $\rightarrow$ `Reviewing` $\rightarrow$ `Shortlisted` $\rightarrow$ `Hired` / `Rejected`) with candidate notifications.

### 3. Admin Governance Console
- **Admin Dashboard & Real-Time KPIs:** Overview metrics for users by role, pending KYC requests, pending jobs, and total applications.
- **User Account Management & Immutable Audit Logs (UC6):** Filter users by keyword/role/status, execute `Warn`, `Suspend`, `Ban`, or `Reactivate`, trigger password recovery, and record all administrative actions in an append-only `audit_logs` table. Suspended/banned accounts are immediately logged out via `EnsureAccountIsActive` middleware.
- **FIFO Job Moderation Queue (UC8):** Review pending jobs strictly in First-In-First-Out order (`ORDER BY created_at ASC`). Approve (`active`), Reject with mandatory reason (`rejected`), or Ban fraudulent listings (`banned`).

---

## Tech Stack & Architecture

| Layer | Technology |
| :--- | :--- |
| **Backend Framework** | Laravel 13 (PHP 8.x, MVC Architecture, Eloquent ORM) |
| **Frontend** | Laravel Blade Templates, Tailwind CSS |
| **Database** | MySQL 8.0 (3NF Schema, 11 Migrations, Composite B-Tree Indexes) |
| **Authentication & Security** | Laravel Auth, Bcrypt (cost 12), CSRF Protection, RBAC & `EnsureAccountIsActive` Middleware |
| **Transactional Email** | Resend HTTPS API (Port 443) |
| **Deployment & CI/CD** | Railway Cloud (FrankenPHP) + GitHub Auto-Deploy on `main` |

---

## Demo & Test Accounts (Production)

The production environment on Railway is pre-seeded via `AdminUserSeeder` and `SampleDataSeeder` with the following accounts:

| Role | Display Name | Login Email | Default Password | Status |
| :--- | :--- | :--- | :--- | :---: |
| **Admin** | Nguyễn Admin | `admin@eaut.edu.vn` | `password` | `active` |
| **Employer** | FPT Software HR | `hr@fpt.com` | `password` *(if changed during reset testing, use the updated password)* | `active` |
| **Candidate** | Nguyễn Văn An | `nguyenvanan@eaut.edu.vn` | `password` | `active` |

> **Note on Transactional Email (Resend API Sandbox):**
> Due to Resend API free sandbox tier restrictions (without a custom verified domain), outbound transactional emails (such as password reset links via `/forgot-password` over HTTPS Port 443) currently apply exclusively to the verified account owner email **`20231750@eaut.edu.vn`**.

---

## Local Development Setup

### Prerequisites
- PHP $\ge$ 8.2 & Composer
- Node.js $\ge$ 18 & NPM
- MySQL 8.0

### Installation Steps

```bash
# 1. Clone the repository
git clone https://github.com/AnChuTuan/eaut-job-recruitment-platform.git
cd eaut-job-recruitment-platform

# 2. Install PHP & Frontend dependencies
composer install
npm install

# 3. Configure environment variables
cp .env.example .env
php artisan key:generate
```

Update your `.env` file with your local MySQL credentials and Resend API key:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cvmoi_db
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=resend
RESEND_KEY=your_resend_api_key
```

```bash
# 4. Run database migrations and seeders
php artisan migrate --seed

# 5. Create public storage symlink (for CVs, logos, and KYC documents)
php artisan storage:link

# 6. Build frontend assets and start the development server
npm run build
php artisan serve
```

Visit `http://127.0.0.1:8000` in your browser.

---

## Team Members & Contributions (Group 6 — DCIT.14.2)

| No. | Full Name | Student ID | Role & Responsibilities | Contribution |
| :---: | :--- | :---: | :--- | :---: |
| 1 | **Chu Tuấn An** *(Lead)* | `20231750` | 3NF Database & Migrations, Overall Use Case & Class Diagrams, Laravel 13 MVC Scaffold, Auth & RBAC Middleware, Resend Email API, GitHub Review/Merge, Railway Deployment, Final Report Formatting, Final System Testing. | **23%** |
| 2 | **Nguyễn Quang Đoàn** | `20231689` | **UC1** (Job Search & JD), **UC2** (Job Application), **UC9** (Candidate Profile & max 5 CVs); Activity/Sequence Diagrams, Implementation, Report, Final System Testing. | **20%** |
| 3 | **Nguyễn Trung Nguyên** | `20231467` | **UC6** (User Account Management), **Admin Dashboard & Real-Time KPIs**, Immutable Audit Logs; Activity/Sequence Diagrams, Implementation, Report, Final System Testing. | **20%** |
| 4 | **Vũ Viết Dương** | `20231888` | **UC3** (Company KYC Verification), **UC4** (Applicant Management), **UC5** (Company Profile); Activity/Sequence Diagrams, Implementation, Report, Final System Testing. | **19%** |
| 5 | **Dương Tấn Tài** | `20231470` | **UC7** (Job Posting & Lifecycle), **UC8** (Admin FIFO Job Moderation); Activity/Sequence Diagrams, Implementation, Report, Final System Testing. | **18%** |

---

## License

This project is developed for academic purposes as part of the Web Programming course at East Asia University of Technology (EAUT).
