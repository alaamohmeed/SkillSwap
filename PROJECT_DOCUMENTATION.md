# 🎓 SkillSwap — University Peer-to-Peer Skill Exchange Platform
## Comprehensive Technical & Functional Project Documentation

---

## 1. Executive Summary & Problem Statement

### 1.1 Background & Motivation
In modern university environments, students acquire specialized technical, creative, and academic capabilities across diverse faculties (e.g., Computer Science, Digital Design, Business Analytics, Languages, Engineering). However, knowledge sharing across departments is typically informal, disorganized, or blocked by commercial paywalls and tutoring costs.

### 1.2 The SkillSwap Solution
**SkillSwap** is a full-stack, barter-based university peer-learning platform. It allows students to exchange skills on a mutual, non-monetary basis: **"Teach what you know, learn what you need."**

The platform introduces an algorithmic matching engine, the signature **Swap Meter**, a multi-stage swap workflow, session scheduling, and a verified peer reputation system—packaged in a modern SaaS interface with full **Arabic & English (RTL & LTR)** bilingual support.

---

## 2. System Architecture & Tech Stack

```mermaid
graph TD
    Client["Client Browser (Desktop & Mobile)"] -->|HTTP / HTTPS| WebServer["Apache Web Server (XAMPP)"]
    
    subgraph CoreEngine ["PHP 8.2 Core Backend Engine"]
        Router["Page Controllers & Authentication Guards"]
        Lang["i18n Engine (English / Arabic RTL)"]
        MatchingEngine["Algorithmic Match Engine & Swap Meter"]
        DataLayer["PDO Database Handler (Prepared Statements)"]
    end
    
    WebServer --> CoreEngine
    DataLayer -->|SQL Queries| DB[("MySQL Database (phpMyAdmin / skillswap)")]
    
    subgraph PresentationLayer ["Modern UI/UX Presentation Layer"]
        CSS["Bento & SaaS Design Tokens (style.css)"]
        Fonts["Sora + Plus Jakarta Sans + Cairo + JetBrains Mono"]
        JS["Interactive Modals, Live Preview & Tab System (main.js)"]
    end
    
    CoreEngine --> PresentationLayer
```

### 2.1 Technology Stack Details

| Layer | Technology | Details |
|---|---|---|
| **Server / Runtime** | PHP 8.2+ (XAMPP) | Object-oriented PDO database abstraction, strict session security, sanitization filters. |
| **Database** | MySQL 8.0+ / MariaDB | Relational schema with foreign key constraints and indexed queries via phpMyAdmin. |
| **Frontend Styling** | Pure CSS3 & Modern Tokens | CSS Custom Properties, Bento Grid layout, Glassmorphism, CSS Transitions. |
| **Localization (i18n)** | Custom PHP Engine (`includes/lang.php`) | Session/Cookie-persisted bilingual dictionary with full Arabic RTL layout mirroring. |
| **Typography** | Google Fonts | **Sora** (Headings), **Plus Jakarta Sans** (Body), **Cairo** (Arabic RTL), **JetBrains Mono** (Data). |
| **Asset Storage** | Native Upload Handler | Mime-validated image processing stored in `assets/images/uploads/`. |

---

## 3. Database Architecture & Data Dictionary

The database is titled **`skillswap`** and contains 8 relational tables.

