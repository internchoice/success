<?php 
include 'comman/header.php'; 
include 'admin/common/db_connection.php'; 
?>

<!-- Add Font Awesome for icons (if not already in header.php) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Custom CSS for sticky columns & header -->
<style>
    .table-responsive {
        position: relative;
        overflow-x: auto;
    }

    /* Sticky last column (Apply Now) */
    #jobsTable th:last-child,
    #jobsTable td:last-child {
        position: sticky;
        right: 0;
        background-color: white;
        z-index: 2;
        min-width: 140px; /* Enough space for button */
        box-shadow: -4px 0 10px -6px rgba(0,0,0,0.15);
    }

    #jobsTable thead th:last-child {
        z-index: 3;
        background-color: #0d6efd; /* Matches .table-primary or btn-primary */
        color: white;
    }

    /* Sticky header when scrolling vertically */
    .tableFixHead {
        max-height: 65vh; /* Adjust as needed — scroll starts after this height */
        overflow: auto;
    }

    .tableFixHead thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background-color: #0d6efd;
        color: white;
        border-bottom: 2px solid #dee2e6;
    }

    /* Optional: Hover effect on rows */
    tbody tr:hover {
        background-color: #f8f9fa;
    }
</style>

<!-- Page Header -->
<div class="container-fluid page-header py-5 mb-5" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url(assets/img/banner_1.jpeg) center center/cover no-repeat;">
    <div class="container py-5">
        <h1 class="display-3 text-white mb-3 animated slideInDown">Job Openings</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb text-uppercase">
                <li class="breadcrumb-item"><a class="text-white" href="index.php">Home</a></li>
                <li class="breadcrumb-item text-white active">Job Openings</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Job Listings Section -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 800px;">
            <h1 class="display-5">Latest Job Openings</h1>
            <hr class="w-25 mx-auto bg-primary">
            <p class="fs-5 text-muted">100% Free Service | No Registration Charges | Direct Interview Opportunities</p>
        </div>

        <!-- Filters -->
        <div class="row g-3 mb-4 justify-content-center">
            <div class="col-lg-3 col-md-6">
                <select class="form-select form-select-lg" id="filterLocation">
                    <option value="">All Locations</option>
                    <option>Sinnar</option>
                    <option>Nashik</option>
                    <option>Satpur</option>
                    <option>Ambad</option>
                    <option>Igatpuri</option>
                    <option>Pune</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-6">
                <select class="form-select form-select-lg" id="filterGender">
                    <option value="">All Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Any</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-6">
                <select class="form-select form-select-lg" id="filterWalkin">
                    <option value="">All Interview Types</option>
                    <option>Walk In Interview</option>
                    <option>Online Interview</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-6">
                <input type="number" class="form-control form-control-lg" placeholder="Min Exp (Years)" id="filterMinExp">
            </div>
            <div class="col-lg-2 col-md-6">
                <input type="number" class="form-control form-control-lg" placeholder="Max Exp (Years)" id="filterMaxExp">
            </div>
            <div class="col-lg-1 col-md-6">
                <button class="btn btn-primary btn-lg w-100" onclick="applyFilters()">Filter</button>
            </div>
        </div>

        <!-- Jobs Table -->
        <div class="table-responsive tableFixHead">
            <table class="table table-bordered table-hover align-middle" id="jobsTable">
                <thead class="table-primary text-center">
                    <tr>
                        <th>Job No</th>
                        <th>Role Category</th>
                        <th>Company / Industry</th>
                        <th>Job Profile</th>
                        <th>Education</th>
                        <th>Experience</th>
                        <th>Salary Range</th>
                        <th>Gender</th>
                        <th>Job Location</th>
                        <th>Job Timing</th>
                        <th>Facilities</th>
                        <th>Interview Type</th>
                        <th>Apply</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $jobs = $conn->query("SELECT * FROM jobs ORDER BY created_at DESC");
                    while($job = $jobs->fetch_assoc()):
                    ?>
                    <tr>
                        <td class="text-center fw-bold"><?= htmlspecialchars($job['job_no']) ?></td>
                        <td><?= htmlspecialchars($job['role_category']) ?></td>
                        <td><?= htmlspecialchars($job['company_industry']) ?></td>
                        <td><?= htmlspecialchars($job['job_profile']) ?></td>
                        <td><?= htmlspecialchars($job['education']) ?></td>
                        <td><?= htmlspecialchars($job['experience']) ?></td>
                        <td><?= htmlspecialchars($job['salary_range']) ?></td>
                        <td><?= htmlspecialchars($job['gender']) ?></td>
                        <td><?= htmlspecialchars($job['job_location']) ?></td>
                        <td><?= htmlspecialchars($job['job_timing']) ?></td>
                        <td><?= htmlspecialchars($job['facilities']) ?></td>
                        <td><?= htmlspecialchars($job['interview_type']) ?></td>
                        <td>
                            <a href="apply_job.php?job_id=<?= urlencode($job['id']) ?>" 
                               class="btn btn-primary btn-sm px-3">
                                <i class="fas fa-paper-plane me-1"></i> Apply Now
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- No Jobs Message -->
        <div class="text-center py-5 d-none" id="noJobsFound">
            <h3 class="text-muted">No jobs found matching your criteria.</h3>
            <p>Try adjusting filters or check back later!</p>
        </div>
    </div>
