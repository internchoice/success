<?php
session_start();
include "comman/header.php";
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card text-center shadow-sm">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Thank You!</h4>
                </div>
                <div class="card-body">
                    <!-- Founder Message -->
                    <div class="mb-3 p-3 bg-light rounded">
                        <p class="mb-0 fst-italic">
                            "At Success HR, your feedback is invaluable. We constantly strive to improve, and your thoughts guide us forward." <br>
                            <strong>- Ganesh Avhad, Founder & CEO</strong>
                        </p>
                    </div>

                    <p class="lead">We have received your feedback successfully.</p>
                    <p class="mb-4">As the next step, please continue to fill out this form:</p>
                    <a href="https://forms.gle/2aTDpMVgEYXv7nfz5" target="_blank" class="btn btn-primary btn-lg">
                        Continue to Google Form
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include "comman/footer.php";
?>