```mermaid
erDiagram
    USERS ||--o{ USER_SKILLS_OFFERED : "offers (teaches)"
    USERS ||--o{ USER_SKILLS_WANTED : "wants (learns)"
    USERS ||--o{ SWAP_REQUESTS : "sends / receives"
    USERS ||--o{ RATINGS : "rates / is rated"
    USERS ||--o{ ADMIN_LOGS : "triggers"
    SKILLS ||--o{ USER_SKILLS_OFFERED : "categorizes"
    SKILLS ||--o{ USER_SKILLS_WANTED : "categorizes"
    SWAP_REQUESTS ||--o{ SESSIONS : "schedules"
    SWAP_REQUESTS ||--o{ RATINGS : "evaluated in"

    USERS {
        int id PK
        string full_name
        string email
        string password
        string university
        string major
        text bio
        string profile_image
        enum role "student, admin"
        enum status "active, blocked, pending"
        datetime created_at
    }

    SKILLS {
        int id PK
        string name
        string category
        int created_by FK
        datetime created_at
    }

    USER_SKILLS_OFFERED {
        int id PK
        int user_id FK
        int skill_id FK
        enum level "beginner, intermediate, advanced"
        datetime created_at
    }

    USER_SKILLS_WANTED {
        int id PK
        int user_id FK
        int skill_id FK
        datetime created_at
    }

    SWAP_REQUESTS {
        int id PK
        int sender_id FK
        int receiver_id FK
        int offered_skill_id FK
        int wanted_skill_id FK
        text message
        enum status "pending, accepted, rejected, completed, cancelled"
        datetime created_at
    }

    SESSIONS {
        int id PK
        int swap_id FK
        date session_date
        time session_time
        string location_or_link
        enum status "upcoming, completed, cancelled"
        text notes
        datetime created_at
    }

    RATINGS {
        int id PK
        int swap_id FK
        int rated_user_id FK
        int rated_by_id FK
        int rating "1 to 5"
        text comment
        datetime created_at
    }

    ADMIN_LOGS {
        int id PK
        int admin_id FK
        string action
        datetime created_at
    }
```

---

## 4. Algorithmic Matching Engine & Swap Meter

### 4.1 Compatibility Score Formula
When student $A$ searches for partners on the platform, the matching engine calculates a **Compatibility Percentage** with every candidate student $B$:

$$\text{Compatibility}(A, B) = \min\left(100, \; (\text{Mutual Base}) + (\text{Supply/Demand Bonus}) + (\text{Reputation Weight})\right)$$

Where:
1. **Direct Mutual Match (80% Base)**: Student $A$ teaches what $B$ wants, **AND** student $B$ teaches what $A$ wants.
2. **One-Way Teaching Match (40% Base)**: Student $B$ offers at least one skill on $A$'s wishlist.
3. **Skill Overlap Bonus (+10% to +20%)**: Proportional to the number of shared categories and proficiency levels.
4. **Reputation Multiplier**: Candidates with an average peer rating $\ge 4.5$ receive an added priority boost.

### 4.2 The Signature "Swap Meter"
The **Swap Meter** visually conveys the exchange balance between two students:
- **Left Bar (Teal / Emerald)**: Number of skills you give/teach them ($\text{Give Weight} = \frac{\text{Give}}{\text{Give} + \text{Get}} \times 100\%$).
- **Right Bar (Warm Amber)**: Number of skills they teach you ($\text{Get Weight} = \frac{\text{Get}}{\text{Give} + \text{Get}} \times 100\%$).

---

## 5. Core Platform Features & User Flows

```mermaid
sequenceDiagram
    autonumber
    actor StudentA as Student A (Mentor)
    actor StudentB as Student B (Learner)
    participant Engine as SkillSwap Platform
    participant DB as MySQL DB

    StudentA->>Engine: Set Profile (Offers Figma, Wants React)
    StudentB->>Engine: Set Profile (Offers React, Wants Figma)
    Engine->>DB: Store Skill Vectors
    StudentA->>Engine: Open Match Discovery Dashboard
    Engine-->>StudentA: Displays Student B with 94% Compatibility & Swap Meter
    StudentA->>Engine: Propose Swap (Figma ⇄ React)
    Engine->>DB: Record Swap Request (status = pending)
    StudentB->>Engine: Views Swap Request in "Incoming Requests"
    StudentB->>Engine: Clicks "Accept Swap"
    Engine->>DB: Update status to accepted
    StudentA->>Engine: Schedules Session (Date, Time, Zoom Link)
    Engine->>DB: Store Session (status = upcoming)
    StudentA->>Engine: Completes Session & Submits 5★ Review
    Engine->>DB: Store Rating & Recalculate Reputation Score
```

