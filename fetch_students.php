<?php
// READ (all): returns every student for the DataTable.
require 'db.php';

$students = get_db()->query('SELECT ' . STUDENT_COLUMNS . ' FROM students ORDER BY student_id DESC')->fetchAll();

// DataTables looks for the rows under the name "data".
send_json(['data' => $students]);
