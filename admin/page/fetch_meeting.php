<?php
session_start();

		include "common/db_connection.php";
$result = $conn->query("SELECT * FROM schedule WHERE date = CURDATE() AND type = 'meeting'");
while ($row = $result->fetch_assoc()) {
    echo "<div class='mb-2'><strong>{$row['title']}</strong><br><small>{$row['description']}</small></div>";
}
?>
