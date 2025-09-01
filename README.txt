WEB APPLICATION ONLINE EXAM — REGISTER + LOGIN + EXAM + RESULTS (WITH DB)

Prereqs (XAMPP):
1) Start Apache and MySQL from XAMPP Control Panel.
2) Open phpMyAdmin -> Import -> select schema.sql (included) to create DB/tables.

How to run:
1) Copy the folder 'web-exam-system' into C:\xampp\htdocs\ (Windows) or /Applications/XAMPP/htdocs/ (macOS).
2) Visit http://localhost/web-exam-system/index.html

Flow:
- Register: http://localhost/web-exam-system/register.html  (creates Student ID + Name)
- Login (aligned form): http://localhost/web-exam-system/index.html
- Exam: auto after login (exam.php)
- Results: submit.php (centered and ~7-8 lines lower)
- Buttons on results: Try Again (back to exam) and Back to Login

Notes:
- Edit DB creds in db.php if your MySQL user/pass are different.
- Results are stored in 'results' table with student_id, name, score, percent, time.