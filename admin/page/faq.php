<?php 
session_start();

include 'comman/header.php'; ?>
<?php include "common/db_connection.php"; ?>

<div class="page-wrapper">
    <div class="page-content">

        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-header">Manage FAQs</h4>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFAQModal">Add FAQ</button>
                </div>

                <!-- FAQ Table -->
                 <div class="table-responsive">
   <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Question</th>
                            <th>Category</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM faqs ORDER BY id DESC");
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "
                                <tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['question']}</td>
                                    <td>{$row['category']}</td>
                                    <td>
                                        <button class='btn btn-warning btn-sm' 
                                            data-bs-toggle='modal' 
                                            data-bs-target='#editFAQModal' 
                                            data-id='{$row['id']}' 
                                            data-question='{$row['question']}' 
                                            data-answer='{$row['answer']}' 
                                            data-category='{$row['category']}'>
                                            Edit
                                        </button>
                                        <a href='?delete={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirmDelete()'>Delete</a>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center'>No FAQs found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
                 </div>
             
            </div>
        </div>

    </div>
</div>

<!-- Add FAQ Modal -->
<div class="modal fade" id="addFAQModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New FAQ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Question</label>
                    <input type="text" name="question" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Answer</label>
                    <textarea name="answer" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                    <label>Category</label>
                    <select name="category" class="form-select">
                        <option value="general">General</option>
                        <option value="treatment">Treatment</option>
                        <option value="appointment">Appointment</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="add_faq" class="btn btn-primary">Add</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit FAQ Modal -->
<div class="modal fade" id="editFAQModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <input type="hidden" name="faq_id" id="edit_faq_id">
            <div class="modal-header">
                <h5 class="modal-title">Edit FAQ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Question</label>
                    <input type="text" name="edit_question" id="edit_question" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Answer</label>
                    <textarea name="edit_answer" id="edit_answer" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                    <label>Category</label>
                    <select name="edit_category" id="edit_category" class="form-select">
                        <option value="general">General</option>
                        <option value="treatment">Treatment</option>
                        <option value="appointment">Appointment</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="update_faq" class="btn btn-success">Update</button>
            </div>
        </form>
    </div>
</div>

<?php
// Insert FAQ
if (isset($_POST['add_faq'])) {
    $question = $conn->real_escape_string($_POST['question']);
    $answer = $conn->real_escape_string($_POST['answer']);
    $category = $conn->real_escape_string($_POST['category']);
    $conn->query("INSERT INTO faqs (question, answer, category) VALUES ('$question', '$answer', '$category')");
    header("Location: faq.php");
    exit;
}

// Update FAQ
if (isset($_POST['update_faq'])) {
    $id = $_POST['faq_id'];
    $question = $conn->real_escape_string($_POST['edit_question']);
    $answer = $conn->real_escape_string($_POST['edit_answer']);
    $category = $conn->real_escape_string($_POST['edit_category']);
    $conn->query("UPDATE faqs SET question='$question', answer='$answer', category='$category' WHERE id=$id");
    header("Location: faq.php");
    exit;
}

// Delete FAQ
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM faqs WHERE id=$id");
    header("Location: faq.php");
    exit;
}
?>

<script>
    var editFAQModal = document.getElementById('editFAQModal');
    editFAQModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        document.getElementById('edit_faq_id').value = button.getAttribute('data-id');
        document.getElementById('edit_question').value = button.getAttribute('data-question');
        document.getElementById('edit_answer').value = button.getAttribute('data-answer');
        document.getElementById('edit_category').value = button.getAttribute('data-category');
    });

    function confirmDelete() {
        return confirm("Are you sure you want to delete this FAQ?");
    }
</script>

<?php include 'comman/footer.php'; ?>
<?php $conn->close(); ?>
