<?php
session_start();

		include "common/db_connection.php";

if (isset($_POST['save_expense'])) {
    $name = $_POST['expense_name'];
    $amount = $_POST['amount'];
    $datetime = $_POST['datetime'];

    $stmt = $conn->prepare("INSERT INTO expense (expense_name, amount, datetime) VALUES (?, ?, ?)");
    $stmt->bind_param("sds", $name, $amount, $datetime);
    $stmt->execute();
}

header("Location: index.php");
?>
