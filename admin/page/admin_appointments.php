<?php 
session_start();

include 'comman/header.php'; ?>
<?php
include "common/db_connection.php";


$result = $conn->query("SELECT * FROM appointments ORDER BY created_at DESC");
?>
<div class="page-wrapper">
    <div class="page-content">

        <div class="card">
            <div class="card-body">
                 <h4 class="card-header mb-2">Manage Appointments</h4>
             

                <!-- Appointments Table -->
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Sr.No</th>
                            <th>Patient Name</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Doctor Name</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['name'] ?></td>
                                <td><?= $row['email'] ?></td>
                                <td><?= $row['phone'] ?></td>
                                <td><?= $row['date'] ?></td>
                                <td><?= $row['message'] ?></td>
                             
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<?php include 'comman/footer.php'; ?>