### 5.1 Student Capabilities
1. **Match Discovery Hub**: Filter by discipline (Software, Design, Languages, Business), search by keyword, and view compatibility badges.
2. **Dual Skill Pools**: Manage "Skills I Can Teach" (with Beginner/Intermediate/Advanced level) and "Skills I Want to Learn".
3. **Custom Skill Catalog Addition**: Students can suggest and introduce new disciplines into the university catalog.
4. **Profile Photo Upload**: Upload custom avatar photos with instant client-side preview and server-side mime validation.
5. **Request Management**: Tabbed interface for Incoming vs. Outgoing swap proposals.
6. **Session Scheduler**: Set date, time, on-campus location or virtual meeting link (Google Meet / Zoom).
7. **Reputation & Review Hub**: Receive and provide 1-5 star peer feedback with written comments.

### 5.2 Administrator Capabilities
1. **Analytics & KPI Dashboard**: Track active students, registered skills, total swaps executed, and platform-wide satisfaction.
2. **User Moderation**: Filter user directory, toggle active/blocked account status, and assign admin roles.
3. **Skills Catalog Management**: Add standard university subjects, categorize disciplines, and remove obsolete skills.
4. **Swap Audit Trail**: Real-time log of all exchange proposals, statuses, and connected sessions.
5. **Review Moderation**: Inspect student reviews and remove inappropriate content.

---

## 6. Internationalization (i18n) & RTL Engine

