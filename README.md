<h1 align="center">
  🚀 Sci Code | Portfolio CMS
</h1>

<p align="center">
  <strong>A full-stack, bilingual Portfolio & Content Management System</strong><br/>
  Built with Laravel 13 · Vue 3 · Inertia.js · Tailwind CSS
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
  <img src="https://img.shields.io/badge/Vue.js-3-4FC08D?style=for-the-badge&logo=vue.js&logoColor=white" />
  <img src="https://img.shields.io/badge/Inertia.js-2-7C3AED?style=for-the-badge&logo=inertia&logoColor=white" />
  <img src="https://img.shields.io/badge/TailwindCSS-3-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" />
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white" />
</p>

---

## ✨ Overview

**Sci Code Portfolio CMS** is a modern, bilingual (Arabic 🇸🇦 / English 🇬🇧) personal portfolio and content management system designed for developers who want full control over their online presence without relying on third-party platforms.

The system is divided into two main parts:
- **🌐 Public Website** — A stunning, responsive portfolio showcasing projects, skills, experience, and more.
- **🔒 Admin Dashboard** — A feature-rich control panel to manage all content dynamically without touching any code.

---

## 🏗️ Features

### 🌍 Public Portfolio
| Section | Description |
|---|---|
| **Hero / About Me** | Personalized intro with photo, bio, and CTA buttons |
| **Projects** | Showcase portfolio projects with categories, images & tech stack |
| **Skills** | Visual skill cards with proficiency levels |
| **Services** | Services offered with icons and descriptions |
| **Timeline** | Career & education history |
| **Certifications** | Certificates with verification links |
| **Testimonials** | Client/colleague testimonials |
| **Blog** | Full blog with categories and bilingual posts |
| **Resources** | Curated resources & tools |
| **Contact** | Contact form with message management |
| **Newsletter** | Email subscription & campaign management |

### 🔐 Admin Dashboard
- 📊 **Analytics** — Visitor stats, traffic overview
- 📝 **Content Management** — Edit all sections, projects, blog posts
- 💬 **Messages** — Manage contact form submissions
- 📧 **Newsletter** — Subscriber management & campaigns
- 🧾 **Project Requests** — Handle incoming project inquiries
- 📁 **Resume** — Upload & manage downloadable CV
- ⚙️ **Settings** — Site-wide settings management
- 📋 **Activity Log** — Track all admin actions

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| **Backend** | PHP 8.3 + Laravel 13 |
| **Frontend** | Vue 3 + Inertia.js (SPA-like experience) |
| **Styling** | Tailwind CSS 3 |
| **Database** | SQLite (default) / MySQL (configurable) |
| **i18n** | vue-i18n + spatie/laravel-translatable |
| **Auth** | Laravel Breeze |
| **Build Tool** | Vite 8 |
| **Charts** | Chart.js + vue-chartjs |
| **Icons** | Heroicons + Lucide Vue |
| **State** | Pinia |

---

## ⚡ Quick Start

### Prerequisites
- PHP >= 8.3
- Composer
- Node.js >= 18
- npm

### Installation

```bash
# 1. Clone the repository
git clone https://github.com/MojeebAlmahmoudi/sci-code-portfolio.git
cd sci-code-portfolio

# 2. Install PHP dependencies
composer install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Create SQLite database and run migrations
touch database/database.sqlite
php artisan migrate --seed

# 5. Install Node dependencies
npm install

# 6. Build frontend assets
npm run build

# 7. Create storage symlink
php artisan storage:link
```

Or use the all-in-one setup script:
```bash
composer run setup
```

### Run Development Server

```bash
composer run dev
```

This starts all services concurrently:
- `php artisan serve` → Laravel backend on http://localhost:8000
- `npm run dev` → Vite HMR
- `php artisan queue:listen` → Job queue
- `php artisan pail` → Log viewer

---

## 🔑 Default Admin Credentials

> ⚠️ **Change these immediately after first login!**

| Field | Value |
|---|---|
| Email | `admin@admin.com` |
| Password | `password` |

Admin panel is accessible at: **http://localhost:8000/admin**

---

## 🌐 Bilingual Support (AR / EN)

The entire system supports both **Arabic** and **English**:

- Content stored as JSON translations using `spatie/laravel-translatable`
- Frontend language switching via `vue-i18n`
- Admin dashboard supports entering content in both languages simultaneously
- RTL/LTR layout support

---

## 🧪 Running Tests

```bash
# Run all tests
php artisan test

# Run specific feature tests
php artisan test --filter=SectionTest
```

---

## 📁 Project Structure

```
├── app/
│   ├── Features/          # Domain-driven feature modules
│   │   ├── Blog/          # Blog posts & categories
│   │   ├── Certifications/
│   │   ├── Dashboard/
│   │   ├── Messages/
│   │   ├── Newsletter/
│   │   ├── Projects/
│   │   ├── ProjectRequests/
│   │   ├── Resources/
│   │   ├── Resume/
│   │   ├── Sections/      # Homepage sections
│   │   ├── Services/
│   │   ├── Settings/
│   │   ├── Site/          # Public-facing pages
│   │   ├── Skills/
│   │   ├── Testimonials/
│   │   └── Timeline/
│   ├── Models/
│   └── Http/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── js/                # Vue components & pages
│   └── css/
└── routes/
```

---

## 📸 Image Handling

The system includes smart client-side image compression:
- Images are compressed **before upload** to < 150KB
- Supports WebP, PNG, JPG formats
- Old images are only deleted **after** successful save (data safety)
- SEO-friendly `alt` text and `caption` fields for all images

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

<p align="center">
  Built with ❤️ by <a href="https://github.com/MojeebAlmahmoudi">Mojeeb Almahmoudi</a>
</p>
