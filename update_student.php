<?php
// UPDATE: validates the submitted form and changes an existing student.
require 'db.php';

require_post();
$id = require_id($_POST['student_id'] ?? '');
$student = get_valid_student();
$db = get_db();

// Check first that the student exists. The number of changed rows cannot
// tell us, because it is also 0 when the form is saved without any change.
$exists = $db->prepare('SELECT 1 FROM students WHERE student_id = ?');
$exists->execute([$id]);
if (!$exists->fetch()) {
    send_json(['success' => false, 'message' => 'This student no longer exists.'], 404);
}

// COALESCE keeps the old photo when no new one was chosen.
$statement = $db->prepare(
    'UPDATE students SET
        full_name = :full_name,
        father_name = :father_name,
        email = :email,
        phone = :phone,
        gender = :gender,
        date_of_birth = :date_of_birth,
        department = :department,
        semester = :semester,
        address = :address,
        photo = COALESCE(:photo, photo)
     WHERE student_id = :student_id'
);
save_student($statement, $student + ['student_id' => $id]);

send_json(['success' => true, 'message' => $student['full_name'] . ' was updated.']);
