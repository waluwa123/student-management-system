# Student Management System

## 📚 About the Project

The Student Management System is a web-based application developed using PHP, MySQL, HTML, and CSS.

This project includes a Course Management Module that allows users to manage course information easily.

## 🚀 Features

- Add new courses
- View all courses
- Edit existing course details
- Delete courses
- Store course information in a MySQL database

## 🛠️ Technologies Used

- HTML
- PHP
- MySQL
- XAMPP
- Git and GitHub

## 📂 Project Structure

```text
student-management/
│
├── course.html
├── course.php
├── course-view.php
├── course-edit.php
├── course-update.php
├── course-delete.php
├── db.php
├── .gitignore
└── README.md
```

## ⚙️ Installation and Setup

1. Install [XAMPP](https://www.apachefriends.org/).
2. Start Apache and MySQL.
3. Copy the project folder into the XAMPP `htdocs` directory.
4. Open phpMyAdmin.
5. Create a database named `student_management`.
6. Create the `courses` table using this SQL:

```sql
CREATE TABLE courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    Course_name VARCHAR(100) NOT NULL,
    Course_fee DECIMAL(10,2) NOT NULL,
    Course_duration VARCHAR(50) NOT NULL
);
```

7. Configure your database connection in `db.php`.
8. Open the project in your browser:

```text
http://localhost/student%20management/course.html
```

## 🗄️ Database Information

**Database name:** `student_management`

**Table name:** `courses`

| Column | Description |
|---|---|
| course_id | Unique course ID |
| Course_name | Name of the course |
| Course_fee | Course fee |
| Course_duration | Course duration |

## 👨‍💻 Developer

Developed as a Student Management System project using PHP and MySQL.

## 📄 License

This project is created for educational purposes.
