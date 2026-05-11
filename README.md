# Employee Training Management System

PHP and MySQL DBMS mini project for demonstrating forms, CRUD operations,
foreign key relationships, role-based login, validation, and SQL reports.

## Stack

- HTML, CSS, Bootstrap, small JavaScript validation
- PHP with MySQLi prepared statements
- MySQL database with primary keys, foreign keys, joins, and grouped reports

## Setup

1. Start Apache and MySQL in XAMPP or WAMP.
2. Put this `dbms` folder inside your web server root, for example `htdocs/dbms`.
3. Open phpMyAdmin and import `database.sql`.
4. Check database settings in `db_connect.php`.
5. Open `http://localhost/dbms/index.php`.

## Demo Login

Password for all demo users is `password`.

| Username | Role |
| --- | --- |
| admin | Admin |
| employee | Employee |
| trainer | Trainer |

## Main Modules

- Employee Management: add, update, delete, search
- Trainer Management: add, edit, delete
- Training Program Module: add, edit, delete, view
- Schedule Module: assigns trainer, training, date, time, and venue
- Enrollment Module: employee enrollment and attendance status
- Feedback Module: rating and comments linked to enrollments
- Reports Module: grouped queries and joins for DBMS evaluation

## Important DBMS Features

- Normalized relational tables
- Primary keys and foreign keys
- Prepared statements for insert, update, delete, and login queries
- Email and required field validation
- Password masking and hashed passwords
- Role-based page access
- SQL reports using `JOIN`, `LEFT JOIN`, `GROUP BY`, `COUNT`, and `AVG`
