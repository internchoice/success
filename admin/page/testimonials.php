<?php
session_start();

include 'comman/header.php'; ?>
<?php include "common/db_connection.php"; ?>

<?php
// Add Testimonial
if (isset($_POST['submit'])) {
    $user_name = $_POST['user_name'];
    $review = $_POST['review'];
    $rating = $_POST['rating'];
    $user_icon = strtoupper(substr($user_name, 0, 1));

    $query = "INSERT INTO testimonials (user_name, review, rating, user_icon) VALUES ('$user_name', '$review', '$rating', '$user_icon')";
    $conn->query($query);
    header("Location: testimonials.php");
    exit;
}

// Update Testimonial
if (isset($_POST['update'])) {
    $testimonial_id = $_POST['testimonial_id'];
    $user_name = $_POST['user_name'];
    $review = $_POST['review'];
    $rating = $_POST['rating'];
    $user_icon = strtoupper(substr($user_name, 0, 1));

    $query = "UPDATE testimonials SET user_name='$user_name', review='$review', rating='$rating', user_icon='$user_icon' WHERE id=$testimonial_id";
    $conn->query($query);
    header("Location: testimonials.php");
    exit;
}

// Delete Testimonial
if (isset($_GET['delete'])) {
    $testimonial_id = $_GET['delete'];
    $conn->query("DELETE FROM testimonials WHERE id=$testimonial_id");
    header("Location: testimonials.php");
    exit;
}

// Fetch Testimonials
$result = $conn->query("SELECT * FROM testimonials ORDER BY time DESC");
?>

<div class="page-wrapper">
    <div class="page-content">

        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-header">Manage Testimonials</h4>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ Add New</button>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>Sr.No</th>
                                <th>User Name</th>
                                <th>Review</th>
                                <th>Rating</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) { ?>
                                    <tr>
                                        <td><?= $row['id']; ?></td>
                                        <td><?= htmlspecialchars($row['user_name']); ?></td>
                                        <td><?= htmlspecialchars($row['review']); ?></td>
                                        <td><?= str_repeat("★", $row['rating']); ?></td>
                                        <td>
                                            <button class="btn btn-warning btn-sm" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editModal<?= $row['id']; ?>">Edit</button>
                                            <a href="?delete=<?= $row['id']; ?>" 
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure?')">Delete</a>
                                        </td>
                                    </tr>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editModal<?= $row['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Testimonial</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="testimonial_id" value="<?= $row['id']; ?>">
                                                        <div class="mb-3">
                                                            <label>User Name</label>
                                                            <input type="text" class="form-control" name="user_name" value="<?= htmlspecialchars($row['user_name']); ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Review</label>
                                                            <textarea class="form-control" name="review" required><?= htmlspecialchars($row['review']); ?></textarea>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Rating (1-5)</label>
                                                            <input type="number" class="form-control" name="rating" min="1" max="5" value="<?= $row['rating']; ?>" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" name="update" class="btn btn-primary">Update</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                <?php }
                            } else { ?>
                                <tr>
                                    <td colspan="5" class="text-center">No testimonials found</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Testimonial</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>User Name</label>
                        <input type="text" class="form-control" name="user_name" required>
                    </div>
                    <div class="mb-3">
                        <label>Review</label>
                        <textarea class="form-control" name="review" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Rating (1-5)</label>
                        <input type="number" class="form-control" name="rating" min="1" max="5" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="submit" class="btn btn-primary">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'comman/footer.php'; ?>