</div>

<!-- Candidate CTA -->
<div class="container-fluid bg-primary text-white py-5 text-center">
    <div class="container">
        <h1 class="display-5 mb-4">Can't Find Suitable Job?</h1>
        <p class="fs-4 mb-4">Upload your resume – We will contact you when matching job comes!</p>
        <a href="https://wa.me/918600463218?text=Hi,%20I%20want%20to%20register%20for%20job%20updates" 
           class="btn btn-light btn-lg py-3 px-5 rounded-pill">
            Register with Us (Free)
        </a>
    </div>
</div>

<!-- Filter Script (unchanged, but improved exp parsing) -->
<script>
function applyFilters() {
    const table = document.getElementById("jobsTable");
    const tr = table.getElementsByTagName("tr");
    const location = document.getElementById("filterLocation").value.toLowerCase().trim();
    const gender = document.getElementById("filterGender").value.toLowerCase().trim();
    const walkin = document.getElementById("filterWalkin").value.toLowerCase().trim();
    const minExp = parseInt(document.getElementById("filterMinExp").value) || 0;
    const maxExp = parseInt(document.getElementById("filterMaxExp").value) || 999;

    let found = false;

    for (let i = 1; i < tr.length; i++) {
        const td = tr[i].getElementsByTagName("td");
        if (td.length < 13) continue;

        const tdLocation = td[8].textContent.toLowerCase().trim();
        const tdGender   = td[7].textContent.toLowerCase().trim();
        const tdWalkin   = td[11].textContent.toLowerCase().trim();
        const expText    = td[5].textContent.trim();

        // Better experience range parsing (handles "0-2", "Fresher", "2+ years", etc.)
        let expMin = 0, expMax = 999;
        const numbers = expText.match(/\d+/g);
        if (numbers) {
            expMin = parseInt(numbers[0]);
            expMax = numbers[1] ? parseInt(numbers[1]) : expMin + 5; // fallback
        } else if (expText.toLowerCase().includes('fresher')) {
            expMin = 0; expMax = 0;
        }

        let show = true;
        if (location && !tdLocation.includes(location)) show = false;
        if (gender && !tdGender.includes(gender)) show = false;
        if (walkin && !tdWalkin.includes(walkin)) show = false;
        if (minExp > expMax || maxExp < expMin) show = false;

        tr[i].style.display = show ? "" : "none";
        if (show) found = true;
    }

    document.getElementById("noJobsFound").classList.toggle("d-none", found);
}
</script>

<?php include 'comman/footer.php'; ?>