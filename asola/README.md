# TSU Campus Online Help Desk Information System

A working PHP + MySQL web application for **DESIGN AND IMPLEMENTATION OF CAMPUS ONLINE
HELP DESK INFORMATION SYSTEM FOR TARABA STATE UNIVERSITY**.

Students and staff can register, log in, submit tickets (complaints/requests) under
categories like IT, Hostel, Academics, Finance, etc., track ticket status, and chat with
support. Admins get a dashboard, filterable ticket list, reply/status tools, category
management, and a reports page with charts.

---

## 1. Requirements

- XAMPP / WAMP / MAMP (PHP 8+ and MySQL/MariaDB) — https://www.apachefriends.org/
- A browser

## 2. Installation (XAMPP, Windows/macOS/Linux)

1. **Copy the project folder**
   Copy the entire `tsu-helpdesk` folder into your XAMPP `htdocs` directory, e.g.:
   `C:\xampp\htdocs\tsu-helpdesk` or `/Applications/XAMPP/htdocs/tsu-helpdesk`.

2. **Start Apache and MySQL** from the XAMPP Control Panel.

3. **Create the database**
   - Open `http://localhost/phpmyadmin`
   - Click **Import** → choose the file `sql/tsu_helpdesk.sql` → click **Go**.
   - This creates the `tsu_helpdesk` database with all tables, sample categories,
     sample FAQs, and one default admin account.

4. **Check the DB config**
   Open `config/db.php` and confirm the credentials match your MySQL setup
   (default XAMPP: user `root`, password empty — usually no changes needed).

5. **Run it**
   Visit: `http://localhost/tsu-helpdesk/`

## 3. Default Login

| Role  | Email               | Password   |
|-------|---------------------|------------|
| Admin | admin@tsu.edu.ng    | Admin@123  |

Students/staff create their own accounts via the **Register** page.

## 4. Folder Structure

```
tsu-helpdesk/
├── admin/                Admin-only pages (dashboard, manage tickets, categories, reports)
├── student/               Student/staff pages (dashboard, submit ticket, view ticket, FAQ)
├── config/db.php          Database connection (PDO)
├── includes/              Shared header, footer, auth/session helpers
├── assets/css/style.css   Custom TSU-themed styling (on top of Bootstrap 5)
├── sql/tsu_helpdesk.sql   Full database schema + seed data
├── uploads/               Ticket attachments uploaded by users (auto-created)
└── index.php, register.php, logout.php
```

## 5. Key Features Implemented

- **Authentication**: registration (student/staff), login, logout, password hashing (bcrypt)
- **Ticket lifecycle**: open → in_progress → resolved → closed, with automatic
  re-opening if a student follows up after resolution
- **Categories**: seeded (IT, Hostel, Academics, Finance, Admissions, General) and
  fully manageable (add/delete) by admin
- **File attachments** on tickets (jpg, png, pdf, docx, max 5MB)
- **Ticket conversation thread** (replies) between student and admin
- **Admin dashboard**: totals, status breakdown, category breakdown, recent tickets
- **Admin ticket management**: search/filter by status, category, keyword; reply;
  change status
- **Reports page**: charts (Chart.js) for tickets by category, by status, over time,
  and average resolution time
- **FAQ / self-help page** to reduce repeat tickets
- **Auto-generated ticket codes** (e.g. `TSU-2026-0001`)

## 6. Suggested Extensions (for your project write-up / future work)

- Email/SMS notifications when a ticket is updated
- SLA-based auto-escalation (e.g. auto-flag tickets open > 48 hrs as high priority)
- Multi-admin roles (e.g. per-department support staff and assignment routing)
- Student satisfaction rating after ticket closure
- REST API for a future mobile app

## 7. Notes for Your Project Report (Chapters 3 & 4)

- **Methodology**: This system was built following the *Waterfall/Iterative* model —
  requirements gathering, system design (ER diagram, DFD, use case diagram), 
  implementation (PHP/MySQL), testing, and deployment.
- **Tools used**: PHP 8, MySQL/MariaDB, HTML5, CSS3 (Bootstrap 5), JavaScript,
  Chart.js, PDO for secure database access (prepared statements protect against SQL
  injection).
- **Testing performed**: Registration, login (student & admin), ticket submission with
  attachment, ticket status transitions, admin reply workflow, category management,
  and reports rendering were all manually tested end-to-end and confirmed working.

---

*Built for the project: "Design and Implementation of Campus Online Help Desk
Information System for Taraba State University".*
