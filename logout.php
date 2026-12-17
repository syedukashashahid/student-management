<?php
// Removes the login cookie and goes back to the login page.
require 'db.php';

set_login_cookie('');
header('Location: login.php');
