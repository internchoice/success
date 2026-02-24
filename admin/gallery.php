<?php
ob_start();
include 'common/db_connection.php';
include 'comman/header.php';

/* ============================================================
   CATEGORY MANAGEMENT (ADD / EDIT / DELETE)
============================================================ */

// ADD CATEGORY
if (isset($_POST['add_category'])) {
    $name = strtolower(trim($_POST['name']));
    $conn->query("INSERT INTO gallery_categories (name) VALUES ('$name')")
        or die("Category Insert Error: " . $conn->error);
    header("Location: gallery.php");
    exit;
}

// UPDATE CATEGORY
if (isset($_POST['update_category'])) {
    $id = intval($_POST['id']);
    $name = strtolower(trim($_POST['name']));
    $conn->query("UPDATE gallery_categories SET name='$name' WHERE id=$id")
        or die("Category Update Error: " . $conn->error);
    header("Location: gallery.php");
    exit;
}

// DELETE CATEGORY
if (isset($_GET['delete_category'])) {
    $id = intval($_GET['delete_category']);

    $catData = $conn->query("SELECT name FROM gallery_categories WHERE id=$id")->fetch_assoc();
    $catName = $catData['name'];

    $check = $conn->query("SELECT COUNT(*) AS total FROM gallery WHERE category='$catName'")
                    ->fetch_assoc()['total'];

    if ($check > 0) {
        echo "<script>alert('Cannot delete: Category is used in gallery!'); window.location='gallery.php';</script>";
        exit;
    }

    $conn->query("DELETE FROM gallery_categories WHERE id=$id")
        or die("Category Delete Error: " . $conn->error);

    header("Location: gallery.php");
    exit;
}


/* ============================================================
   LOAD CATEGORIES
============================================================ */

$categories = [];
$catRes = $conn->query("SELECT * FROM gallery_categories ORDER BY name ASC");
while ($cat = $catRes->fetch_assoc()) {
    $categories[$cat['name']] = ucwords(str_replace('_', ' ', $cat['name']));
}


/* ============================================================
   GALLERY DELETE
============================================================ */

if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $file = $conn->query("SELECT filename FROM gallery WHERE id=$id")->fetch_assoc()['filename'];

    if ($file && file_exists("uploads/$file")) unlink("uploads/$file");

    $conn->query("DELETE FROM gallery WHERE id=$id") or die("Delete Error: " . $conn->error);
    header("Location: gallery.php");
    exit;
}


/* ============================================================
   GALLERY ADD (WITH MULTIPLE FILE UPLOAD)
============================================================ */

