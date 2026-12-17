<?php
// Shared by every other PHP file: the database settings, the connection,
// and the helper functions that more than one file needs.

// On your own computer: XAMPP's default MySQL login, "root" with no password.
const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'student_management';
const DB_USER = 'root';
const DB_PASS = '';

// Online (Vercel): these come from environment variables, so no online password
// is ever written in this file. When DATABASE_URL exists, Neon is used instead of MySQL.
define('DATABASE_URL', getenv('DATABASE_URL') ?: '');

// The login. "admin123" only works on your own computer. Online, APP_PASSWORD must be set.
define('APP_USER', getenv('APP_USER') ?: 'admin');
define('APP_PASSWORD', getenv('APP_PASSWORD') ?: (DATABASE_URL === '' ? 'admin123' : ''));
const LOGIN_COOKIE = 'student_login';
const LOGIN_HOURS = 8;

// Allowed choices. The form and the validation both use these lists,
// so adding a department here is enough to make it work everywhere.
const GENDERS = ['Male', 'Female', 'Other'];
const DEPARTMENTS = [
    'Business Administration',
    'Computer Science',
    'Electrical Engineering',
    'English',
    'Information Technology',
    'Mathematics',
    'Physics',
    'Software Engineering',
];
const MAX_SEMESTER = 8;

// The columns sent to the browser. The photo itself is large, so only a short code (MD5)
// is sent. It is empty if there is no photo, and it changes when the photo changes.
const STUDENT_COLUMNS = 'student_id, full_name, father_name, email, phone, gender,
    date_of_birth, department, semester, address, MD5(photo) AS photo';

// Opens the connection: Neon when online, MySQL on your own computer.
function get_db()
{
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false, // values are always sent separately from the SQL
    ];

    try {
        if (DATABASE_URL !== '') {
            // DATABASE_URL looks like postgresql://user:password@host/database?...
            $url = parse_url(DATABASE_URL);
            // Neon shares connections between requests, so do not keep named statements open.
            $options[PDO::PGSQL_ATTR_DISABLE_PREPARES] = true;
            return new PDO(
                'pgsql:host=' . $url['host'] . ';port=' . ($url['port'] ?? 5432)
                    . ';dbname=' . rawurldecode(ltrim($url['path'], '/'))
                    // Encrypt the connection and check that the server really is Neon.
                    . ';sslmode=verify-full;sslrootcert=' . __DIR__ . '/isrg-root-x1.pem',
                rawurldecode($url['user']),
                rawurldecode($url['pass']),
                $options
            );
        }
        return new PDO(
            'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            $options
        );
    } catch (PDOException $e) {
        error_log($e->getMessage());
        send_json([
            'success' => false,
            'message' => 'Could not connect to the database. Check that it is running '
                       . 'and that the database settings are correct.',
        ], 500);
    }
}

// Sends a JSON answer to the browser and stops the script.
function send_json($data, $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

// Any unexpected error is written to the PHP error log.
// The browser only gets a general message, not database details.
set_exception_handler(function ($e) {
    error_log((string) $e);
    send_json(['success' => false, 'message' => 'Something went wrong on the server. Please try again.'], 500);
});

// Pages with student data must not be kept in the browser's cache after logout.
header('Cache-Control: no-store');

if (APP_PASSWORD === '') {
    send_json(['success' => false, 'message' => 'Set APP_PASSWORD before using this site online.'], 503);
}

// Creates the signature that proves a login cookie was made by this site.
// PHP's normal sessions are not used, because Vercel does not keep their files.
function login_signature($expires)
{
    return hash_hmac('sha256', APP_USER . '|' . $expires, APP_PASSWORD);
}

// Saves the login cookie. An empty value removes it.
function set_login_cookie($value)
{
    setcookie(LOGIN_COOKIE, $value, [
        'expires'  => $value === '' ? 1 : 0,   // 0 = until the browser is closed
        'path'     => '/',
        'secure'   => DATABASE_URL !== '',     // online: only send it over https
        'httponly' => true,                    // JavaScript cannot read it
        'samesite' => 'Strict',                // other websites cannot use it
    ]);
}

function is_logged_in()
{
    $cookie = $_COOKIE[LOGIN_COOKIE] ?? '';
    $parts = is_string($cookie) ? explode('.', $cookie) : [];
    return count($parts) === 2
        && ctype_digit($parts[0])
        && (int) $parts[0] > time()
        && hash_equals(login_signature($parts[0]), $parts[1]);
}

// Every PHP file loads db.php, so every file needs a login
// unless it says it is public. Only login.php does that.
if (!defined('PUBLIC_PAGE') && !is_logged_in()) {
    if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
        send_json(['success' => false, 'message' => 'Please log in.'], 401);
    }
    header('Location: login.php');
    exit;
}

