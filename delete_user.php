<?php
require 'config.php';
session_start();

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Get user data first (for file deletion)
    $result = $conn->query("SELECT profile_pic, document_file FROM users WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Delete profile photo if exists
        if (!empty($user['profile_pic']) && file_exists($user['profile_pic'])) {
            unlink($user['profile_pic']);
        }

        // Delete document if exists
        if (!empty($user['document_file']) && file_exists($user['document_file'])) {
            unlink($user['document_file']);
        }

        // Delete from DB
        $delete = $conn->prepare("DELETE FROM users WHERE id = ?");
        $delete->bind_param("i", $id);

        if ($delete->execute()) {
            $_SESSION['message'] = "Student deleted successfully!";
        } else {
            $_SESSION['message'] = "Error deleting student!";
        }
        $delete->close();
    } else {
        $_SESSION['message'] = "Student not found!";
    }
} else {
    $_SESSION['message'] = "Invalid request!";
}

$conn->close();
header("Location: list.php");
exit;
?>
