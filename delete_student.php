<?php
// DELETE: removes one student.
require 'db.php';

require_post();
$id = require_id($_POST['student_id'] ?? '');

$statement = get_db()->prepare('DELETE FROM students WHERE student_id = ?');
$statement->execute([$id]);

if ($statement->rowCount() === 0) {
    send_json(['success' => false, 'message' => 'This student no longer exists.'], 404);
}
send_json(['success' => true, 'message' => 'The student was deleted.']);