The platform includes a built-in bilingual translation dictionary ([`includes/lang.php`](file:///c:/xampp/htdocs/SkilllSwap/includes/lang.php)):

- **Language Toggle**: 1-click switch between **`English 🇬🇧`** and **`العربية 🇸🇦`**.
- **State Persistence**: Saved across `$_SESSION['lang']` and cookie `skillswap_lang`.
- **RTL Mirroring**: When Arabic is active, the application:
  - Dynamically sets `<html lang="ar" dir="rtl">`.
  - Mirrors the sidebar navigation to the right edge.
  - Aligns data tables, form inputs, badges, and icon indicators.
  - Loads the specialized Arabic font **Cairo**.

---

## 7. UI/UX Design System & Color Palette

### 7.1 Harmonious Color Tokens

```
Primary Brand (Electric Indigo):   #4F46E5  |  Light: #EEF2FF  |  Border: #C7D2FE
Teaching Accent (Mint Emerald):    #059669  |  Light: #ECFDF5  |  Border: #A7F3D0
Learning Accent (Warm Amber):      #D97706  |  Light: #FFFBEB  |  Border: #FDE68A
Surface Canvas:                    #F8FAFC  |  Card Surface: #FFFFFF  |  Border: #E2E8F0
Typography Ink:                    #0F172A  |  Muted: #475569  |  Faint: #94A3B8
```

---

## 8. Directory & Folder Structure

```
c:\xampp\htdocs\SkilllSwap/
├── index.php                      # Public Landing Page with Bento Showcase
├── export_view.php                # View Renderer for Headless Screenshot Export
├── capture_pages.ps1              # Automation Script for High-Res JPG Generation
├── config/
│   └── database.php               # PDO Database Connection & Auto-Recovery
├── database/
│   └── skillswap.sql              # Complete Schema & Demo University Seed Data
├── includes/
│   ├── header.php                 # Global Header with Dynamic RTL & Language Switcher
│   ├── footer.php                 # Global Footer & Dynamic Modals (Swap, Session, Rating)
│   ├── sidebar.php                # App Navigation Sidebar with Badges
│   ├── functions.php              # Matching Algorithm, Swap Meter & Helper Functions
│   ├── lang.php                   # Bilingual Translation Engine & Switcher
│   └── auth_check.php             # Route Guards (require_student, require_admin)
├── auth/
│   ├── login.php                  # Login Page with 1-Click Demo Credentials
│   ├── register.php               # Student Registration Form
│   └── logout.php                 # Secure Session Destroyer
├── student/
│   ├── dashboard.php              # Match Discovery Hub & Partner Directory
│   ├── profile.php                # Profile Editor, Photo Upload & Skills Manager
│   ├── requests.php               # Incoming & Outgoing Swap Proposal Manager
│   ├── sessions.php               # Learning Session Scheduler & Meeting Hub
│   └── ratings.php                # Reputation Scorecard & Feedback Log
├── admin/
│   ├── dashboard.php              # Administrator Overview & Platform Analytics
│   ├── users.php                  # User Management & Account Status Controls
│   ├── skills.php                 # Skills Catalog & Category Editor
│   ├── requests.php               # Platform-Wide Swap Audit Log
│   └── reports.php                # Peer Review & Feedback Moderation
├── api/
│   ├── send_request.php           # AJAX / POST Endpoint for Swap Proposals
│   ├── update_request_status.php  # AJAX / POST Endpoint for Swap Acceptance
│   └── get_matches.php            # JSON API for Dynamic Match Filtering
├── exports/                       # High-Resolution JPG Page Exports for Presentation
│   ├── 01_Landing_Page.jpg
│   ├── 02_Student_Dashboard.jpg
│   ├── 03_Student_Profile_Skills.jpg
│   ├── 04_Swap_Requests.jpg
│   ├── 05_Reputation_Reviews.jpg
│   ├── 06_Admin_Dashboard.jpg
│   ├── 07_Arabic_RTL_Landing.jpg
│   └── 08_Arabic_RTL_Student_Dashboard.jpg
└── assets/
    ├── css/
    │   └── style.css              # Bento SaaS Design System, Animations & RTL Rules
    ├── js/
    │   └── main.js                # Modal Controller, Tab Switcher & Quick Fill
    └── images/
        ├── logo.svg               # Geometric Hex Exchange Brand Logo
        ├── default_avatar.svg     # Default User Avatar
        ├── alex.svg, elena.svg... # Student Avatars
        └── uploads/               # Destination for User Profile Photos
```

---

## 9. Installation & Deployment Guide

### 9.1 Prerequisites
- **XAMPP** (with Apache and MySQL / MariaDB enabled).
- **PHP Version**: 8.0 or higher.
- **Web Browser**: Microsoft Edge, Google Chrome, Firefox, or Safari.

### 9.2 Setup Instructions
1. Place the project folder into your XAMPP root:
   ```
   C:\xampp\htdocs\SkilllSwap
   ```
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin/` or let the application automatically initialize the database on first visit.
4. Navigate to the application in your browser:
   ```
   http://localhost/SkilllSwap/
   ```

---

## 10. Demo Credentials for Presentation Gallery

| Account Role | Full Name | Email Address | Password | Focus & Skills |
|---|---|---|---|---|
| **Student (Primary)** | Alex Rivera | `alex.rivera@campus.edu` | `password123` | Computer Science (React, Python, Node.js) |
| **Student (Partner)** | Elena Rostova | `elena.r@tech.edu` | `password123` | Digital Arts & UI/UX (Figma, Illustration) |
| **Student (Business)**| Marcus Vance | `marcus.v@biz.edu` | `password123` | Economics (Excel, Financial Modeling) |
| **Administrator** | Administrator | `admin@skillswap.edu` | `password123` | Platform Supervision & Audit Access |

---

## 11. Verification & Quality Assurance

- **PHP Syntax Validation**: Verified clean syntax across all 24 PHP scripts with zero lint errors.
- **Responsive Layout**: Tested across Desktop (`1440px`), Tablet (`768px`), and Mobile (`375px`).
- **Security Protections**: Prepared PDO SQL queries (SQL injection prevention), HTML entity escaping (XSS prevention), role-based session guards.
- **Localization Tested**: Verified language toggling between English (LTR) and Arabic (RTL).

---

*SkillSwap &bull; University Peer-to-Peer Skill Exchange Platform &bull; Built with PHP &amp; MySQL*
