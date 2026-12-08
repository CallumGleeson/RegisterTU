# RegisterTU

**RegisterTU** is a student registration system for TU Dublin Blanchardstown. Students fill in a registration form and their details are saved to a MySQL database. Later versions let staff log in to see registered students and how long until term starts.

Team: Callum, Simon, Luke

## How to run it

1. Open **HeidiSQL**, connect to your local MySQL server and run the newest script in the `sql` folder (currently `createDBV5.sql`).
2. Check the credentials in `dbcon.php` match your own MySQL (password and port).
3. In the command prompt, `cd` into this folder and start PHP's web server:
   ``` php -S localhost:8000 ```
4. Visit **http://localhost:8000** in your browser.

After you modify the files, use the following commands to push your changes.

``` git add . ```
``` git commit -m "V1: registration form inserts students into DB" ```
``` git push ```

## Versions

| Version | What it does | SQL script |
| --- | --- | --- |
| **V1** | Registration form saves a student's name, email and student number into the `students` table using `insert into` | createDBV1.sql |
| **V2** | Students page lists everyone who has registered using `select` | createDBV1.sql |
| **V3** | New `courses` table; course dropdown on the form filled from the database; each student is linked to a course with a foreign key | createDBV2.sql |
| **V4** | Rich registration form: year of study (radio buttons), full-time/part-time (radio buttons), optional modules (checkboxes, saved as a comma-separated list), study hours slider and a required "I agree to the college rules" checkbox; all saved with `insert into` | createDBV3.sql |
| **V5** | Date of birth on the form; each student's age shown on the students page (PHP `DateTime` `diff`); `start_date` added to courses; `courses.php` shows "X days until term starts" | createDBV4.sql |
| **V6** | Staff login: a `users` table (passwords stored with `password_hash()`, checked with `password_verify()`), a login page and sessions. The students and courses pages can only be seen after logging in, and both have a log out button | createDBV5.sql |
| **V7** | Staff are logged out automatically after 10 minutes with no activity (the time of each page visit is saved in the session) | createDBV5.sql |
| **CSS** | `css/style.css`: a blue header bar with links to every page, white content boxes, and matching colours for headings, buttons and tables | – |

## Files

- `registerStudent.php` – the registration form
- `courseOptions.php` – fills the course dropdown from the `courses` table
- `processRegistration.php` – gets the form values and inserts them into the database
- `viewStudents.php` / `studentList.php` – page listing all registered students and their ages (staff only)
- `courses.php` – lists courses with days until term starts (staff only)
- `login.html` / `processLogin.php` – staff login form and the code that checks the username and password
- `checkLogin.php` – sends you to the login page if you are not logged in, or if you have been inactive for 10 minutes
- `logout.php` – ends the session
- `dbcon.php` – database connection details
- `index.php` – sends you to the registration form
- `css/style.css` – the stylesheet (colours, header bar, layout)
- `sql/` – database scripts, one per version
