<?php
session_start();

		include "common/db_connection.php";

$type = $_POST['type'];
$title = $_POST['title'];
$description = $_POST['description'];
$date = $_POST['date'];
$time = $_POST['time']; // New time field

$sql = "INSERT INTO schedule (type, title, description, date, time) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $type, $title, $description, $date, $time);
$stmt->execute();
$stmt->close();

header("Location: index.php");
?>
