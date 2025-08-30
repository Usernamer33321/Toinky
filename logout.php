<?php
session_start();

// Remove specific session variable (optional)
if(isset($_SESSION['admin_id'])){
    unset($_SESSION['admin_id']);
}

// Or remove all session variables
// session_unset();

// Destroy the session (recommended)
session_destroy();

// Redirect to login page
header('Location: index.php');
exit();
?>
