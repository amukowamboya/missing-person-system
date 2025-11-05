<?php
session_start();
include 'config.php';

// Allow only admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin"){
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    $photoQuery = $conn->query("SELECT photo FROM missing_persons WHERE id = $id");
    $photoData = $photoQuery->fetch_assoc();
    $photo = $photoData['photo'];

    $deleteQuery = $conn->query("DELETE FROM missing_persons WHERE id = $id");

    if ($deleteQuery) {
        if (!empty($photo) && file_exists("assets/uploads/" . $photo)) {
            unlink("assets/uploads/" . $photo);
        }

        echo "<script>alert('Case deleted successfully!'); window.location='view_missing.php';</script>";
    } else {
        echo "<script>alert('Failed to delete case!'); window.location='view_missing.php';</script>";
    }
} else {
    echo "<script>alert('Invalid request!'); window.location='view_missing.php';</script>";
}
?>
