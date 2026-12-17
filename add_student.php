<?php
// CREATE: validates the submitted form and inserts a new student.
require 'db.php';

require_post();
$student = get_valid_student();

// student_id is left out because the database creates it.
$statement = get_db()->prepare(
    'INSERT INTO students
        (full_name, father_name, email, phone, gender, date_of_birth, department, semester, address, photo)
     VALUES
        (:full_name, :father_name, :email, :phone, :gender, :date_of_birth, :department, :semester, :address, :photo)'
);
save_student($statement, $student);

send_json(['success' => true, 'message' => $student['full_name'] . ' was added.']);
