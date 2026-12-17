<?php
// Sends one student's photo as a picture. Used by the <img> tags on the dashboard.
require 'db.php';

$id = require_id($_GET['student_id'] ?? '');

$statement = get_db()->prepare('SELECT photo FROM students WHERE student_id = ?');
$statement->execute([$id]);
$photo = $statement->fetchColumn();

if (!$photo) {
    send_json(['success' => false, 'message' => 'This student has no photo.'], 404);
}

header('Content-Type: image/jpeg');
header('X-Content-Type-Options: nosniff');
// The browser may keep the photo for an hour. A changed photo has a new address, so it shows at once.
header('Cache-Control: private, max-age=3600');
echo base64_decode($photo);
