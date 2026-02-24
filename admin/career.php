<?php
// Enable error reporting for debugging (remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// session_start();
include 'common/db_connection.php';

// -----------------------
// Handle Delete
// -----------------------
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM jobs WHERE id=$id") or die("Delete Error: " . $conn->error);
    header("Location: career.php");
    exit;
}

// -----------------------
// Handle Insert
// -----------------------
if (isset($_POST['submit'])) {
    $job_no = $_POST['job_no'];
    $role_category = $_POST['role_category'];
    $company_industry = $_POST['company_industry'];
    $job_profile = $_POST['job_profile'];
    $education = $_POST['education'];
    $experience = $_POST['experience'];
    $salary_range = $_POST['salary_range'];
    $gender = $_POST['gender'];
    $job_location = $_POST['job_location'];
    $job_timing = $_POST['job_timing'];
    $facilities = $_POST['facilities'];
    $interview_type = $_POST['interview_type'];

    $sql = "INSERT INTO jobs 
        (job_no, role_category, company_industry, job_profile, education, experience, salary_range, gender, job_location, job_timing, facilities, interview_type, created_at)
        VALUES 
        ('$job_no', '$role_category', '$company_industry', '$job_profile', '$education', '$experience', '$salary_range', '$gender', '$job_location', '$job_timing', '$facilities', '$interview_type', NOW())";

    if (!$conn->query($sql)) {
        die("Insert Error: " . $conn->error);
    }

    header("Location: career.php");
    exit;
}

// -----------------------
// Handle Update
// -----------------------
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $job_no = $_POST['job_no'];
    $role_category = $_POST['role_category'];
    $company_industry = $_POST['company_industry'];
    $job_profile = $_POST['job_profile'];
    $education = $_POST['education'];
    $experience = $_POST['experience'];
    $salary_range = $_POST['salary_range'];
    $gender = $_POST['gender'];
    $job_location = $_POST['job_location'];
    $job_timing = $_POST['job_timing'];
    $facilities = $_POST['facilities'];
    $interview_type = $_POST['interview_type'];

    $sql = "UPDATE jobs SET
                job_no='$job_no',
                role_category='$role_category',
                company_industry='$company_industry',
                job_profile='$job_profile',
                education='$education',
                experience='$experience',
                salary_range='$salary_range',
                gender='$gender',
                job_location='$job_location',
                job_timing='$job_timing',
                facilities='$facilities',
                interview_type='$interview_type'
            WHERE id=$id";

    if (!$conn->query($sql)) {
        die("Update Error: " . $conn->error);
    }

    header("Location: career.php");
    exit;
}

// -----------------------
// Fetch all jobs
// -----------------------
$jobs = $conn->query("SELECT * FROM jobs ORDER BY created_at DESC") or die("Fetch Error: " . $conn->error);

// -----------------------
// Fetch job for edit
// -----------------------
$edit = null;
if (isset($_GET['edit_id'])) {
    $id = intval($_GET['edit_id']);
    $result = $conn->query("SELECT * FROM jobs WHERE id=$id");
    if ($result && $result->num_rows > 0) {
        $edit = $result->fetch_assoc();
    } else {
        $_SESSION['msg'] = "Job not found!";
        header("Location: career.php");
        exit;
    }
}

// -----------------------
// Include Header AFTER all redirects
// -----------------------
include 'comman/header.php';
?>

<div class="container title-card">
    <h2>Career / Jobs Management</h2>

    <!-- Add/Edit Job Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
                <div class="row g-3">
                    <div class="col-md-2">
                        <label>Job No</label>
                        <input type="text" name="job_no" class="form-control" required value="<?= $edit['job_no'] ?? '' ?>">
                    </div>
                    <div class="col-md-2">
                        <label>Role Category</label>
                        <select name="role_category" class="form-control" required>
                            <option value="">Select</option>
                            <option value="On Role" <?= isset($edit['role_category']) && $edit['role_category']=='On Role'?'selected':'' ?>>On Role</option>
                            <option value="Off Role" <?= isset($edit['role_category']) && $edit['role_category']=='Off Role'?'selected':'' ?>>Off Role</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>Company / Industry</label>
                        <input type="text" name="company_industry" class="form-control" required value="<?= $edit['company_industry'] ?? '' ?>">
                    </div>
                    <div class="col-md-4">
                        <label>Job Profile</label>
                        <input type="text" name="job_profile" class="form-control" required value="<?= $edit['job_profile'] ?? '' ?>">
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    <div class="col-md-3">
                        <label>Education</label>
                        <input type="text" name="education" class="form-control" required value="<?= $edit['education'] ?? '' ?>">
                    </div>
                    <div class="col-md-2">
                        <label>Experience</label>
                        <input type="text" name="experience" class="form-control" required value="<?= $edit['experience'] ?? '' ?>">
                    </div>
                    <div class="col-md-3">
                        <label>Salary Range</label>
                        <input type="text" name="salary_range" class="form-control" required value="<?= $edit['salary_range'] ?? '' ?>">
                    </div>
                    <div class="col-md-2">
                        <label>Gender</label>
                        <input type="text" name="gender" class="form-control" required value="<?= $edit['gender'] ?? '' ?>">
                    </div>
                    <div class="col-md-2">
                        <label>Job Location</label>
                        <input type="text" name="job_location" class="form-control" required value="<?= $edit['job_location'] ?? '' ?>">
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    <div class="col-md-2">
                        <label>Job Timing</label>
                        <input type="text" name="job_timing" class="form-control" required value="<?= $edit['job_timing'] ?? '' ?>">
                    </div>
                    <div class="col-md-5">
                        <label>Facilities</label>
                        <input type="text" name="facilities" class="form-control" required value="<?= $edit['facilities'] ?? '' ?>">
                    </div>
                    <div class="col-md-5">
                        <label>Interview Type</label>
                        <input type="text" name="interview_type" class="form-control" required value="<?= $edit['interview_type'] ?? '' ?>">
                    </div>
                </div>

                <div class="mt-3">
                    <?php if($edit): ?>
                        <button type="submit" name="update" class="btn btn-primary">Update Job</button>
                        <a href="career.php" class="btn btn-secondary">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="submit" class="btn btn-success">Add Job</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Jobs Table -->
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Job No</th>
                        <th>Role Category</th>
                        <th>Company / Industry</th>
                        <th>Job Profile</th>
                        <th>Education</th>
                        <th>Experience</th>
                        <th>Salary</th>
                        <th>Gender</th>
                        <th>Location</th>
                        <th>Timing</th>
                        <th>Facilities</th>
                        <th>Interview</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $jobs->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['job_no'] ?></td>
                            <td><?= $row['role_category'] ?></td>
                            <td><?= $row['company_industry'] ?></td>
                            <td><?= $row['job_profile'] ?></td>
                            <td><?= $row['education'] ?></td>
                            <td><?= $row['experience'] ?></td>
                            <td><?= $row['salary_range'] ?></td>
                            <td><?= $row['gender'] ?></td>
                            <td><?= $row['job_location'] ?></td>
                            <td><?= $row['job_timing'] ?></td>
                            <td><?= $row['facilities'] ?></td>
                            <td><?= $row['interview_type'] ?></td>
                            <td>
                                <a href="career.php?edit_id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="career.php?delete_id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this job?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'comman/footer.php'; ?>
