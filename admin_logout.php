
<?php
session_start();

// Clear all session data
$_SESSION = array();

// Destroy admin session
session_destroy();

// Redirect to admin login
header("Location: admin_login.php");
exit();
?>