if (isset($_POST['submit'])) {

    $category = $_POST['category'];

    if (!isset($_FILES['media']) || $_FILES['media']['name'][0] == '') {
        die("Please select at least one file");
    }

    $allowedImages = ['jpg', 'jpeg', 'png', 'gif'];
    $allowedVideos = ['mp4', 'webm', 'ogg'];

    foreach ($_FILES['media']['name'] as $i => $fileName) {

        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $tmpName = $_FILES['media']['tmp_name'][$i];

        if (!$tmpName) continue;

        $newName = time() . rand(1000, 9999) . "." . $ext;

        if (in_array($ext, $allowedImages)) {
            $filetype = 'image';
        } elseif (in_array($ext, $allowedVideos)) {
            $filetype = 'video';
        } else {
            continue;
        }

        move_uploaded_file($tmpName, "uploads/$newName");

        $conn->query("INSERT INTO gallery (category, filename, filetype, created_at)
                      VALUES ('$category', '$newName', '$filetype', NOW())");
    }

    header("Location: gallery.php");
    exit;
}


/* ============================================================
   GALLERY UPDATE (SINGLE FILE)
============================================================ */

$edit = null;

if (isset($_POST['update'])) {

    $id = intval($_POST['id']);
    $category = $_POST['category'];

    $current = $conn->query("SELECT * FROM gallery WHERE id=$id")->fetch_assoc();
    $filename = $current['filename'];
    $filetype = $current['filetype'];

    if (!empty($_FILES['media']['name'])) {

        if ($filename && file_exists("uploads/$filename")) unlink("uploads/$filename");

        $ext = strtolower(pathinfo($_FILES['media']['name'], PATHINFO_EXTENSION));
        $tmpName = $_FILES['media']['tmp_name'];

        $newName = time() . rand(1000, 9999) . "." . $ext;

        $allowedImages = ['jpg', 'jpeg', 'png', 'gif'];
        $allowedVideos = ['mp4', 'webm', 'ogg'];

        if (in_array($ext, $allowedImages)) {
            $filetype = 'image';
        } elseif (in_array($ext, $allowedVideos)) {
            $filetype = 'video';
        }

        move_uploaded_file($tmpName, "uploads/$newName");
        $filename = $newName;
    }

    $conn->query("UPDATE gallery SET category='$category', filename='$filename', filetype='$filetype' WHERE id=$id")
        or die("Update Error: " . $conn->error);

    header("Location: gallery.php");
    exit;
}


/* ============================================================
   LOAD GALLERY ITEM FOR EDIT
============================================================ */

if (isset($_GET['edit_id'])) {
    $edit = $conn->query("SELECT * FROM gallery WHERE id=" . intval($_GET['edit_id']))->fetch_assoc();
}
?>
<style>
    .mt-5 {
    margin-top: 10rem !important;
}
</style>

<!-- ============================================================
     FRONT-END START
============================================================ -->

<div class="container mt-5 ">

    <h2>Gallery & Category Management</h2>
    <hr>


    <!-- CATEGORY MANAGEMENT -->
    <h3" >Manage Categories</h3>

    <div class="card mt-4">
        <div class="card-body">

            <form method="POST">
                <input type="hidden" name="id" value="<?= $_GET['edit_category'] ?? '' ?>">

                <label>Category Name</label>
                <input type="text" name="name" class="form-control" required
                       value="<?php
                            if (isset($_GET['edit_category'])) {
                                $id = intval($_GET['edit_category']);
                                echo $conn->query("SELECT name FROM gallery_categories WHERE id=$id")
                                          ->fetch_assoc()['name'];
                            }
                       ?>">

                <br>

                <?php if (isset($_GET['edit_category'])): ?>
                    <button type="submit" name="update_category" class="btn btn-primary">Update Category</button>
                    <a href="gallery.php" class="btn btn-secondary">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_category" class="btn btn-success">Add Category</button>
                <?php endif; ?>
            </form>

        </div>
    </div>


    <!-- CATEGORY TABLE -->
    <table class="table table-bordered">
        <tr>
            <th>#</th>
            <th>Category Name</th>
            <th>Action</th>
        </tr>

        <?php
        $allCat = $conn->query("SELECT * FROM gallery_categories ORDER BY id DESC");
        while ($row = $allCat->fetch_assoc()):
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= ucwords(str_replace('_',' ',$row['name'])) ?></td>
            <td>
                <a href="gallery.php?edit_category=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="gallery.php?delete_category=<?= $row['id'] ?>" onclick="return confirm('Delete category?')" 
                   class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>


    <hr>


    <!-- GALLERY MANAGEMENT -->
    <h3>Manage Gallery</h3>

    <div class="card mb-4">
        <div class="card-body">

            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

                <label>Select Category</label>
                <select name="category" class="form-control" required>
                    <?php foreach ($categories as $key=>$label): ?>
                        <option value="<?= $key ?>" <?= ($edit['category'] ?? '') == $key ? 'selected':'' ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <br>

                <label>Select Images/Videos</label>
                <input type="file" name="media[]" class="form-control" multiple <?= $edit ? "" : "required" ?>>

                <?php if ($edit && $edit['filename']): ?>
                    <br>
                    <?php if ($edit['filetype']=='image'): ?>
                        <img src="uploads/<?= $edit['filename'] ?>" width="150">
                    <?php else: ?>
                        <video src="uploads/<?= $edit['filename'] ?>" width="200" controls></video>
                    <?php endif; ?>
                <?php endif; ?>

                <br>

                <?php if ($edit): ?>
                    <button type="submit" name="update" class="btn btn-primary">Update</button>
                    <a href="gallery.php" class="btn btn-secondary">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="submit" class="btn btn-success">Add Files</button>
                <?php endif; ?>
            </form>

        </div>
    </div>


    <!-- GALLERY DISPLAY -->
    <?php foreach ($categories as $key=>$label): ?>

        <h3><?= $label ?></h3>
        <div class="row">

            <?php
            $res = $conn->query("SELECT * FROM gallery WHERE category='$key' ORDER BY created_at DESC");
            while ($row = $res->fetch_assoc()):
            ?>

            <div class="col-md-3 mb-3">
                <?php if ($row['filetype']=='image'): ?>
                    <img src="uploads/<?= $row['filename'] ?>" class="img-fluid">
                <?php else: ?>
                    <video src="uploads/<?= $row['filename'] ?>" class="img-fluid" controls></video>
                <?php endif; ?>

                <br>
                <a href="gallery.php?edit_id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="gallery.php?delete_id=<?= $row['id'] ?>" onclick="return confirm('Delete item?')" 
                   class="btn btn-danger btn-sm">Delete</a>
            </div>

            <?php endwhile; ?>

        </div>

    <?php endforeach; ?>

</div>


<?php
include 'comman/footer.php';
ob_end_flush();
?>
