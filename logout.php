<?php
session_start(); // start session
session_destroy(); // destroy all session data
header("Location: admin_login.php"); // redirect to login page
exit;
?>
