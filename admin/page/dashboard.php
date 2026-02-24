<?php
session_start();
include 'comman/header.php';
include "common/db_connection.php";
?>



<?php

// Current date variables
$today = date("Y-m-d");
$month = date("Y-m");
$year = date("Y");

// Get Income & Expense
$daily_income   = $conn->query("SELECT SUM(amount) as total FROM income WHERE DATE(datetime) = '$today'")->fetch_assoc()['total'] ?? 0;
$monthly_income = $conn->query("SELECT SUM(amount) as total FROM income WHERE DATE_FORMAT(datetime, '%Y-%m') = '$month'")->fetch_assoc()['total'] ?? 0;
$yearly_income  = $conn->query("SELECT SUM(amount) as total FROM income WHERE YEAR(datetime) = '$year'")->fetch_assoc()['total'] ?? 0;
$yearly_expense = $conn->query("SELECT SUM(amount) as total FROM expense WHERE YEAR(datetime) = '$year'")->fetch_assoc()['total'] ?? 0;

// Net Profit
$net_profit = $yearly_income - $yearly_expense;
?>

<?php
$today = date('Y-m-d');

// To-Do Data
$todo_query = $conn->query("SELECT * FROM schedule WHERE date = '$today' AND type = 'todo'");
while ($row = $todo_query->fetch_assoc()) {
	echo "<div class='mb-2'><strong>{$row['title']}</strong><br><small>{$row['description']}</small></div>";
}
?>
<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content ">
		<div class="row g-4 row-cols-1 row-cols-lg-2 row-cols-xl-4 mb-4">
			<div class="col">
				<div class="card radius-10 border-start border-0 border-3 border-info h-100 shadow-sm">
					<div class="card-body">
						<div class="d-flex align-items-center">
							<div>
								<p class="mb-1 text-secondary small">Daily Income</p>
								<h4 class="mb-2">₹<?= number_format($daily_income, 2) ?></h4>
							</div>
							<div class="widgets-icons bg-light-info text-info ms-auto fs-3 rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
								<i class='bx bxs-calendar'></i>
							</div>
						</div>
						<div class="text-end mt-2">
							<button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addDailyIncomeModal">
								<i class='bx bxs-plus-circle'></i> Add Income
							</button>
						</div>
					</div>
				</div>
			</div>
			<div class="col">
				<div class="card radius-10 border-start border-0 border-3 border-success h-100 shadow-sm">
					<div class="card-body">
						<div class="d-flex align-items-center">
							<div>
								<p class="mb-1 text-secondary small">Monthly Income</p>
								<h4 class="mb-2">₹<?= number_format($monthly_income, 2) ?></h4>
							</div>
							<div class="widgets-icons bg-light-success text-success ms-auto fs-3 rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
								<i class='bx bxs-calendar'></i>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col">
				<div class="card radius-10 border-start border-0 border-3 border-primary h-100 shadow-sm">
					<div class="card-body">
						<div class="d-flex align-items-center">
							<div>
								<p class="mb-1 text-secondary small">Yearly Income</p>
								<h4 class="mb-2">₹<?= number_format($yearly_income, 2) ?></h4>
							</div>
							<div class="widgets-icons bg-light-primary text-primary ms-auto fs-3 rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
								<i class='bx bxs-bar-chart-square'></i>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col">
				<div class="card radius-10 border-start border-0 border-3 border-danger h-100 shadow-sm">
					<div class="card-body">
						<div class="d-flex align-items-center">
							<div>
								<p class="mb-1 text-secondary small">Yearly Expense</p>
								<h4 class="mb-2">₹<?= number_format($yearly_expense, 2) ?></h4>
							</div>
							<div class="widgets-icons bg-light-danger text-danger ms-auto fs-3 rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
								<i class='bx bxs-wallet-alt'></i>
							</div>
						</div>
						<div class="text-end mt-2">
							<button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
								<i class='bx bxs-plus-circle'></i> Add Expense
							</button>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!--end row-->

		<div class="row g-4 mb-4">
			<div class="col-xl-6">
				<!-- Chart Container -->
				<div class="card radius-10 h-100 shadow-sm">
					<div class="card-body">
						<div class="d-flex justify-content-between align-items-center mb-3">
							<h5 class="mb-0">Income vs Expense Overview</h5>
							<span class="badge bg-success fs-6 px-3 py-2">
								Net Profit: ₹<?= number_format($net_profit, 2) ?>
							</span>
						</div>
						<div id="incomeExpenseChart"></div>
					</div>
				</div>
			</div>
			<div class="col-xl-6">
				<!-- Calendar + Actions -->
				<div class="card radius-10 h-100 shadow-sm">
					<div class="card-header bg-white border-bottom-0 pb-0">
						<h5 class="mb-1">Schedule Calendar</h5>
						<p class="mb-0 text-secondary small"><i class='bx bxs-calendar'></i> Plan your tasks & meetings</p>
					</div>
					<div class="card-body pt-2">
						<div id="calendar"></div>
					</div>
				</div>
			</div>
		</div>
		<!--end row-->

		<div class="row g-4">
			<!-- Today's To-Do -->
			<div class="col-md-6">
				<div class="card radius-10 h-100 shadow-sm">
					<div class="card-body">
						<div class="d-flex align-items-center mb-3">
							<div class="flex-grow-1">
								<h6 class="mb-0">Today's To-Do</h6>
							</div>
							<div class="text-end"><small class="text-secondary">Status Tracking</small></div>
						</div>
						<div class="table-responsive">
							<table class="table table-sm table-hover align-middle mb-0">
								<thead class="table-light">
									<tr>
										<th>Title</th>
										<th>Description</th>
										<th>Time</th>
										<th>Status</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$todo_query = $conn->query("SELECT * FROM schedule WHERE date = CURDATE() AND type = 'todo'");
									while ($row = $todo_query->fetch_assoc()) {
										$statusClass = [
											'Pending' => 'bg-warning text-dark',
											'In Progress' => 'bg-info text-dark',
											'Completed' => 'bg-success'
										][$row['status']] ?? 'bg-secondary';

										echo "<tr>
											<td>{$row['title']}</td>
											<td>{$row['description']}</td>
											<td>" . date('h:i A', strtotime($row['time'])) . "</td>
											<td><span class='badge rounded-pill {$statusClass} w-100'>{$row['status']}</span></td>
											<td>
												<div class='d-flex gap-2'>";
										echo "<button class='btn btn-sm btn-warning edit-btn' 
												data-id='{$row['id']}' 
												data-title='{$row['title']}' 
												data-description='{$row['description']}' 
												data-time='{$row['time']}' 
												data-status='{$row['status']}'>Edit</button>";
										if ($row['status'] != 'Completed') {
											echo "<button class='btn btn-sm btn-success confirm-btn' data-id='{$row['id']}'>Confirm</button>";
										} else {
											echo "<span class='text-success'>✓ Done</span>";
										}
										echo "</div></td>
										</tr>";
									}
									?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
			<!-- Today's Meetings -->
			<div class="col-md-6">
				<div class="card radius-10 h-100 shadow-sm">
					<div class="card-body">
						<div class="d-flex align-items-center mb-3">
							<div class="flex-grow-1">
								<h6 class="mb-0">Today's Meetings</h6>
							</div>
							<div class="text-end"><small class="text-secondary">Status Tracking</small></div>
						</div>
						<div class="table-responsive">
							<table class="table table-sm table-hover align-middle mb-0">
								<thead class="table-light">
									<tr>
										<th>Title</th>
										<th>Description</th>
										<th>Time</th>
										<th>Status</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$meeting_query = $conn->query("SELECT * FROM schedule WHERE date = CURDATE() AND type = 'meeting'");
									while ($row = $meeting_query->fetch_assoc()) {
										$statusClass = [
											'Pending' => 'bg-warning text-dark',
											'In Progress' => 'bg-info text-dark',
											'Completed' => 'bg-success'
										][$row['status']] ?? 'bg-secondary';

										echo "<tr>
											<td>{$row['title']}</td>
											<td>{$row['description']}</td>
											<td>" . date('h:i A', strtotime($row['time'])) . "</td>
											<td><span class='badge rounded-pill {$statusClass} w-100'>{$row['status']}</span></td>
											<td>
												<div class='d-flex gap-2'>";
										echo "<button class='btn btn-sm btn-warning edit-btn' 
												data-id='{$row['id']}' 
												data-title='{$row['title']}' 
												data-description='{$row['description']}' 
												data-time='{$row['time']}' 
												data-status='{$row['status']}'>Edit</button>";
										if ($row['status'] != 'Completed') {
											echo "<button class='btn btn-sm btn-success confirm-btn' data-id='{$row['id']}'>Confirm</button>";
										} else {
											echo "<span class='text-success'>✓ Done</span>";
										}
										echo "</div></td>
										</tr>";
									}
									?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!--end row-->

		<!-- Scripts -->
		<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
		<script>
			var options = {
				chart: {
					type: 'bar',
					height: 400,
					toolbar: { show: false },
					background: 'transparent'
				},
				series: [{
					name: 'Amount (₹)',
					data: [
						<?= $daily_income ?>,
						<?= $monthly_income ?>,
						<?= $yearly_income ?>,
						<?= $yearly_expense ?>,
						<?= $net_profit ?>
					]
				}],
				plotOptions: {
					bar: {
						horizontal: false,
						columnWidth: '50%',
						endingShape: 'rounded',
						borderRadius: 8,
						dataLabels: { position: 'top' }
					}
				},
				dataLabels: {
					enabled: true,
					formatter: function(val) {
						return "₹" + val.toLocaleString();
					},
					offsetY: -20,
					style: { fontSize: '13px', colors: ["#304758"] }
				},
				xaxis: {
					categories: [
						'Daily Income',
						'Monthly Income',
						'Yearly Income',
						'Yearly Expense',
						'Net Profit'
					],
					labels: { style: { fontSize: '13px', fontWeight: 600 } }
				},
				yaxis: {
					labels: {
						formatter: function(val) {
							return "₹" + val.toLocaleString();
						}
					}
				},
				tooltip: {
					y: {
						formatter: function(val) {
							return "₹" + val.toLocaleString();
						}
					}
				},
				colors: [
					'#1E90FF', // blue
					'#28a745', // green
					'#17a2b8', // cyan
					'#dc3545', // red
					'#ffc107' // yellow
				],
				fill: {
					type: 'gradient',
					gradient: {
						shade: 'light',
						type: "vertical",
						shadeIntensity: 0.5,
						gradientToColors: undefined,
						inverseColors: false,
						opacityFrom: 0.9,
						opacityTo: 0.6,
						stops: [0, 100]
					}
				},
				grid: { borderColor: '#f1f1f1', strokeDashArray: 4 }
			};
			var chart = new ApexCharts(document.querySelector("#incomeExpenseChart"), options);
			chart.render();
		</script>
		<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
		<script>
			$(document).on("click", ".edit-btn", function() {
				$("#edit-id").val($(this).data("id"));
				$("#edit-title").val($(this).data("title"));
				$("#edit-description").val($(this).data("description"));
				$("#edit-time").val($(this).data("time"));
				$("#edit-status").val($(this).data("status"));
				new bootstrap.Modal(document.getElementById('editModal')).show();
			});

			$("#editForm").on("submit", function(e) {
				e.preventDefault();
				$.post("update_schedule.php", $(this).serialize(), function(response) {
					if (response.success) {
						location.reload();
					} else {
						alert("Error: " + response.error);
					}
				}, "json");
			});

			$(document).on("click", ".confirm-btn", function() {
				let id = $(this).data("id");
				$.post("mark_completed.php", { id: id }, function(response) {
					if (response.success) {
						location.reload();
					} else {
						alert("Error: " + response.error);
					}
				}, "json");
			});
		</script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
		<script>
			$(document).on("click", ".edit-btn", function() {
				$("#edit-id").val($(this).data("id"));
				$("#edit-title").val($(this).data("title"));
				$("#edit-description").val($(this).data("description"));
				$("#edit-time").val($(this).data("time"));
				$("#edit-status").val($(this).data("status"));
				new bootstrap.Modal(document.getElementById('editModal')).show();
			});

			$("#editForm").on("submit", function(e) {
				e.preventDefault();
				$.post("update_schedule.php", $(this).serialize(), function(response) {
					if (response.success) {
						location.reload();
					} else {
						alert("Error: " + response.error);
					}
				}, "json");
			});

			$(document).on("click", ".confirm-btn", function() {
				let id = $(this).data("id");
				$.post("mark_completed.php", {
					id: id
				}, function(response) {
					if (response.success) {
						location.reload();
					} else {
						alert("Error: " + response.error);
					}
				}, "json");
			});
		</script>



		
	</div>
