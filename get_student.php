<?php
// READ (one): returns a single student for the View and Edit modals.
require 'db.php';

$id = require_id($_GET['student_id'] ?? '');

$statement = get_db()->prepare('SELECT ' . STUDENT_COLUMNS . ' FROM students WHERE student_id = ?');
$statement->execute([$id]);
$student = $statement->fetch();

if (!$student) {
    send_json(['success' => false, 'message' => 'This student no longer exists.'], 404);
}
send_json(['success' => true, 'student' => $student]);
