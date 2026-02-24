<?php
session_start();
include 'common/db_connection.php';

if(isset($_GET['id']) && isset($_GET['status'])){
    $id = (int)$_GET['id'];
    $status = $_GET['status'] === 'Completed' ? 'Completed' : 'Pending';

    $stmt = $conn->prepare("UPDATE schedule SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
}

header("Location: dashboard.php");
exit;
?>
