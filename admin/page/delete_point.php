<?php
session_start();

		include "common/db_connection.php";

$id = $_GET['id'];

$conn->query("DELETE FROM approach_points WHERE id=$id");

header("Location: manage_approach.php?deleted=1");
exit;
?>
