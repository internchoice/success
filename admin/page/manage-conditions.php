<?php 
session_start();

include 'comman/header.php'; ?>
<?php

        include "common/db_connection.php";

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];

    $imagePath = $_POST['existing_image'];
    if ($_FILES['image']['name']) {
        $imagePath = "../assets/images/" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../$imagePath");
    }

    $stmt = $conn->prepare("UPDATE conditions_treated SET title = ?, image_path = ? WHERE id = ?");
    $stmt->bind_param("ssi", $title, $imagePath, $id);
    $stmt->execute();
    echo "<script>location.href='manage-conditions.php';</script>";
}

$data = $conn->query("SELECT * FROM conditions_treated");
?>

<div class="page-wrapper">
    <div class="page-content">
        <div class="  bg-light p-4">
            <!-- <h4 class="card-heading">Preview Conditions</h4> -->
            <div class="row">
                <?php while($row = $data->fetch_assoc()): ?>
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="card-header mb-3">
                                    <h4><?= $row['title'] ?></h4>
                                </div>
                                <img src="../<?= $row['image_path'] ?>" class="img-fluid mb-2" style="max-width: 100%; height: 150px;">
                                <form method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="existing_image" value="<?= $row['image_path'] ?>">

                                    <div class="mb-2">
                                        <label>Title</label>
                                        <input type="text" name="title" class="form-control" value="<?= $row['title'] ?>">
                                    </div>
                                    <div class="mb-2">
                                        <label>Image</label>
                                        <input type="file" name="image" class="form-control">
                                    </div>
                                    <div class="text-end card-footer bg-white"> 
                                        <button type="submit" name="update" class="btn btn-primary btn-sm">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>


<?php include 'comman/footer.php'; ?>
