# Student Record Management System

CCS112 Laboratory 1 for Group 13. Developed by Jio Perey and the team.

A small database driven web app built with PHP, MySQL and Bootstrap. It lets a user add a new student record and view all saved students.

## Screenshots

### Records list (READ)

![Records list showing all saved students in a table](screenshots/01_records_list.png)

### Add student form (CREATE)

![Add student form with all required fields](screenshots/02_create_form.png)

### Validation feedback

![Form showing error messages under invalid fields](screenshots/03_validation_errors.png)

### Successful save and updated list

![Records list with a success message after saving a student](screenshots/04_success_and_updated_list.png)

### Mobile view

![Records page on a phone sized screen](screenshots/05_mobile_records.png)

## Selected Domain

Student Record Management

## Scope

This lab covers CREATE and READ only. You can add a new student and view all saved students. Update and delete are left for the next laboratory.

## Database

The database name is `student_records_db` and the table name is `students`.

| Column | Type | Notes |
| --- | --- | --- |
| id | INT UNSIGNED | Auto increment primary key |
| student_number | VARCHAR(10) | Required and unique |
| first_name | VARCHAR(50) | Required |
| last_name | VARCHAR(50) | Required |
| email | VARCHAR(100) | Required and unique |
| birth_date | DATE | Required |
| gender | VARCHAR(20) | Required |
| course | VARCHAR(100) | Required |
| year_level | TINYINT UNSIGNED | Required |
| contact_number | VARCHAR(13) | Required |
| created_at | TIMESTAMP | Set automatically when the record is saved |

## Technologies

PHP 8 with PDO, MySQL or MariaDB, HTML5, and Bootstrap 5.3. Bootstrap is already included in `assets/vendor`, so no internet connection is needed.

## Setup Instructions

1. Install XAMPP and open the XAMPP Control Panel. Start Apache and MySQL.
2. Copy the whole `student-records` folder into the `htdocs` folder. On Windows this is usually `C:\xampp\htdocs\student-records`.
3. Open `http://localhost/phpmyadmin` in your browser.
4. Click the Import tab, choose the file `database/project.sql`, and click Import. This creates the database, the table, and the sample students.
5. Open `db.php` and check the connection settings. The file is set to host `127.0.0.1`, port `3307`, username `root` and an empty password. If your MySQL runs on the usual port 3306, change `DATABASE_PORT` to `'3306'`.
6. Open `http://localhost/student-records/` in your browser.

## How to Use the Application

1. The home page (`index.php`) shows all saved students in a table.
2. Click Add Student to open the form (`create.php`).
3. Fill in every field and click Save Student.
4. If something is wrong, the form shows a message under the field and nothing is saved.
5. If everything is correct, the record is saved and you are sent back to the records page with a success message. The new student appears at the top of the list.

## Validation Rules

- Student number must look like 2026-00001 and must be unique.
- First name and last name can only have letters, spaces, periods, hyphens and apostrophes.
- Email must be a valid address and must be unique.
- Birth date must be a real date, not in the future, and the student must be at least 15 years old.
- Gender, course and year level must be chosen from the lists.
- Contact number must be a Philippine mobile number like 09123456789 or +639123456789.

The form uses the `novalidate` attribute on purpose. This stops the browser from checking the fields first, so the server side validation can be shown and tested.

## Security

- All INSERT and duplicate check queries use PDO prepared statements.
- All values shown on a page are escaped with `htmlspecialchars` through the `escapeOutput` function.

## File Structure

```
student-records/
├── index.php                         READ page that lists saved students
├── create.php                        CREATE page with the form, validation and insert
├── db.php                            reusable PDO database connection
├── includes/
│   ├── header.php                    shared page top and navigation
│   ├── footer.php                    shared page bottom
│   ├── functions.php                 helper functions, dropdown options, flash messages
│   ├── validation.php                server side validation functions
│   └── student_repository.php        SELECT and INSERT database functions
├── assets/
│   ├── css/style.css                 custom styles
│   └── vendor/bootstrap/             local copy of Bootstrap CSS and JS
├── database/
│   └── project.sql                   database structure and sample records
├── screenshots/                      demo screenshots used in this README
└── README.md
```

## Testing Done

- [x] The database and table are created without errors.
- [x] The application connects to the database.
- [x] A valid record is saved and shown on the records page.
- [x] Blank required fields are rejected.
- [x] Wrong formats are rejected with a clear message.
- [x] Duplicate student numbers and emails are rejected.
- [x] Script tags typed into a field are rejected, and any stored text is escaped on output.
- [x] The records page shows "No records found." when the table is empty.
- [x] The layout works on desktop and on a phone sized screen.

## Troubleshooting

- If you see a database connection message, make sure MySQL is running in XAMPP and that `db.php` has the right port, username and password.
- If the records page says the students table is missing, import `database/project.sql` again.
- Importing `project.sql` again resets the students table to the sample records.
