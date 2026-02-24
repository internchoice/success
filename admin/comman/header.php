<?php
session_start(); ?>
<!doctype html>
<html lang="en">


<!-- Mirrored from codervent.com/syndron/demo/horizontal/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 17 Jul 2025 05:57:56 GMT -->

<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="assets/images/favicon-32x32.png" type="image/png" />
	<!--plugins-->
	<link href="assets/plugins/vectormap/jquery-jvectormap-2.0.2.css" rel="stylesheet" />
	<link href="assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
	<link href="assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
	<link href="assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
	<link href="assets/plugins/datatable/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
	<!-- loader-->
	<link href="assets/css/pace.min.css" rel="stylesheet" />
	<script src="assets/js/pace.min.js"></script>
	<!-- Bootstrap CSS -->
	<link href="assets/css/bootstrap.min.css" rel="stylesheet">
	<link href="assets/css/bootstrap-extended.css" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&amp;display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">


	<link href="assets/css/app.css" rel="stylesheet">
	<link href="assets/css/icons.css" rel="stylesheet">
	<!-- Theme Style CSS -->
	<link rel="stylesheet" href="assets/css/dark-theme.css" />
	<link rel="stylesheet" href="assets/css/semi-dark.css" />
	<link rel="stylesheet" href="assets/css/header-colors.css" />
	<title>Success - Dashboard </title>
	<style>
		.custom-alert {
			position: fixed;
			top: 150px;
			right: 30px;
			z-index: 9999;
			min-width: 250px;
			text-align: center;
			padding: 12px 20px;
			border-radius: 5px;
			box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
		}
	</style>

</head>

