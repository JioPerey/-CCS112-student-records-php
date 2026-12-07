PROJECT TITLE
Student Record Management System (CCS112 Laboratory 1)

SELECTED DOMAIN
Student Record Management

SCOPE
This lab covers CREATE and READ only. You can add a new student and view all saved students. Update and delete are left for the next laboratory.

DATABASE NAME
student_records_db
Table name is students.
Columns are id, student_number, first_name, last_name, email, birth_date, gender, course, year_level, contact_number and created_at.

TECHNOLOGIES
PHP 8 with PDO, MySQL or MariaDB, HTML5, and Bootstrap 5.3 (already included in assets/vendor, so no internet is needed).

SETUP INSTRUCTIONS
1. Install XAMPP and open the XAMPP Control Panel. Start Apache and MySQL.
2. Copy the whole student-records folder into the htdocs folder. On Windows this is usually C:\xampp\htdocs\student-records.
3. Open http://localhost/phpmyadmin in your browser.
4. Click the Import tab, choose the file database/project.sql, and click Import. This creates the database, the table, and five sample students.
5. Open db.php and check the connection settings. XAMPP uses the username root and an empty password by default, which is already set. Change them only if your MySQL setup is different.
6. Open http://localhost/student-records/ in your browser.

HOW TO RUN AND USE THE APPLICATION
1. The home page (index.php) shows all saved students in a table.
2. Click Add Student to open the form (create.php).
3. Fill in every field and click Save Student.
4. If something is wrong, the form shows a message under the field and nothing is saved.
5. If everything is correct, the record is saved and you are sent back to the records page with a success message. The new student appears at the top of the list.

VALIDATION RULES
Student number must look like 2026-00001 and must be unique.
First name and last name can only have letters, spaces, periods, hyphens and apostrophes.
Email must be a valid address and must be unique.
Birth date must be a real date, not in the future, and the student must be at least 15 years old.
Gender, course and year level must be chosen from the lists.
Contact number must be a Philippine mobile number like 09123456789 or +639123456789.

NOTE ABOUT THE FORM
The form uses the novalidate attribute on purpose. This stops the browser from checking the fields first, so the server side validation can be shown and tested.

SECURITY
All INSERT and duplicate check queries use PDO prepared statements.
All values shown on a page are escaped with htmlspecialchars through the escapeOutput function.

FILE STRUCTURE
index.php                         READ page that lists saved students
create.php                        CREATE page with the form, validation and insert
db.php                            reusable PDO database connection
includes/header.php               shared page top and navigation
includes/footer.php               shared page bottom
includes/functions.php            helper functions, dropdown options, flash messages
includes/validation.php           server side validation functions
includes/student_repository.php   SELECT and INSERT database functions
assets/css/style.css              custom styles
assets/vendor/bootstrap/          local copy of Bootstrap CSS and JS
database/project.sql              database structure and sample records
screenshots/                      demo screenshots

TESTING DONE
The database and table are created without errors.
The application connects to the database.
A valid record is saved and shown on the records page.
Blank required fields are rejected.
Wrong formats are rejected with a clear message.
Duplicate student numbers and emails are rejected.
Script tags typed into a field are rejected, and any stored text is escaped on output.
The records page shows "No records found." when the table is empty.
The layout works on desktop and on a phone sized screen.

TROUBLESHOOTING
If you see a database connection message, make sure MySQL is running in XAMPP and that db.php has the right username and password.
If the records page says the students table is missing, import database/project.sql again.
Importing project.sql again resets the students table to the five sample records.
