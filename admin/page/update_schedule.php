<?php
session_start();

		include "common/db_connection.php";

$id = $_POST['id'];
$title = $_POST['title'];
$description = $_POST['description'];
$time = $_POST['time'];
$status = $_POST['status'];

$stmt = $conn->prepare("UPDATE schedule SET title=?, description=?, time=?, status=? WHERE id=?");
$stmt->bind_param("ssssi", $title, $description, $time, $status, $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => $conn->error]);
}
