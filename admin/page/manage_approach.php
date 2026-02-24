<?php 
session_start();

include 'comman/header.php'; ?>
<?php
		include "common/db_connection.php";

// Fetch approach data
$sql = "SELECT * FROM approach_section LIMIT 1";
$result = $conn->query($sql);
$data = $result->fetch_assoc();

// Fetch approach points
$points_sql = "SELECT * FROM approach_points WHERE approach_id = " . $data['id'];
$points_result = $conn->query($points_sql);
?>
<div class="page-wrapper">
	<div class="page-content">
<div class="card">
    <div class="card-body">
        <h4 class="card-header">Edit Approach Section</h4>

        <form method="post" action="update_approach.php">
            <input type="hidden" name="id" value="<?= $data['id'] ?>">

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="left_heading" class="form-label">Left Heading:</label>
                    <textarea name="left_heading" id="left_heading" class="form-control" rows="2"><?= $data['left_heading'] ?></textarea>
                </div>

                <div class="col-md-6">
                    <label for="right_heading" class="form-label">Right Heading:</label>
                    <textarea name="right_heading" id="right_heading" class="form-control" rows="2"><?= $data['right_heading'] ?></textarea>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-12">
                    <label for="left_paragraph" class="form-label">Left Paragraph:</label>
                    <textarea name="left_paragraph" id="left_paragraph" class="form-control" rows="4"><?= $data['left_paragraph'] ?></textarea>
                </div>
            </div>

            <hr>

            <h5>Bullet Points</h5>
            <?php while($point = $points_result->fetch_assoc()) { ?>
                <div class="row mb-2">
                    <div class="col-md-10">
                        <input type="text" name="points[]" class="form-control" value="<?= $point['point_text'] ?>">
                    </div>
                    <div class="col-md-2 text-end">
                        <a href="delete_point.php?id=<?= $point['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                    </div>
                </div>
            <?php } ?>

            <!-- Add new point -->
            <div class="row mb-3">
                <div class="col-md-10">
                    <input type="text" name="new_point" class="form-control" placeholder="Add new bullet point">
                </div>
            </div>

            <div class="text-end card-footer">
                <button type="submit" name="update" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
            </div >
            </div>
<?php include 'comman/footer.php'; ?>