<body>
	<!--wrapper-->
	<div class="wrapper">
		<!--start header wrapper-->
		<div class="header-wrapper">
			<!--start header -->
			<header>
				<div class="topbar d-flex align-items-center">
					<nav class="navbar navbar-expand gap-3">
						<div class="topbar-logo-header d-none d-lg-flex">
							<div class="">
								<img src="assets/images/favicon-32x32.png" class="logo-icon" style="width: 100px;"
									alt="logo icon">
							</div>
							<!-- <div class="">
								<h4 class="logo-text">Success</h4>
							</div> -->
						</div>
						<div class="mobile-toggle-menu d-block d-lg-none" data-bs-toggle="offcanvas"
							data-bs-target="#offcanvasNavbar"><i class='bx bx-menu'></i></div>
						<!-- <div class="search-bar d-lg-block d-none" data-bs-toggle="modal" data-bs-target="#SearchModal">
							<a href="avascript:;" class="btn d-flex align-items-center"><i class="bx bx-search"></i>Search</a>
						</div> -->
						<div class="top-menu ms-auto">
							<ul class="navbar-nav align-items-center gap-1">
								<li class="nav-item mobile-search-icon d-flex d-lg-none" data-bs-toggle="modal"
									data-bs-target="#SearchModal">
									<a class="nav-link" href="avascript:;"><i class='bx bx-search'></i>
									</a>
								</li>

								<li class="nav-item dropdown dropdown-app">
									<a class="nav-link dropdown-toggle dropdown-toggle-nocaret"
										data-bs-toggle="dropdown" href="javascript:;"><i class='bx bx-grid-alt'></i></a>
									<div class="dropdown-menu dropdown-menu-end p-0">
										<div class="app-container p-2 my-2">
											<div class="row gx-0 gy-2 row-cols-3 justify-content-center p-2">
												<div class="col">
													<a href="javascript:;">
														<div class="app-box text-center">
															<div class="app-icon">
																<img src="assets/images/app/slack.png" width="30"
																	alt="">
															</div>
															<div class="app-name">
																<p class="mb-0 mt-1">Slack</p>
															</div>
														</div>
													</a>
												</div>
												<div class="col">
													<a href="javascript:;">
														<div class="app-box text-center">
															<div class="app-icon">
																<img src="assets/images/app/behance.png" width="30"
																	alt="">
															</div>
															<div class="app-name">
																<p class="mb-0 mt-1">Behance</p>
															</div>
														</div>
													</a>
												</div>
												<div class="col">
													<a href="javascript:;">
														<div class="app-box text-center">
															<div class="app-icon">
																<img src="assets/images/app/google-drive.png" width="30"
																	alt="">
															</div>
															<div class="app-name">
																<p class="mb-0 mt-1">Dribble</p>
															</div>
														</div>
													</a>
												</div>
												<div class="col">
													<a href="javascript:;">
														<div class="app-box text-center">
															<div class="app-icon">
																<img src="assets/images/app/outlook.png" width="30"
																	alt="">
															</div>
															<div class="app-name">
																<p class="mb-0 mt-1">Outlook</p>
															</div>
														</div>
													</a>
												</div>
												<div class="col">
													<a href="javascript:;">
														<div class="app-box text-center">
															<div class="app-icon">
																<img src="assets/images/app/github.png" width="30"
																	alt="">
															</div>
															<div class="app-name">
																<p class="mb-0 mt-1">GitHub</p>
															</div>
														</div>
													</a>
												</div>
												<div class="col">
													<a href="javascript:;">
														<div class="app-box text-center">
															<div class="app-icon">
																<img src="assets/images/app/stack-overflow.png"
																	width="30" alt="">
															</div>
															<div class="app-name">
																<p class="mb-0 mt-1">Stack</p>
															</div>
														</div>
													</a>
												</div>
												<div class="col">
													<a href="javascript:;">
														<div class="app-box text-center">
															<div class="app-icon">
																<img src="assets/images/app/figma.png" width="30"
																	alt="">
															</div>
															<div class="app-name">
																<p class="mb-0 mt-1">Stack</p>
															</div>
														</div>
													</a>
												</div>
												<div class="col">
													<a href="javascript:;">
														<div class="app-box text-center">
															<div class="app-icon">
																<img src="assets/images/app/twitter.png" width="30"
																	alt="">
															</div>
															<div class="app-name">
																<p class="mb-0 mt-1">Twitter</p>
															</div>
														</div>
													</a>
												</div>
												<div class="col">
													<a href="javascript:;">
														<div class="app-box text-center">
															<div class="app-icon">
																<img src="assets/images/app/google-calendar.png"
																	width="30" alt="">
															</div>
															<div class="app-name">
																<p class="mb-0 mt-1">Calendar</p>
															</div>
														</div>
													</a>
												</div>
												<div class="col">
													<a href="javascript:;">
														<div class="app-box text-center">
															<div class="app-icon">
																<img src="assets/images/app/spotify.png" width="30"
																	alt="">
															</div>
															<div class="app-name">
																<p class="mb-0 mt-1">Spotify</p>
															</div>
														</div>
													</a>
												</div>
												<div class="col">
													<a href="javascript:;">
														<div class="app-box text-center">
															<div class="app-icon">
																<img src="assets/images/app/google-photos.png"
																	width="30" alt="">
															</div>
															<div class="app-name">
																<p class="mb-0 mt-1">Photos</p>
															</div>
														</div>
													</a>
												</div>
												<div class="col">
													<a href="javascript:;">
														<div class="app-box text-center">
															<div class="app-icon">
																<img src="assets/images/app/pinterest.png" width="30"
																	alt="">
															</div>
															<div class="app-name">
																<p class="mb-0 mt-1">Photos</p>
															</div>
														</div>
													</a>
												</div>
												<div class="col">
													<a href="javascript:;">
														<div class="app-box text-center">
															<div class="app-icon">
																<img src="assets/images/app/linkedin.png" width="30"
																	alt="">
															</div>
															<div class="app-name">
																<p class="mb-0 mt-1">linkedin</p>
															</div>
														</div>
													</a>
												</div>
												<div class="col">
													<a href="javascript:;">
														<div class="app-box text-center">
															<div class="app-icon">
																<img src="assets/images/app/dribble.png" width="30"
																	alt="">
															</div>
															<div class="app-name">
																<p class="mb-0 mt-1">Dribble</p>
															</div>
														</div>
													</a>
												</div>
												<div class="col">
													<a href="javascript:;">
														<div class="app-box text-center">
															<div class="app-icon">
																<img src="assets/images/app/youtube.png" width="30"
																	alt="">
															</div>
															<div class="app-name">
																<p class="mb-0 mt-1">YouTube</p>
															</div>
														</div>
													</a>
												</div>
												<div class="col">
													<a href="javascript:;">
														<div class="app-box text-center">
															<div class="app-icon">
																<img src="assets/images/app/google.png" width="30"
																	alt="">
															</div>
															<div class="app-name">
																<p class="mb-0 mt-1">News</p>
															</div>
														</div>
													</a>
												</div>
												<div class="col">
													<a href="javascript:;">
														<div class="app-box text-center">
															<div class="app-icon">
																<img src="assets/images/app/envato.png" width="30"
																	alt="">
															</div>
															<div class="app-name">
																<p class="mb-0 mt-1">Envato</p>
															</div>
														</div>
													</a>
												</div>
												<div class="col">
													<a href="javascript:;">
														<div class="app-box text-center">
															<div class="app-icon">
																<img src="assets/images/app/safari.png" width="30"
																	alt="">
															</div>
															<div class="app-name">
																<p class="mb-0 mt-1">Safari</p>
															</div>
														</div>
													</a>
												</div>

											</div><!--end row-->

										</div>
									</div>
								</li>


							</ul>
						</div>

						<?php
						// session_start(); 
						include "common/db_connection.php"; // make sure no whitespace before <?php
						
						if (!isset($_SESSION['user_id'])) {
							header("Location: index.php");
							exit;
						}

						$sql = "SELECT * FROM users WHERE id=?";
						$stmt = $conn->prepare($sql);
						$stmt->bind_param("i", $_SESSION['user_id']);
						$stmt->execute();
						$result = $stmt->get_result();
						$user = $result->fetch_assoc();
						?>


						<div class="user-box dropdown px-3">
							<a class="d-flex align-items-center nav-link dropdown-toggle gap-3 dropdown-toggle-nocaret"
								href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">

								<!-- Profile Image -->
								<?php if (!empty($user['image'])) { ?>
									<img src="assets/images/<?php echo htmlspecialchars($user['image']); ?>"
										class="user-img" alt="user avatar" style="object-fit:cover;">
								<?php } else { ?>
									<img src="default.png" class="user-img" alt="user avatar" style="object-fit:cover;">
								<?php } ?>

								<div class="user-info">
									<p class="user-name mb-0"><?php echo htmlspecialchars($user['name']); ?></p>
									<p class="designattion mb-0"><?php echo htmlspecialchars($user['number']); ?></p>
								</div>
							</a>

							<ul class="dropdown-menu dropdown-menu-end">
								<li>
									<a class="dropdown-item d-flex align-items-center" href="profile.php">
										<i class="bx bx-user fs-5"></i><span>Profile</span>
									</a>
								</li>
								<li>
									<a class="dropdown-item d-flex align-items-center" href="register.php">
										<i class="bx bx-cog fs-5"></i><span>User Register</span>
									</a>
								</li>
								<li>
									<a class="dropdown-item d-flex align-items-center" href="dashboard.php">
										<i class="bx bx-home-circle fs-5"></i><span>Dashboard</span>
									</a>
								</li>
								<li>
									<div class="dropdown-divider mb-0"></div>
								</li>
								<li>
									<a class="dropdown-item d-flex align-items-center" href="logout.php">
										<i class="bx bx-log-out-circle"></i><span>Logout</span>
									</a>
								</li>
							</ul>
						</div>

					</nav>
				</div>
			</header>
			<!--end header -->
			<!--navigation-->
			<div class="primary-menu">
				<nav class="navbar navbar-expand-lg align-items-center">
					<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar"
						aria-labelledby="offcanvasNavbarLabel">
						<div class="offcanvas-header border-bottom">
							<div class="d-flex align-items-center">
								<div class="">
									<img src="assets/images/favicon-32x32.png" class="logo-icon" alt="logo icon">
								</div>
								<!-- <div class="">
									<h4 class="logo-text">Success</h4>
								</div> -->
							</div>
							<button type="button" class="btn-close" data-bs-dismiss="offcanvas"
								aria-label="Close"></button>
						</div>
						<div class="offcanvas-body">
							<ul class="navbar-nav align-items-center flex-grow-1">

								<!-- Dashboard -->
								<li class="nav-item">
									<a class="nav-link" href="dashboard.php">
										<div class="parent-icon"><i class='bx bx-tachometer'></i></div>
										<div class="menu-title d-flex align-items-center">Dashboard</div>
									</a>
								</li>

								<!-- Gallery -->
								<li class="nav-item">
									<a class="nav-link" href="gallery.php">
										<div class="parent-icon"><i class='bx bx-image'></i></div>
										<div class="menu-title d-flex align-items-center">Gallery</div>
									</a>
								</li>

								<!-- Career -->
								<li class="nav-item">
									<a class="nav-link" href="career.php">
										<div class="parent-icon"><i class='bx bx-briefcase'></i></div>
										<div class="menu-title d-flex align-items-center">Career</div>
									</a>
								</li>
								<!-- Team (NEW) -->
								<li class="nav-item">
									<a class="nav-link" href="team.php">
										<div class="parent-icon"><i class='bx bx-group'></i></div>
										<div class="menu-title d-flex align-items-center">Team</div>
									</a>
								</li>
								<!-- Contact Form Submissions -->
								<li class="nav-item">
									<a class="nav-link" href="view_form.php">
										<div class="parent-icon"><i class='bx bx-mail-send'></i></div>
										<div class="menu-title d-flex align-items-center">Contact Submissions</div>
									</a>
								</li>

								<!-- Feedback Form -->
								<li class="nav-item">
									<a class="nav-link" href="feedback.php">
										<div class="parent-icon"><i class='bx bx-message-detail'></i></div>
										<div class="menu-title d-flex align-items-center">Feedback Form</div>
									</a>
								</li>

							</ul>
						</div>



					</div>
				</nav>
			</div>
			<!--end navigation-->
		</div>
		<!--end header wrapper-->