</div>
<!--end page wrapper -->

<!-- Modal for Adding Daily Income -->
<div class="modal fade" id="addDailyIncomeModal" tabindex="-1" aria-labelledby="addDailyIncomeModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<form method="post" action="add_income.php">
			<div class="modal-content">
				<div class="modal-header bg-success text-white">
					<h5 class="modal-title">Add Daily Income</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="mb-3">
						<label>Patient Name</label>
						<input type="text" name="patient_name" class="form-control" required>
					</div>
					<div class="mb-3">
						<label>Amount</label>
						<input type="number" name="amount" class="form-control" required>
					</div>
					<div class="mb-3">
						<label>Date & Time</label>
						<input type="datetime-local" name="datetime" class="form-control" required>
					</div>
				</div>
				<div class="modal-footer">
					<button type="submit" name="save_income" class="btn btn-success">Save</button>
				</div>
			</div>
		</form>
	</div>
</div>


<!-- Modal for Adding Expense -->
<div class="modal fade" id="addExpenseModal" tabindex="-1" aria-labelledby="addExpenseModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<form method="post" action="add_expense.php">
			<div class="modal-content">
				<div class="modal-header bg-danger text-white">
					<h5 class="modal-title">Add Expense</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="mb-3">
						<label>Expense Name</label>
						<input type="text" name="expense_name" class="form-control" required>
					</div>
					<div class="mb-3">
						<label>Amount</label>
						<input type="number" name="amount" class="form-control" required>
					</div>
					<div class="mb-3">
						<label>Date & Time</label>
						<input type="datetime-local" name="datetime" class="form-control" required>
					</div>
				</div>
				<div class="modal-footer">
					<button type="submit" name="save_expense" class="btn btn-danger">Save</button>
				</div>
			</div>
		</form>
	</div>
