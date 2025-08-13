
# Document Tracking System (Mock)

A simple, **public-safe** mock of a government-style Document Tracking System built with **PHP + MySQL**.
It demonstrates clean CRUD, basic login, and Bootstrap UI — using **dummy data only**.

## ✨ Features
- Login page (demo account)
- List, add, edit, delete documents
- Section assignment and status tracking
- Search by reference no, title, or status

## 🔑 Demo Login
- **Username:** `admin`
- **Password:** `admin123`

## 🧱 Tech
- PHP (procedural), MySQL/MariaDB
- Bootstrap 5 (CDN), no external assets

## ⚙️ Setup
1. Copy the folder to your web root (e.g., `htdocs/document-tracking-system-mock`).
2. Create the database and tables: import `database.sql` into MySQL.
3. Update DB creds in `db.php` if needed (defaults: root / empty password).
4. Visit: `http://localhost/document-tracking-system-mock/login.php` and log in.

## 📂 Database
- Database name: `dts_mock`
- Tables: `users`, `sections`, `documents`

## ✅ Notes
- For demo simplicity, passwords are stored in plaintext. Do **not** use in production.
- All content is mock data — safe for public sharing.
