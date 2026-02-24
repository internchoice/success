<?php
session_start();

		include "common/db_connection.php";


header('Content-Type: application/json');

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);

    $update = $conn->query("UPDATE schedule SET status='Completed' WHERE id=$id");

    if ($update) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode([
            "success" => false,
            "error" => $conn->error
        ]);
    }
} else {
    echo json_encode([
        "success" => false,
        "error" => "No ID received"
    ]);
}
?>