// Add, update and delete change data, so they only accept POST requests.
// jQuery adds the X-Requested-With header. A form on another website cannot,
// so other sites cannot change records through a logged-in browser.
function require_post()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        send_json(['success' => false, 'message' => 'This page only accepts POST requests.'], 405);
    }
    if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'XMLHttpRequest') {
        send_json(['success' => false, 'message' => 'This request did not come from the dashboard.'], 403);
    }
}

// Returns the student ID as a whole number, or stops if it is not valid.
function require_id($value)
{
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        send_json(['success' => false, 'message' => 'Invalid student ID.'], 400);
    }
    return $id;
}

// Reads the nine editable fields and the optional photo from the submitted form and checks them.
// Returns the clean values, or stops and sends back one message per wrong field.
function get_valid_student()
{
    $fields = ['full_name', 'father_name', 'email', 'phone', 'gender',
               'date_of_birth', 'department', 'semester', 'address'];
    $student = [];
    $errors = [];

    foreach ($fields as $field) {
        $value = $_POST[$field] ?? '';
        $student[$field] = is_string($value) ? trim($value) : '';
        if ($student[$field] === '') {
            $errors[$field] = 'This field is required.';
        } elseif (!mb_check_encoding($student[$field], 'UTF-8')) {
            $errors[$field] = 'This field contains invalid characters.';
        }
    }

    // Adds an error only if the field does not already have one.
    $check = function ($field, $is_valid, $message) use (&$errors) {
        if (!isset($errors[$field]) && !$is_valid) {
            $errors[$field] = $message;
        }
    };

    // Letters of any language, plus spaces, dots, apostrophes and hyphens.
    $name_pattern = "/^[\p{L}\p{M} .'’-]{2,100}$/u";
    $name_message = 'Use 2 to 100 letters. Spaces, dots, apostrophes and hyphens are allowed.';
    $check('full_name', preg_match($name_pattern, $student['full_name']), $name_message);
    $check('father_name', preg_match($name_pattern, $student['father_name']), $name_message);

    $check(
        'email',
        filter_var($student['email'], FILTER_VALIDATE_EMAIL) && strlen($student['email']) <= 150,
        'Enter a valid email address.'
    );

    $digits = strlen(preg_replace('/\D/', '', $student['phone']));
    $check(
        'phone',
        preg_match('/^\+?[0-9 -]{7,19}$/', $student['phone']) && $digits >= 7 && $digits <= 15,
        'Enter 7 to 15 digits. Spaces, hyphens and a leading + are allowed.'
    );

    $check('gender', in_array($student['gender'], GENDERS, true), 'Choose a gender from the list.');
    $check('department', in_array($student['department'], DEPARTMENTS, true), 'Choose a department from the list.');

    // Comparing the formatted date rejects impossible dates such as 2004-02-31.
    $date = DateTime::createFromFormat('!Y-m-d', $student['date_of_birth']);
    $check(
        'date_of_birth',
        $date && $date->format('Y-m-d') === $student['date_of_birth']
            && $student['date_of_birth'] >= '1900-01-01'
            && $student['date_of_birth'] < date('Y-m-d'),
        'Enter a real date in the past.'
    );

    $semester = filter_var(
        $student['semester'],
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => MAX_SEMESTER]]
    );
    $check('semester', $semester !== false, 'Choose a semester from 1 to ' . MAX_SEMESTER . '.');

    $check('address', mb_strlen($student['address'], 'UTF-8') <= 255, 'Use 255 characters or fewer.');

    // The photo is optional. The browser sends it as a small JPEG written as base64 text.
    $photo = $_POST['photo'] ?? '';
    $student['photo'] = is_string($photo) && $photo !== '' ? $photo : null;
    if ($student['photo'] !== null) {
        $image = strlen($photo) <= 60000 ? base64_decode($photo, true) : false;
        $info = $image ? @getimagesizefromstring($image) : false;
        $check('photo', $info && $info[2] === IMAGETYPE_JPEG, 'This photo could not be used. Choose another one.');
    }

    if ($errors) {
        send_json(['success' => false, 'message' => 'Please correct the highlighted fields.', 'errors' => $errors], 422);
    }
    return $student;
}

// Runs an INSERT or UPDATE. An email that is already used gives
// error 1062 in MySQL and error 23505 in Neon (Postgres).
function save_student($statement, $values)
{
    try {
        $statement->execute($values);
    } catch (PDOException $e) {
        if (($e->errorInfo[1] ?? 0) === 1062 || ($e->errorInfo[0] ?? '') === '23505') {
            send_json([
                'success' => false,
                'message' => 'Please correct the highlighted fields.',
                'errors'  => ['email' => 'Another student already uses this email address.'],
            ], 422);
        }
        throw $e;
    }
}
