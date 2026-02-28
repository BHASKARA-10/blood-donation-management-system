<?php
include('../db_connect.php'); // adjust path if needed
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $request_id = $_POST['request_id'];
    $action = $_POST['action'];

    $sql = "UPDATE requests SET status='$action' WHERE id='$request_id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Request status updated to $action');
        window.location.href='donor_dashboard.php';</script>";
    } else {
        echo "<script>alert('Failed to update request status'); 
        window.location.href='donor_dashboard.php';</script>";
    }
}
?>
