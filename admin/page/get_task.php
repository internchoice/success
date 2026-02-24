<?php
session_start();

		include "common/db_connection.php";
header('Content-Type: application/json');

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM schedule WHERE id=$id");
if ($result && $result->num_rows > 0) {
    $task = $result->fetch_assoc();
    echo json_encode(["success" => true, "task" => $task]);
} else {
    echo json_encode(["success" => false, "error" => "Task not found"]);
}
