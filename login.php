<?php
// The login page. It is the only page that opens without a login.
const PUBLIC_PAGE = true;
require 'db.php';

if (is_logged_in()) {
    header('Location: ./');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if (hash_equals(APP_USER, $username) && hash_equals(APP_PASSWORD, $password)) {
        $expires = (string) (time() + LOGIN_HOURS * 3600);
        set_login_cookie($expires . '.' . login_signature($expires));
        header('Location: ./');
        exit;
    }
    sleep(1);   // slows down password guessing
    http_response_code(401);
    $error = 'The username or password is not correct.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in - Student Management System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-body-tertiary">

<main class="container min-vh-100 d-flex flex-column justify-content-center py-4">
    <div class="row justify-content-center">
        <div class="col-sm-10 col-md-12 col-lg-10 col-xl-9">
            <div class="card border-0 shadow overflow-hidden">
                <div class="row g-0">

                    <!-- Left side: the project's logo and name -->
                    <div class="col-md-5 bg-primary text-white d-flex flex-column justify-content-center text-center p-4 p-md-5">
                        <svg class="mx-auto mb-3" width="88" height="88" viewBox="0 0 88 88" fill="none" aria-hidden="true">
                            <circle cx="44" cy="44" r="42" fill="#fff"/>
                            <path d="M44 23 L72 35 L44 47 L16 35 Z" fill="#0d6efd"/>
                            <path d="M28 43 V54 C28 59 35 63 44 63 C53 63 60 59 60 54 V43 L44 50 Z" fill="#0a58ca"/>
                            <path d="M67 37 V53" stroke="#ffc107" stroke-width="3" stroke-linecap="round"/>
                            <circle cx="67" cy="56" r="4" fill="#ffc107"/>
                        </svg>
                        <h1 class="h4 mb-2">Student Management System</h1>
                        <p class="mb-0 d-none d-md-block">Keep every student record in one place.</p>
                    </div>

                    <!-- Right side: the form -->
                    <div class="col-md-7 p-4 p-md-5">
                        <h2 class="h4 mb-1">Welcome back</h2>
                        <p class="text-body-secondary mb-4">Log in to manage student records.</p>

                        <?php if ($error !== ''): ?>
                            <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <form method="post" action="login.php">
                            <div class="mb-3">
                                <label class="form-label" for="username">Username</label>
                                <input type="text" class="form-control form-control-lg" id="username" name="username"
                                       value="<?= htmlspecialchars($username) ?>" autocomplete="username" autocapitalize="none" required autofocus>
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="password">Password</label>
                                <div class="input-group input-group-lg">
                                    <input type="password" class="form-control" id="password" name="password"
                                           autocomplete="current-password" required>
                                    <button type="button" class="btn btn-outline-secondary fs-6" id="togglePassword"
                                            aria-label="Show password">Show</button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">Log in</button>
                        </form>
                    </div>

                </div>
            </div>
            <p class="text-center text-body-secondary small mt-3 mb-0">Student project. Not an official university website.</p>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script>
$('#togglePassword').on('click', function () {
    const hidden = $('#password').attr('type') === 'password';
    $('#password').attr('type', hidden ? 'text' : 'password');
    $(this).text(hidden ? 'Hide' : 'Show').attr('aria-label', hidden ? 'Hide password' : 'Show password');
});
</script>
</body>
</html>
