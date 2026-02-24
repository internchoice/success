<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'common/db_connection.php';

// Upload folder (absolute path)
$upload_dir = __DIR__ . "/uploads/team/";

// Create folder if not exists
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// -----------------------
// DELETE TEAM MEMBER
// -----------------------
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);

    $img = $conn->query("SELECT image FROM team WHERE id=$id")->fetch_assoc();
    $old_img_path = $upload_dir . $img['image'];

    if (file_exists($old_img_path)) {
        unlink($old_img_path);
    }

    $conn->query("DELETE FROM team WHERE id=$id");
    header("Location: team.php");
    exit;
}

// -----------------------
// INSERT TEAM MEMBER
// -----------------------
if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $facebook = $_POST['facebook'];
    $instagram = $_POST['instagram'];
    $linkedin = $_POST['linkedin'];

    if (!isset($_FILES['image']) || $_FILES['image']['error'] != 0) {
        die("Please select a valid image file. Error code: " . ($_FILES['image']['error'] ?? 'none'));
    }

    $file = $_FILES['image'];

    // Create unique filename
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $image = time() . '_' . rand(1000,9999) . '.' . $ext;
    $target = $upload_dir . $image;

    if (move_uploaded_file($file['tmp_name'], $target)) {
        $sql = "INSERT INTO team (name, designation, image, facebook, instagram, linkedin)
                VALUES ('$name', '$designation', '$image', '$facebook', '$instagram', '$linkedin')";
        if ($conn->query($sql)) {
            header("Location: team.php");
            exit;
        } else {
            die("Database Insert Error: " . $conn->error);
        }
    } else {
        die("Failed to move uploaded file to $target");
    }
}

// -----------------------
// UPDATE TEAM MEMBER
// -----------------------
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $facebook = $_POST['facebook'];
    $instagram = $_POST['instagram'];
    $linkedin = $_POST['linkedin'];

    $updateImageSQL = "";

    if (!empty($_FILES['image']['name'])) {
        $file = $_FILES['image'];

        if ($file['error'] != 0) {
            die("Image upload error: " . $file['error']);
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newImage = time() . '_' . rand(1000,9999) . '.' . $ext;
        $target = $upload_dir . $newImage;

        if (move_uploaded_file($file['tmp_name'], $target)) {
            // Delete old image
            $old = $conn->query("SELECT image FROM team WHERE id=$id")->fetch_assoc()['image'];
            $oldPath = $upload_dir . $old;
            if (file_exists($oldPath)) unlink($oldPath);

            $updateImageSQL = ", image='$newImage'";
        } else {
            die("Failed to move uploaded file during update!");
        }
    }

    $sql = "UPDATE team SET 
                name='$name',
                designation='$designation',
                facebook='$facebook',
                instagram='$instagram',
                linkedin='$linkedin'
                $updateImageSQL
            WHERE id=$id";

    if ($conn->query($sql)) {
        header("Location: team.php");
        exit;
    } else {
        die("Update Error: " . $conn->error);
    }
}

// -----------------------
// FETCH ALL TEAM MEMBERS
// -----------------------
$team = $conn->query("SELECT * FROM team ORDER BY id DESC");

// -----------------------
// FETCH SINGLE TEAM FOR EDIT
// -----------------------
$edit = null;
if (isset($_GET['edit_id'])) {
    $id = intval($_GET['edit_id']);
    $edit = $conn->query("SELECT * FROM team WHERE id=$id")->fetch_assoc();
}

include 'comman/header.php';
?>

<div class="container title-card">
    <h2>Team Management</h2>

    <!-- Add/Edit Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

                <div class="row g-3">
                    <div class="col-md-4">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required
                               value="<?= $edit['name'] ?? '' ?>">
                    </div>

                    <div class="col-md-4">
                        <label>Designation</label>
                        <input type="text" name="designation" class="form-control" required
                               value="<?= $edit['designation'] ?? '' ?>">
                    </div>

                    <div class="col-md-4">
                        <label>Photo</label>
                        <input type="file" name="image" class="form-control" <?= $edit ? "" : "required" ?>>
                    </div>
                </div>

                <?php if ($edit && !empty($edit['image'])): ?>
                    <img src="uploads/team/<?= $edit['image'] ?>" width="100" class="mt-2 rounded shadow-sm">
                <?php endif; ?>

                <div class="row g-3 mt-2">
                    <div class="col-md-4">
                        <label>Facebook</label>
                        <input type="text" name="facebook" class="form-control"
                               value="<?= $edit['facebook'] ?? '' ?>">
                    </div>

                    <div class="col-md-4">
                        <label>Instagram</label>
                        <input type="text" name="instagram" class="form-control"
                               value="<?= $edit['instagram'] ?? '' ?>">
                    </div>

                    <div class="col-md-4">
                        <label>LinkedIn</label>
                        <input type="text" name="linkedin" class="form-control"
                               value="<?= $edit['linkedin'] ?? '' ?>">
                    </div>
                </div>

                <div class="mt-3">
                    <?php if ($edit): ?>
                        <button type="submit" name="update" class="btn btn-primary">Update</button>
                        <a href="team.php" class="btn btn-secondary">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="submit" class="btn btn-success">Add Member</button>
                    <?php endif; ?>
                </div>

            </form>
        </div>
    </div>

    <!-- Team Listing -->
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Designation</th>
                    <th>Social Links</th>
                    <th>Action</th>
                </tr>
                </thead>

                <tbody>
                <?php while ($row = $team->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td>
                            <?php if (!empty($row['image'])): ?>
                                <img src="uploads/team/<?= $row['image'] ?>" width="60" class="rounded shadow-sm">
                            <?php endif; ?>
                        </td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['designation'] ?></td>
                        <td>
                            <small>
                                FB: <?= $row['facebook'] ?: '-' ?><br>
                                IG: <?= $row['instagram'] ?: '-' ?><br>
                                IN: <?= $row['linkedin'] ?: '-' ?>
                            </small>
                        </td>
                        <td>
                            <a href="team.php?edit_id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="team.php?delete_id=<?= $row['id'] ?>"
                               onclick="return confirm('Delete this member?')"
                               class="btn btn-danger btn-sm">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>

            </table>
        </div>
    </div>

</div>

<?php include 'comman/footer.php'; ?>
