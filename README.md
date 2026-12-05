# RegisterTU

**RegisterTU** is a student registration system for TU Dublin Blanchardstown. Students fill in a registration form and their details are saved to a MySQL database. Later versions let staff log in to see registered students and how long until term starts.

Team: Callum, Simon, Luke

## How to run it

1. Open **HeidiSQL**, connect to your local MySQL server and run the newest script in the `sql` folder (currently `createDBV1.sql`).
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

## Files

- `registerStudent.html` – the registration form
- `processRegistration.php` – gets the form values and inserts them into the database
- `dbcon.php` – database connection details
- `index.php` – sends you to the registration form
- `sql/` – database scripts, one per version
