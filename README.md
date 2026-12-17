# Student Management System

A web application for adding, viewing, editing and deleting student records. All work is done from one dashboard with a searchable table.

**Submitted by:** Syed Ukasha

| | |
|---|---|
| **Live site** | <https://student-management-bay-eight.vercel.app> |
| **Source code** | <https://github.com/syedukashashahid/student-management> |
| **Username** | `admin` |
| **Password** | `syed1234` |

The sample students are invented. Please do not enter real personal information or photos of real people.

## Features

- **Add students directly in the table:** a new row opens at the top with one box under each heading
- **Student photos:** upload one when adding or editing. A student without a photo gets a drawn dummy picture
- **View, edit and delete** students through Bootstrap modals
- **No page reloads:** every change is saved with AJAX
- **Data table** with search, sorting, pagination and a "show entries" dropdown
- **Total Students counter** that updates after every change
- **Validation** in the browser and again on the server, with a clear message for each field
- **Login page**, so only a logged-in user can see or change records
- **Prepared SQL statements**, which prevent SQL injection
- **Responsive layout** for desktop, tablet and mobile

## Technology

HTML5, CSS3, Bootstrap 5, JavaScript, jQuery (AJAX), DataTables, PHP (PDO) and MySQL.

**About the database:** the project runs on MySQL in XAMPP, using `database.sql`. The live site uses Neon, a Postgres database, because Vercel does not offer MySQL. The PHP pages are the same; `db.php` chooses the right connection.

## Student fields

Student ID (created automatically), Full Name, Father Name, Email Address, Phone Number, Gender, Date of Birth, Department, Semester and Address, plus an optional photo.

## 1. Install and run with XAMPP

1. Install XAMPP from <https://www.apachefriends.org>. Choose a version with PHP 7.4 or newer.
2. Unzip the project and copy the whole `student-management` folder into XAMPP's `htdocs` folder:
   - Windows: `C:\xampp\htdocs\student-management`
   - macOS: `/Applications/XAMPP/htdocs/student-management`
   - Linux: `/opt/lampp/htdocs/student-management`
3. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
4. Import the database (section 2).
5. Open <http://localhost/student-management/> in your browser and log in with username `admin` and password `admin123`. This password is for XAMPP only. The live site uses the one at the top of this page.

You need an internet connection, because Bootstrap, jQuery and DataTables load from a CDN.

Do not open `index.php` by double-clicking it. PHP only runs through the `http://localhost/...` address.

## 2. Import the database with phpMyAdmin

1. Open <http://localhost/phpmyadmin>.
2. Click the **Import** tab at the top. You do not need to create or select a database first.
3. Click **Choose File** and select `database.sql` from the project folder.
4. Click **Import** (called **Go** in older versions) at the bottom of the page.
5. `student_management` appears on the left. Open it, then open `students`. You should see 12 sample records.

XAMPP's default MySQL login is `root` with an empty password. If yours is different, change `DB_USER` and `DB_PASS` at the top of `db.php`, but do not push a real password to GitHub. If MySQL uses another port, change `DB_PORT`.

## 3. The files

All files belong in the same `student-management` folder.

| File | Purpose |
|---|---|
| `database.sql` | Creates the MySQL database, the `students` table and the sample records. Used once, during setup. |
| `database_neon.sql` | The same table and sample records for Neon. Only needed for the online version. |
| `db.php` | Holds the database login, the connection, the validation rules and other shared functions. |
| `login.php`, `logout.php` | The login page, and the page that logs you out. |
| `index.php` | The dashboard you see: the table, the modals and the JavaScript. |
| `fetch_students.php` | Sends all students to the table. |
| `get_student.php` | Sends one student to the View, Edit and Delete modals. |
| `photo.php` | Sends one student's photo as a picture. |
| `add_student.php` | Checks the form and inserts a new student. |
| `update_student.php` | Checks the form and changes an existing student. |
| `delete_student.php` | Deletes one student. |
| `vercel.json`, `package.json` | Tell Vercel to run the PHP files. XAMPP ignores them. |
| `isrg-root-x1.pem` | Public certificate used to check the online database's identity. Not a secret. |

### How they connect

```
Browser (index.php)  --AJAX-->  fetch / get / add / update / delete .php  -->  db.php  -->  MySQL
                     <--JSON--
```

Example, adding a student:

1. You click **Add Student**. `index.php` shows an empty row at the top of the table.
2. You click **Save**. jQuery sends the row to `add_student.php` without reloading the page.
3. `add_student.php` uses `db.php` to check every field and to connect to MySQL.
4. It inserts the record with a prepared statement and answers with JSON.
5. `index.php` closes the row, shows the message and asks `fetch_students.php` for the new list.

