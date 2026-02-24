<?php
session_start();

		include "common/db_connection.php";

$id = $_POST['id'];
$left_heading = $_POST['left_heading'];
$right_heading = $_POST['right_heading'];
$left_paragraph = $_POST['left_paragraph'];

// Update main section
$conn->query("UPDATE approach_section 
              SET left_heading='$left_heading', left_paragraph='$left_paragraph', right_heading='$right_heading' 
              WHERE id=$id");

// Update existing bullet points
if (!empty($_POST['points'])) {
    $points_result = $conn->query("SELECT id FROM approach_points WHERE approach_id=$id");
    $i = 0;
    while($row = $points_result->fetch_assoc()) {
        $point_text = $_POST['points'][$i];
        $conn->query("UPDATE approach_points SET point_text='$point_text' WHERE id={$row['id']}");
        $i++;
    }
}

// Add new point if given
if (!empty($_POST['new_point'])) {
    $new_point = $_POST['new_point'];
    $conn->query("INSERT INTO approach_points (approach_id, point_text) VALUES ($id, '$new_point')");
}

header("Location: manage_approach.php?success=1");
exit;
?>
