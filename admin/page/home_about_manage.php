<?php
session_start();

include 'comman/header.php'; ?>

<div class="page-wrapper">
    <div class="page-content">
        <?php
        include "common/db_connection.php";
        // Handle update
        if (isset($_POST['update'])) {
            $title = $_POST['title'];
            $description = $_POST['description'];
            $id = $_POST['id'];

            $image_path = $_POST['existing_image'];
            $logo_path = $_POST['existing_logo'];

            if (!empty($_FILES['image']['name'])) {
                $image_path = "../assets/images/" . basename($_FILES['image']['name']);
                move_uploaded_file($_FILES['image']['tmp_name'], "../" . $image_path);
            }

            if (!empty($_FILES['logo']['name'])) {
                $logo_path = "../assets/images/" . basename($_FILES['logo']['name']);
                move_uploaded_file($_FILES['logo']['tmp_name'], "../" . $logo_path);
            }

            $conn->query("UPDATE about_section SET 
				title='$title', 
				description='$description',
				image_path='$image_path',
				logo_path='$logo_path'
				WHERE id=$id");

            echo "<script>alert('Updated successfully!'); location.href='about_manage.php';</script>";
        }

        // Fetch data
        $result = $conn->query("SELECT * FROM about_section ORDER BY id DESC LIMIT 1");
        $data = $result->fetch_assoc();
        ?>

        <div class="row">
            <!-- LEFT: Preview Card -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Preview - About Section</h5>
                    </div>
                    <div class="card-body">
                        <h5><?= $data['title'] ?></h5>
                        <p><?= nl2br($data['description']) ?></p>
                        <div class="mb-2">
                            <strong>Background:</strong><br>
                            <img src="../<?= $data['image_path'] ?>" class="img-fluid" style="max-height: 150px;">
                        </div>
                        <div>
                            <strong>Logo:</strong><br>
                            <img src="../<?= $data['logo_path'] ?>" class="img-fluid" style="max-height: 80px;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT: Edit Form Card -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit - About Section</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?= $data['id'] ?>">
                            <input type="hidden" name="existing_image" value="<?= $data['image_path'] ?>">
                            <input type="hidden" name="existing_logo" value="<?= $data['logo_path'] ?>">

                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" value="<?= $data['title'] ?>" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="4"><?= $data['description'] ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Background Image</label>
                                <input type="file" name="image" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Logo Image</label>
                                <input type="file" name="logo" class="form-control">
                            </div>

                            <div class="text-end">
                                <button type="submit" name="update" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include 'comman/footer.php'; ?>