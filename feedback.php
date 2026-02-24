<?php
session_start();
include "admin/common/db_connection.php"; 
include "comman/header.php"; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars(trim($_POST['name']));
    $mobile = htmlspecialchars(trim($_POST['mobile']));
    $address = htmlspecialchars(trim($_POST['address']));
    $profile = htmlspecialchars(trim($_POST['profile']));
    $suggestion = htmlspecialchars(trim($_POST['suggestion']));
    $rating = (int) $_POST['rating'];

    $stmt = $conn->prepare("INSERT INTO feedback (name, mobile, address, profile, suggestion, rating) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssi", $name, $mobile, $address, $profile, $suggestion, $rating);

    if ($stmt->execute()) {
        // Redirect to thank you page after successful submission
        header("Location: thankyou.php");
        exit();
    } else {
        $message = "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Feedback Form</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($message)): ?>
                        <div class="alert alert-danger"><?= $message ?></div>
                    <?php endif; ?>

                    <form method="post" action="feedback.php">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name*</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="mobile" class="form-label">Mobile No.*</label>
                            <input type="text" name="mobile" id="mobile" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea name="address" id="address" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="profile" class="form-label">Profile</label>
                            <select name="profile" id="profile" class="form-select">
                                <option value="">Select Profile</option>
                                <option value="Student">Student</option>
                                <option value="Professional">Professional</option>
                                <option value="Job Seeker">Job Seeker</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="suggestion" class="form-label">Suggestion</label>
                            <textarea name="suggestion" id="suggestion" class="form-control" rows="4"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="rating" class="form-label">Rating (1-5)</label>
                            <input type="number" name="rating" id="rating" class="form-control" min="1" max="5">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Submit Feedback</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
include "comman/footer.php";
?>