</div>

<div class="modal fade" id="scheduleModal" tabindex="-1">
	<div class="modal-dialog">
		<form id="scheduleForm" method="POST" action="save_schedule.php" class="modal-content">
			<div class="modal-header bg-info text-white">
				<h5 class="modal-title">Add Task or Meeting</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
				<input type="hidden" name="date" id="event-date">


				<div class="row">


					<div class=" col-md-6 mb-3">
						<label>Type:</label>
						<select name="type" class="form-select" required>
							<option value="todo">To-Do</option>
							<option value="meeting">Meeting</option>
						</select>
					</div>
					<div class=" col-md-6  mb-3">
						<label>Time:</label>
						<input type="time" name="time" class="form-control" required>
					</div>
				</div>
				<div class="mb-3">
					<label>Title:</label>
					<input type="text" name="title" class="form-control" required>
				</div>

				<div class="mb-3">
					<label>Description:</label>
					<textarea name="description" class="form-control" required></textarea>
				</div>


			</div>
			<div class="modal-footer bg-light">
				<button class="btn btn-success" type="submit">Save</button>
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
			</div>
		</form>
	</div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<form id="editForm">
				<div class="modal-header bg-warning">
					<h5 class="modal-title">Edit Schedule</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
				</div>
				<div class="modal-body">
					<input type="hidden" name="id" id="edit-id">
					<div class="mb-3">
						<label>Title</label>
						<input type="text" name="title" id="edit-title" class="form-control" required>
					</div>
					<div class="mb-3">
						<label>Description</label>
						<textarea name="description" id="edit-description" class="form-control" required></textarea>
					</div>
					<div class="mb-3">
						<label>Time</label>
						<input type="time" name="time" id="edit-time" class="form-control" required>
					</div>
					<div class="mb-3">
						<label>Status</label>
						<select name="status" id="edit-status" class="form-control">
							<option>Pending</option>
							<option>In Progress</option>
							<option>Completed</option>
						</select>
					</div>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary">Update</button>
				</div>
			</form>
		</div>
	</div>
</div>



<?php include 'comman/footer.php'; ?>