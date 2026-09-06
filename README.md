<div align="center">

# SkillSwap

### University Peer Skill Exchange Platform

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4.svg)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1.svg)](https://www.mysql.com/)

**Exchange skills with university peers. Teach what you know. Learn what you need.**

[🔗 **Live Demo**](https://skillswap.alwaysdata.net)

</div>

---

## About

SkillSwap is a web-based platform that connects university students for **peer-to-peer skill exchange**. Students list skills they can teach and skills they want to learn, and the platform's smart matching algorithm finds the most compatible partners on campus — entirely free of charge.

Built with PHP, MySQL, and a modern Bento-inspired UI design. Supports **English and Arabic** (with full RTL layout).

---

## Features

### Student Features
- **Smart Compatibility Matching** — Two-way skill overlap algorithm with % score
- **Swap Meter** — Visual representation of Give vs Get balance per match
- **Two-Way Match Detection** — Highlights mutual (both-direction) matches
- **Skill Profile Management** — List offered (teaching) and wanted (learning) skills with proficiency levels
- **Swap Requests** — Send, accept, reject, or cancel skill exchange proposals
- **Session Scheduling** — Schedule in-person or online learning sessions with date, time, and location
- **Ratings & Reviews** — Rate partners after completed swaps (1-5 stars + comment)
- **Search & Filter** — Search by name, major, skill; filter by skill category

### Admin Features
- **Platform Overview Dashboard** — KPI cards: total users, skills, swaps, satisfaction
- **User Management** — View all users, block/activate student accounts
- **Skills Catalog Management** — Add, edit, or remove skills from the platform catalog
- **Swap Requests Audit** — Monitor all swap requests across the platform
- **Reviews & Reports** — View all ratings and user feedback
- **Admin Password Change** — Secure password update from dashboard
- **System Audit Trail** — All admin actions are logged

### UI/UX
- **Modern Bento Design** — Clean card-based layout with gradient accents
- **Fully Responsive** — Works on desktop, tablet, and mobile
- **Bilingual (i18n)** — English and Arabic with automatic RTL layout switch
- **Flash Messages** — Success/error/info notifications
- **Avatar Support** — Profile images with upload capability
- **Language Switcher** — One-click language toggle, persists via cookie

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| **Backend** | PHP 8+ (vanilla, no framework) |
| **Database** | MySQL / MariaDB (XAMPP) |
| **Frontend** | HTML5, CSS3, Vanilla JavaScript |
| **Design** | Custom Bento UI, CSS Variables, Responsive Grid |
| **Server** | Apache (XAMPP) / alwaysdata hosting |
| **Auth** | PHP Sessions, `password_hash()` / `password_verify()` |

---

## Installation

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL)
- PHP 8.0 or higher
- Web browser

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/alaamohmeed/SkillSwap.git
   ```
   Move the `SkillSwap` folder into your XAMPP `htdocs` directory.

2. **Start XAMPP**
   - Open XAMPP Control Panel
   - Start **Apache** and **MySQL**

3. **Auto-Initialize Database**
   - Open your browser and navigate to:
     ```
     http://localhost/SkillSwap/
     ```
   - The application will **automatically create** the `skillswap` database, all tables, and seed demo data on first visit.

   > Alternatively, import manually via phpMyAdmin:
   > - Open `http://localhost/phpmyadmin`
   > - Create a database named `skillswap`
   > - Import `database/skillswap.sql`

4. **Done!** The landing page will load. Use the demo accounts below to log in.

---

## Database Schema

The platform uses **8 relational tables**:

| Table | Description |
|-------|------------|
| `users` | User accounts (students + admins) with profile info |
| `skills` | Master skills catalog organized by category |
| `user_skills_offered` | Skills each student can teach (with proficiency level) |
| `user_skills_wanted` | Skills each student wants to learn |
| `swap_requests` | Skill exchange proposals between students |
| `sessions` | Scheduled learning sessions tied to accepted swaps |
| `ratings` | Post-swap reviews and star ratings |
| `admin_logs` | Audit trail of all admin actions |

### Skill Categories
- **Programming** — Python, JavaScript, React, PHP, MySQL, HTML/CSS, Data Science
- **Design & Creative** — UI/UX (Figma), Graphic Design, Video Editing, 3D Modeling
- **Languages** — French, German, Spanish, Academic English
- **Business & Career** — Digital Marketing, Public Speaking, Financial Modeling
- **Music & Arts** — Acoustic Guitar, Music Production
- **Photography** — Portrait/Event Photography, Photo Retouching

---

## Demo Accounts

All demo accounts use password: `password123`

| Role | Name | Email | University |
|------|------|-------|------------|
| **Admin** | System Administrator | admin@skillswap.edu | SkillSwap University Hub |
| Student | Alex Rivera | alex.rivera@campus.edu | Metro State University |
| Student | Elena Rostova | elena.r@tech.edu | State Polytechnic |
| Student | Tariq Mansoor | tariq.m@univ.edu | National University |
| Student | Chloe Dubois | chloe.d@arts.edu | Central Arts College |
| Student | Marcus Chen | marcus.c@inst.edu | Institute of Technology |
| Student | Sarah Jenkins | sarah.j@univ.edu | City University |

---

## Project Structure

```
SkillSwap/
├── index.php                  # Public landing page
├── config/
│   └── database.php           # DB connection (PDO) & auto-init
├── database/
│   └── skillswap.sql          # Full schema + seed data
├── includes/
│   ├── functions.php          # Core helpers, matching algorithm, auth
│   ├── lang.php               # i18n: EN/AR translations dictionary
│   ├── header.php             # HTML head + navbar
│   ├── footer.php             # Page footer + scripts
│   ├── sidebar.php            # App sidebar navigation
│   └── auth_check.php         # Login/role guard middleware
├── auth/
│   ├── login.php              # User login
│   ├── register.php           # Student registration
│   └── logout.php             # Session destroy
├── student/
│   ├── dashboard.php          # Match discovery hub
│   ├── profile.php            # Manage skills & bio
│   ├── requests.php           # Incoming/outgoing swap requests
│   ├── sessions.php           # Scheduled learning sessions
│   └── ratings.php            # Reviews & ratings
├── admin/
│   ├── dashboard.php          # Admin KPI overview
│   ├── users.php              # User directory management
│   ├── skills.php             # Skills catalog management
│   ├── requests.php           # Swap requests audit
│   └── reports.php            # Reviews & reports
├── api/
│   ├── get_matches.php        # Fetch matches for current user
│   ├── send_request.php       # Create swap request
│   └── update_request_status.php  # Accept/reject/cancel
├── assets/
│   ├── css/                   # Stylesheets
│   ├── js/                    # JavaScript
│   └── images/                # Avatars & illustrations
├── LICENSE                    # MIT License
└── README.md                  # This file
```

---

## How the Matching Algorithm Works

The compatibility score between two students is calculated as:

```
Compatibility % = (Matched Skills × 2) / (Total Skills of Both Users) × 100
```

**Two-directional matching:**
1. **They Teach Me** — Skills the candidate offers that I want to learn
2. **I Teach Them** — Skills I offer that the candidate wants to learn

**Scoring rules:**
- Base score is scaled to a generous range (15% - 100%)
- **Mutual matches** (both directions have overlaps) get a minimum score of 75%
- Results are sorted: mutual matches first, then by highest compatibility

**Swap Meter** shows the visual balance:
- **Give (Teach)** bar — percentage of skills you'd teach
- **Get (Learn)** bar — percentage of skills you'd learn

---

## Bilingual Support (i18n)

- **Languages:** English (default) and Arabic
- **RTL Support:** Full right-to-left layout when Arabic is selected
- **Switch Language:** Click the language button in the navbar (`?lang=ar` or `?lang=en`)
- **Persistence:** Language preference saved in session + cookie (30 days)
- **Coverage:** All UI labels, buttons, headings, and status messages are translated

---

## API Endpoints

| Endpoint | Method | Description |
|----------|--------|-------------|
| `api/get_matches.php` | GET | Returns matching students for the logged-in user |
| `api/send_request.php` | POST | Creates a new swap request |
| `api/update_request_status.php` | POST | Updates swap request status (accept/reject/cancel) |

All API endpoints require an active session (logged-in user).

---

## License

This project is licensed under the **MIT License** — see the [LICENSE](LICENSE) file for details.

```
MIT License - Copyright (c) 2026 SkillSwap Team
```

---

<div align="center">

**Built with PHP & MySQL for university campuses everywhere.**

[🔗 Live Demo](https://skillswap.alwaysdata.net) | [📂 GitHub](https://github.com/alaamohmeed/SkillSwap)

</div>
