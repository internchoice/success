<?php 
session_start();

include 'comman/header.php'; 
include "common/db_connection.php";

// Handle Add or Edit Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = $_POST['category_title'];
    $conditions = $_POST['conditions'];
    $description = $_POST['description'];

    if (!empty($_POST['id'])) {
        // Update
        $id = intval($_POST['id']);
        $stmt = $conn->prepare("UPDATE conditions SET category_title=?, conditions=?, description=? WHERE id=?");
        $stmt->bind_param("sssi", $category, $conditions, $description, $id);
        $stmt->execute();
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO conditions (category_title, conditions, description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $category, $conditions, $description);
        $stmt->execute();
    }

    header("Location: condition.php");
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM conditions WHERE id = $id");
    header("Location: condition.php");
    exit;
}

// Fetch all rows
$result = $conn->query("SELECT * FROM conditions ORDER BY id DESC");
?>

<div class="page-wrapper">
    <div class="page-content">

        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-header">Manage Conditions</h4>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">Add New Condition</button>
                </div>

                <table class="table table-bordered table-striped align-middle">
                    <thead class="table">
                        <tr>
                            <th>Sr.No</th>
                            <th>Category</th>
                            <th>Conditions</th>
                            <th>Description</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= htmlspecialchars($row['category_title']); ?></td>
                            <td><?= nl2br(htmlspecialchars($row['conditions'])); ?></td>
                            <td><?= htmlspecialchars($row['description']); ?></td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm editBtn"
                                    data-id="<?= $row['id']; ?>"
                                    data-category="<?= htmlspecialchars($row['category_title']); ?>"
                                    data-conditions="<?= htmlspecialchars($row['conditions']); ?>"
                                    data-description="<?= htmlspecialchars($row['description']); ?>"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal">Edit</button>
                                <a href="?delete=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this condition?');">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if ($result->num_rows === 0): ?>
                        <tr>
                            <td colspan="5" class="text-center">No conditions found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Add Condition Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Condition</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id">
                <div class="mb-3">
                    <label>Category Title</label>
                    <input type="text" name="category_title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Conditions</label>
                    <textarea name="conditions" class="form-control" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success">Add</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Condition Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Condition</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="edit-id">
                <div class="mb-3">
                    <label>Category Title</label>
                    <input type="text" name="category_title" id="edit-category" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Conditions</label>
                    <textarea name="conditions" id="edit-conditions" class="form-control" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" id="edit-description" class="form-control" rows="3" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.editBtn').forEach(function (button) {
        button.addEventListener('click', function () {
            document.getElementById('edit-id').value = this.dataset.id;
            document.getElementById('edit-category').value = this.dataset.category;
            document.getElementById('edit-conditions').value = this.dataset.conditions;
            document.getElementById('edit-description').value = this.dataset.description;
        });
    });
});
</script>

<?php include 'comman/footer.php'; ?>
