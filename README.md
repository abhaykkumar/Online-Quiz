# Online Quiz

A web-based **Online Examination System** built using **PHP, MySQL, HTML, CSS, and JavaScript**. The project provides an online platform for student registration, login, examinations, result handling, and administrative management.

## 📌 Project Overview

The Online Quiz system is designed to conduct examinations through a web-based platform. Students can register, log in, take online examinations, and view examination-related information.

The system also includes administrative functionality for managing users, subjects, examinations, and results.

## ✨ Features

* Student registration
* Student login and logout
* Administrator login
* Online examination system
* Examination timer
* Subject management
* User activation and deactivation
* Question/examination management
* Result management
* Contact section
* MySQL database integration
* HTML/CSS based user interface

## 🛠️ Technologies Used

| Technology | Purpose                                        |
| ---------- | ---------------------------------------------- |
| PHP        | Backend development                            |
| MySQL      | Database management                            |
| HTML       | Web page structure                             |
| CSS        | User interface styling                         |
| JavaScript | Client-side validation and timer functionality |

## 📂 Project Structure

```text
Online Quiz/
│
├── css/
├── faculty/
├── image/
├── images/
│
├── about.php
├── about1.php
├── accept1.php
├── adm.php
├── admin.php
├── cdate.php
├── cont.php
├── contact.php
├── database.php
├── date.php
├── del.php
├── delete1.php
├── foo.php
├── header.php
├── index.php
├── index1.php
├── logi.php
├── menu.php
├── menu1.php
├── quiz.css
├── quiz.php
├── quiz.sql
├── quiz2.php
├── r.php
├── reject.php
├── result.php
├── review.php
├── showtest.php
├── signout.php
├── signout1.php
├── signup.php
├── signupuser.php
├── su.php
├── sublist.php
├── test.html
├── topright.jpg
├── ulog.php
├── view.jpg
│
├── exam.sql
└── README.md
```

## 🗄️ Database

The project uses **MySQL** as its database.

The project contains SQL files:

* `exam.sql`
* `quiz.sql`

The PHP database configuration is handled through:

```text
database.php
```

The current project configuration uses a MySQL database named:

```text
quiz
```

## ⚙️ Requirements

Before running the project, install:

* XAMPP
* Apache
* MySQL
* PHP
* Web browser

## 🚀 Installation

### 1. Install XAMPP

Install XAMPP and start:

```text
Apache
MySQL
```

### 2. Copy the project

Copy the complete **Online Quiz** project folder into:

```text
C:\xampp\htdocs\
```

### 3. Create the database

Open:

```text
http://localhost/phpmyadmin
```

Create a database named:

```text
quiz
```

### 4. Import the SQL file

Open the `quiz` database and import the required SQL file:

```text
exam.sql
```

If the project requires additional database tables, also check:

```text
quiz.sql
```

### 5. Check database configuration

Open:

```text
database.php
```

Make sure the MySQL connection details match your local XAMPP configuration.

### 6. Run the project

Open your browser and visit:

```text
http://localhost/Online%20Quiz/
```

## 🔐 Login System

The project contains separate functionality for:

* Student login
* Student registration
* Administrative login

Students can register through the signup functionality and then use the login system to access the examination features.

## ⏱️ Examination Timer

The project includes JavaScript-based examination timing functionality. When the examination timer reaches zero, the system handles the time-up event and redirects the user to the appropriate examination page.

## 📸 Screenshots

Screenshots can be added here to demonstrate:

* Home page
* Student login
* Registration page
* Online examination
* Admin panel
* Result page

Example:

```text
screenshots/
├── home.png
├── login.png
├── exam.png
├── admin.png
└── result.png
```

## 📚 Project Purpose

This project can be used as an academic/project demonstration for understanding:

* PHP web development
* MySQL database integration
* Authentication systems
* CRUD operations
* Online examination workflows
* JavaScript validation
* Examination timer functionality

## 👨‍💻 Author

**Abhay Kumar**

## 📄 License

This project is currently provided for educational and project demonstration purposes.
