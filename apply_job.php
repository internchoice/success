<?php 
include 'comman/header.php'; 
include 'admin/common/db_connection.php';

// Get job ID from URL (use 'id' or 'job_no' depending on what you pass)
$job_id = isset($_GET['job_id']) ? $_GET['job_id'] : '';
// OR: $job_no = isset($_GET['job_no']) ? $_GET['job_no'] : '';

if (empty($job_id)) {
    echo '<div class="container py-5"><h2 class="text-danger">Invalid Job Request</h2></div>';
    include 'comman/footer.php';
    exit;
}

// Fetch job details - adjust column names if needed
$stmt = $conn->prepare("SELECT * FROM jobs WHERE id = ?"); // OR WHERE job_no = ?
$stmt->bind_param("s", $job_id); // "i" if integer id, "s" if string
$stmt->execute();
$result = $stmt->get_result();
$job = $result->fetch_assoc();

if (!$job) {
    echo '<div class="container py-5"><h2 class="text-danger">Job not found</h2></div>';
    include 'comman/footer.php';
    exit;
}
?>

<!-- Page Header / Banner -->
<div class="container-fluid page-header py-5 mb-5" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url(assets/img/banner_1.jpeg) center center/cover no-repeat;">
    <div class="container py-5 text-center">
        <h1 class="display-4 text-white mb-3 animated slideInDown">Apply for <?= htmlspecialchars($job['job_profile']) ?></h1>
        <p class="lead text-white">Join our team – Simple & Fast Application Process</p>
    </div>
</div>

<!-- Main Content -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <!-- Job Summary Card -->
            <div class="card shadow-lg border-0 mb-5">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Job Details</h3>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <h5><i class="fas fa-briefcase me-2"></i>Job Profile</h5>
                            <p class="fs-5"><?= htmlspecialchars($job['job_profile']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="fas fa-building me-2"></i>Company / Industry</h5>
                            <p class="fs-5"><?= htmlspecialchars($job['company_industry']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="fas fa-map-marker-alt me-2"></i>Location</h5>
                            <p class="fs-5"><?= htmlspecialchars($job['job_location']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="fas fa-money-bill-wave me-2"></i>Salary Range</h5>
                            <p class="fs-5"><?= htmlspecialchars($job['salary_range']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="fas fa-graduation-cap me-2"></i>Education</h5>
                            <p class="fs-5"><?= htmlspecialchars($job['education']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="fas fa-clock me-2"></i>Experience</h5>
                            <p class="fs-5"><?= htmlspecialchars($job['experience']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="fas fa-user me-2"></i>Gender</h5>
                            <p class="fs-5"><?= htmlspecialchars($job['gender']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="fas fa-calendar-alt me-2"></i>Interview Type</h5>
                            <p class="fs-5"><?= htmlspecialchars($job['interview_type']) ?></p>
                        </div>
                    </div>

                    <?php if (!empty($job['facilities'])): ?>
                    <hr>
                    <h5><i class="fas fa-hand-holding-usd me-2"></i>Facilities / Perks</h5>
                    <p><?= nl2br(htmlspecialchars($job['facilities'])) ?></p>
                    <?php endif; ?>

                    <?php if (!empty($job['job_timing'])): ?>
                    <hr>
                    <h5><i class="fas fa-business-time me-2"></i>Job Timing</h5>
                    <p><?= htmlspecialchars($job['job_timing']) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Application Form -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-success text-white">
                    <h3 class="mb-0">Apply Now</h3>
                </div>
                <div class="card-body">
                    <form action="https://wa.me/918600463218" method="get" target="_blank">
                        <input type="hidden" name="text" value="Application for Job: <?= htmlspecialchars($job['job_no']) ?> - <?= htmlspecialchars($job['job_profile']) ?>%0A%0AFull Name: [Your Name]%0APhone: [Your Phone]%0AEmail: [Your Email]%0AExperience: [Your Experience]%0ACurrent Location: [Your Location]%0AMessage: I am interested and available for interview.">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg" placeholder="Enter your full name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control form-control-lg" placeholder="Enter your phone number" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email Address</label>
                                <input type="email" class="form-control form-control-lg" placeholder="Enter your email">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Experience (Years)</label>
                                <input type="number" class="form-control form-control-lg" placeholder="e.g. 2.5">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Current Location / City</label>
                                <input type="text" class="form-control form-control-lg" placeholder="e.g. Nashik, Igatpuri">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Message / Additional Info</label>
                                <textarea class="form-control form-control-lg" rows="4" placeholder="Tell us something about yourself or why you're suitable..."></textarea>
                            </div>
                            <!-- Optional: Resume upload (needs server-side handling) -->
                            <!-- <div class="col-12">
                                <label class="form-label fw-bold">Upload Resume (PDF/DOC)</label>
                                <input type="file" class="form-control form-control-lg" accept=".pdf,.doc,.docx">
                            </div> -->
                        </div>

                        <div class="text-center mt-5">
                            <button type="submit" class="btn btn-success btn-lg px-5 py-3 rounded-pill">
                                <i class="fab fa-whatsapp me-2"></i> Send Application on WhatsApp
                            </button>
                        </div>
                        <p class="text-center mt-3 text-muted small">You will be redirected to WhatsApp to review & send your details</p>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'comman/footer.php'; ?>