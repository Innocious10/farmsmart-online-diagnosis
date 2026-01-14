<?php
// FORCE ERROR DISPLAY
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db.php';

$username = 'admin';
$new_password = 'admin123'; // <-- THIS WILL BE YOUR LOGIN PASSWORD

$hashed = password_hash($new_password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE admin_users SET password=? WHERE username=?");
$stmt->bind_param("ss", $hashed, $username);

if ($stmt->execute()) {
    echo "Admin password reset successfully.<br>";
    echo "Username: <b>admin</b><br>";
    echo "Password: <b>admin123</b>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
?>
