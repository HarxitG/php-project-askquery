# AskQuery – PHP Q&A Web Application

A full-stack **question-answer platform** built using PHP and MySQL, enabling users to post queries, answer questions, and explore categorized discussions.

---

## Features

-  User Authentication (Signup/Login/Logout)
-  Ask and manage questions
-  Answer questions
-  Category-based filtering
-  Search functionality
-  View question details with answers
-  Delete own questions
-  Latest and user-specific queries view

---

## Tech Stack

**Backend**
- PHP (Core PHP)
- MySQL

**Frontend**
- HTML
- CSS
- Bootstrap

**Tools**
- XAMPP / Apache
- Git & GitHub

---

---

## ⚙️ Setup Instructions

### 1. Clone the repository
```bash
git clone https://github.com/HarxitG/php-project-askquery.git
cd php-project-askquery
```
### 2. Move to XAMPP

C:\xampp\htdocs\AskQuery

### 3. Start Services
- Apache ✅
- MySQL ✅

### 4. Create Database

1. Create database:
```bash
CREATE DATABASE discuss;
```

2. Import the SQL file:
```bash
- Open phpMyAdmin
- Select database `discuss`
- Click Import
- Upload `database/discuss.sql`
```
### 5. Configure Database

Edit common/db.php:
```bash
$host = "localhost";
$username = "root";
$password = "";
$database = "discuss";
```
Open phpMyAdmin and run:

6. Run Project

Open in browser:
```bash
http://localhost/AskQuery
```