Adding happens in a table row, and editing happens in a modal. Both use the same JavaScript function, `saveForm`, to check and send the data.

### How photos work

The browser cuts the chosen picture to a 200 x 200 square and sends it with the form. The server checks that it is a real JPEG and saves it in the `photo` column. Photos are kept in the database because Vercel does not keep uploaded files.

**If your table was created before photos were added,** run this once in phpMyAdmin (SQL tab, inside `student_management`) and in Neon's SQL Editor. It keeps all existing students:

```sql
ALTER TABLE students ADD COLUMN IF NOT EXISTS photo TEXT;
```

## 4. CDN links

These are already in `index.php`.

```
https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css
https://cdn.jsdelivr.net/npm/datatables.net-bs5@2.1.8/css/dataTables.bootstrap5.min.css
https://cdn.jsdelivr.net/npm/datatables.net-responsive-bs5@3.0.3/css/responsive.bootstrap5.min.css

https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js
https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js
https://cdn.jsdelivr.net/npm/datatables.net@2.1.8/js/dataTables.min.js
https://cdn.jsdelivr.net/npm/datatables.net-bs5@2.1.8/js/dataTables.bootstrap5.min.js
https://cdn.jsdelivr.net/npm/datatables.net-responsive@3.0.3/js/dataTables.responsive.min.js
https://cdn.jsdelivr.net/npm/datatables.net-responsive-bs5@3.0.3/js/responsive.bootstrap5.min.js
```

## 5. Test it

| Test | What to do | What should happen |
|---|---|---|
| Login | Enter a wrong password, then the right one. | The wrong one shows an error. The right one opens the dashboard. |
| Create | Click **Add Student**, fill in the new table row, click **Save**. | A green message appears, the student is at the top, and the total goes up by 1. |
| Validation | Click **Add Student** and save the empty row. | Every required field turns red. Nothing is saved. |
| Duplicate email | Add a student with `bilal.ahmed@example.com`. | The email field says another student already uses it. |
| Photo | Click **+ Photo** in the new row and choose a JPG or PNG. | A small preview appears, and the photo shows in the table after saving. |
| Read | Click **View** on any student. | A modal shows the photo and all 10 fields. |
| Update | Click **Edit**, change the semester, save. | The row shows the new value. |
| Delete | Click **Delete**, then **Cancel**. Repeat and confirm. | Cancel keeps the student. Confirming removes the row and lowers the total. |
| Search | Type `Karachi` in the search box. | Only students with a matching field remain. |
| Sorting | Click the **Full Name** heading twice. | The order changes to A-Z, then Z-A. |
| Pagination | Change the entries dropdown to 5. | The table splits into more pages. |
| Responsive | Make the browser window narrow. | Some columns move under the arrow beside the ID. |
| Permanent storage | Reload the page. In XAMPP, also look at `students` in phpMyAdmin. | Your changes are still there. |

## 6. If something goes wrong

| Problem | Fix |
|---|---|
| "Could not connect to the database" | Start MySQL in XAMPP, import `database.sql`, and check the settings at the top of `db.php`. |
| "Something went wrong on the server" | Check that the `students` table exists and has the `photo` column (see "How photos work"). Details are in XAMPP's `apache/logs/error.log` or `php/logs/php_error_log`. |
| You see PHP code instead of the page | Open it through `http://localhost/student-management/`, not as a file. |
| The page has no styling | Check your internet connection. |
| Apache or MySQL does not start | Another program is probably using port 80 or 3306. Close it, or change the port in XAMPP. |

## 7. Limits

- **The login is basic.** Everyone shares one user name and password, and there is no limit on wrong guesses. The demo password is also published here, so the live site is only for sample data.
- **The table loads every student at once.** This is simple and fine for a few thousand records. For many more, switch DataTables to server-side processing.

## 8. Put it online with Vercel and Neon

Vercel runs the PHP files through a community runtime, `vercel-php`. Vercel has no MySQL, so the online version stores its data in Neon, which is a Postgres database. Your XAMPP version keeps using MySQL. The two databases are separate: a student added in one does not appear in the other.

1. Push this project to GitHub.
2. On Vercel, choose **Add New > Project**, import the repository and deploy it.
3. In the Vercel project, open **Storage**, create a **Neon** database on the free plan and connect it to this project. Leave the variable prefix empty.
4. Open the database in Neon, go to **SQL Editor**, paste all of `database_neon.sql` and run it.
5. In the Vercel project, open **Settings > Environment Variables**. Check that `DATABASE_URL` is there, then add `APP_PASSWORD` with the password you want for the site.
6. Open **Deployments** and redeploy the newest one. Variables only take effect in a new deployment.
7. Open the site and log in as `admin` with your `APP_PASSWORD`.
