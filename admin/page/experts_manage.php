<?php
session_start();

// Database connection
include "common/db_connection.php";

// Add Expert
if (isset($_POST['add_expert'])) {
    $name = $_POST['name'];
    $speciality = $_POST['speciality'];
    $description = $_POST['description'];
    $conn->query("INSERT INTO experts (name, speciality, description) VALUES ('$name', '$speciality', '$description')");
}

// Edit Expert
if (isset($_POST['edit_expert'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $speciality = $_POST['speciality'];
    $description = $_POST['description'];
    $conn->query("UPDATE experts SET name='$name', speciality='$speciality', description='$description' WHERE id=$id");
}

// Delete Expert
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM experts WHERE id=$id");
}

$result = $conn->query("SELECT * FROM experts");
?>

<?php include 'comman/header.php'; ?>

<div class="page-wrapper">
    <div class="page-content">

        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-header ">Manage Experts</h4>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                        + Add Expert
                    </button>
                </div>


                <!-- Experts Table -->
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Sr.No</th>
                            <th>Name</th>
                            <th>Speciality</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['name'] ?></td>
                                <td><?= $row['designation'] ?></td>
                                <td><?= $row['description'] ?></td>
                                <td>
                                    <button class="btn btn-warning btn-sm editBtn"
                                        data-id="<?= $row['id'] ?>"
                                        data-name="<?= $row['name'] ?>"
                                        data-speciality="<?= $row['designation'] ?>"
                                        data-description="<?= $row['description'] ?>"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editModal">Edit</button>
                                    <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this expert?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Add Expert Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Add Expert</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
                    <input type="text" name="speciality" class="form-control mb-2" placeholder="Speciality" required>
                    <textarea name="description" class="form-control" placeholder="Description"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="add_expert" class="btn btn-success">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Expert Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Expert</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <input type="text" name="name" id="edit_name" class="form-control mb-2" required>
                    <input type="text" name="speciality" id="edit_speciality" class="form-control mb-2" required>
                    <textarea name="description" id="edit_description" class="form-control"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="edit_expert" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.editBtn').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('edit_id').value = this.dataset.id;
            document.getElementById('edit_name').value = this.dataset.name;
            document.getElementById('edit_speciality').value = this.dataset.speciality;
            document.getElementById('edit_description').value = this.dataset.description;
        });
    });
</script>
<?php include 'comman/footer.php'; ?>