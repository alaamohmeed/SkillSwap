# SkillSwap — University Peer-to-Peer Skill Exchange Platform

SkillSwap is a full-stack, barter-based university peer-learning platform. It allows students to exchange skills on a mutual basis: **"Teach what you know, learn what you need."**

---

## 🌟 Key Features
- **Algorithmic Student Matching**: Dynamic compatibility % scoring based on bidirectional skills wishlist matching.
- **The Signature Swap Meter**: Real-time ratio bar visualizing what you give (teaching) vs. what you get (learning).
- **Full Bilingual (Arabic & English) Support**: 1-click language switcher (`🌐 العربية 🇸🇦` / `🌐 English 🇬🇧`) with complete RTL layout mirroring and Cairo typography.
- **Student Reputation & Review Hub**: Verified 1-5 star ratings, feedback, and campus credibility badges.
- **Learning Session Scheduler**: Schedule physical or virtual meetings (Google Meet / Zoom) for accepted swaps.
- **Profile Photo Upload**: Custom avatar upload with client-side preview and server-side validation.
- **Comprehensive Admin Panel**: Platform KPIs, user moderation, skills catalog editor, swap audit trail, and review moderation.

---

## 🛠️ Tech Stack
- **Backend**: PHP 8.2+ (PDO Prepared Statements, Session Auth, i18n Dictionary)
- **Database**: MySQL 8.0+ / MariaDB (`skillswap` database with 8 relational tables)
- **Frontend**: Pure CSS3 (Bento Grid, Glassmorphism, CSS Variables, Responsive)
- **Typography**: Sora, Plus Jakarta Sans, Cairo (Arabic RTL), JetBrains Mono
- **Web Server**: Apache (XAMPP compatible)

---

## 🚀 Quick Setup & Installation

1. **Clone the repository**:
   ```bash
   git clone https://github.com/alaamohmeed/SkilllSwap.git
   ```
2. **Move into your web root** (e.g. `C:/xampp/htdocs/SkilllSwap`).
3. **Start Apache and MySQL** via the XAMPP Control Panel.
4. **Database Import**:
   - The database will auto-initialize on first visit, or you can import `database/skillswap.sql` directly into phpMyAdmin.
5. **Open in browser**:
   ```
   http://localhost/SkilllSwap/
   ```

---

## 🔑 Demo Credentials for Presentation

| Role | Email | Password | Details |
|---|---|---|---|
| **Student** | `alex.rivera@campus.edu` | `password123` | Computer Science (React, Python, Node.js) |
| **Student** | `elena.r@tech.edu` | `password123` | Digital Arts & UI/UX (Figma, Design) |
| **Admin** | `admin@skillswap.edu` | `password123` | Full Administrative & Audit Access |

---

## 📄 Documentation
For detailed architecture, mathematical matching formula, sequence flows, and database data dictionary, see [`PROJECT_DOCUMENTATION.md`](PROJECT_DOCUMENTATION.md).
