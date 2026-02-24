<?php
session_start();

include "common/db_connection.php";
header('Content-Type: application/json');

$id = intval($_POST['id']);
$title = $conn->real_escape_string($_POST['title']);
$description = $conn->real_escape_string($_POST['description']);
$time = $conn->real_escape_string($_POST['time']);
$status = $conn->real_escape_string($_POST['status']);

$sql = "UPDATE schedule SET title='$title', description='$description', time='$time', status='$status' WHERE id=$id";

if ($conn->query($sql)) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => $conn->error]);
}
