<?php
session_start();
include 'common/db_connection.php'; // Adjust path if needed

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Get data from form
    $date = $_POST['date'] ?? null;
    $type = $_POST['type'] ?? 'todo';
    $time = $_POST['time'] ?? null;
    $title = trim($_POST['title']) ?? '';
    $description = trim($_POST['description']) ?? '';
    
    if ($date && $title && $time) {
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO schedule (title, description, date, time, type) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $title, $description, $date, $time, $type);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Schedule saved successfully!";
        } else {
            $_SESSION['error'] = "Error saving schedule: " . $conn->error;
        }
        $stmt->close();
    } else {
        $_SESSION['error'] = "Please fill all required fields!";
    }

    // Redirect back to dashboard
    header("Location: dashboard.php");
    exit;
}
?>
