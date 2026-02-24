<?php
session_start();

include 'comman/header.php'; ?>

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<?php
				include "common/db_connection.php";

		if (isset($_POST['update'])) {
			$heading = $_POST['heading'];
			$subheading = $_POST['subheading'];
			$button_text = $_POST['button_text'];
			$button_link = $_POST['button_link'];
			$id = $_POST['id'];

			if ($_FILES['image']['name'] != '') {
				$image_path = "../assets/images/" . basename($_FILES['image']['name']);
				move_uploaded_file($_FILES['image']['tmp_name'], $image_path);

				$sql = "UPDATE hero_section SET 
				  heading='$heading', 
				  subheading='$subheading', 
				  button_text='$button_text', 
				  button_link='$button_link', 
				  image_path='$image_path'
				WHERE id=$id";
			} else {
				$sql = "UPDATE hero_section SET 
				  heading='$heading', 
				  subheading='$subheading', 
				  button_text='$button_text', 
				  button_link='$button_link'
				WHERE id=$id";
			}

			$conn->query($sql);
			echo "<script>alert('Updated successfully!');window.location.href='hero.php';</script>";
		}

		$result = $conn->query("SELECT * FROM hero_section ORDER BY id DESC LIMIT 1");
		$data = $result->fetch_assoc();
		?>

		<div class="card">
			<div class="card-body">
				<h4 class="card-header">Edit Hero Section</h4>

				<form method="post" enctype="multipart/form-data" action="hero.php">
					<input type="hidden" name="id" value="<?= $data['id'] ?>">

					<div class="row mb-3">
						<div class="col-md-6">
							<label for="heading" class="form-label">Heading:</label>
							<textarea name="heading" id="heading" class="form-control" rows="2"><?= $data['heading'] ?></textarea>
						</div>

						<div class="col-md-6">
							<label for="subheading" class="form-label">Subheading:</label>
							<textarea name="subheading" id="subheading" class="form-control" rows="2"><?= $data['subheading'] ?></textarea>
						</div>
					</div>

					<div class="row mb-3">
						<div class="col-md-6">
							<label for="button_text" class="form-label">Button Text:</label>
							<input type="text" name="button_text" id="button_text" class="form-control" value="<?= $data['button_text'] ?>">
						</div>

						<div class="col-md-6">
							<label for="button_link" class="form-label">Button Link:</label>
							<input type="text" name="button_link" id="button_link" class="form-control" value="<?= $data['button_link'] ?>">
						</div>
					</div>

					<div class="row mb-3">
						<!-- File Input Column -->
						<div class="col-md-6">
							<label for="image" class="form-label">Background Image:</label>
							<input type="file" name="image" id="image" class="form-control">
						</div>

						<!-- Image Preview Column -->
						<div class="col-md-6">
							<?php if (!empty($data['image_path'])): ?>
								<label class="form-label d-block">&nbsp;</label> <!-- spacing alignment -->
								<img src="../<?= $data['image_path'] ?>" alt="Current Image" class="img-fluid mt-1 border" style="max-width: 80%; max-height: 100px;">
							<?php endif; ?>
						</div>
					</div>

					<div class="text-end card-footer">

						<button type="submit" name="update" class="btn btn-primary">Update</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
<!--end page wrapper -->
<?php include 'comman/footer.php'; ?>