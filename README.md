# Student Hub Backend (PHP + MySQL, XAMPP)

## Setup
1. XAMPP Control Panel ma **Apache** ra **MySQL** Start gara.
2. This `student_hub` folder lai `C:\xampp\htdocs\` ma rakha.
3. Browser ma http://localhost/phpmyadmin -> Import -> `database.sql` select gara -> Go.
4. http://localhost/student_hub/setup_admin.php kholera first admin banau
   (admin@studenthub.com / admin123). Tespachi `setup_admin.php` delete gara.
5. VS Code ma folder open gara; Postman/Thunder Client bata test gara.

Base URL: `http://localhost/student_hub/`
(DB password chha bhane `config.php` ma 'root', '' change gara.)

## Endpoints  (login pachhi matra; admin = write access)
| Endpoint | Method | Who |
|---|---|---|
| auth.php?action=register | POST {name,email,password,course_id,semester,phone} | public |
| auth.php?action=login | POST {email,password,role:"student"/"admin"} | public |
| auth.php?action=logout / me | POST / GET | logged in |
| dashboard.php | GET | logged in |
| profile.php | GET, PUT | student |
| notes.php  (?subject_id=) | GET / POST,PUT,DELETE (?id=) | read: all, write: admin |
| assignments.php (?subject_id=) | same | same |
| notices.php | same | same |
| events.php | same | same |
| courses.php, subjects.php | same | same |
| search.php?q=word | GET | logged in |
| feedback.php | POST {message} student / GET,DELETE admin | |
| students.php | GET, PUT, DELETE admin | admin |

Notes: POST body JSON {"subject_id":1,"title":"DBMS Unit 1","file_url":"https://..."}
Postman ma login garepachhi cookie (session) automatically save huncha.
