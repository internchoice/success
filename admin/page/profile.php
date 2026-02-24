<?php
session_start();
include "common/db_connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT * FROM users WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .profile-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #ddd;
        }
        .card {
            border-radius: 15px;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4 text-center">
        <div class="mb-3">
            <?php if ($user['image']) { ?>
                <img src="assets/images/<?php echo $user['image']; ?>" class="profile-img">
            <?php } else { ?>
                <img src="default.png" class="profile-img">
            <?php } ?>
        </div>
        <h3 class="fw-bold"><?php echo htmlspecialchars($user['name']); ?></h3>
        <p class="text-muted mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p class="text-muted"><strong>Phone:</strong> <?php echo htmlspecialchars($user['number']); ?></p>
        
        <a href="logout.php" class="btn btn-danger mt-3">Logout</a>
    </div>
</div>

</body>
</html>
