<?php
session_start();




if ($_SESSION['username'] == '') {
	header("location:login.php");
	exit;
}

include("connection.php");

// category count
$cat_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM category");
$cat_row = mysqli_fetch_assoc($cat_result);
$total_categories = $cat_row['total'];

// sub category count
$subcat_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM sub_categary");
$subcat_row = mysqli_fetch_assoc($subcat_result);
$total_subcategories = $subcat_row['total'];

//portfolio count
// sub category count
$port_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM portfolio");
$port_row = mysqli_fetch_assoc($port_result);
$total_portfolio = $port_row['total'];

// slider count
$sli_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM slider1");
$sli_row = mysqli_fetch_assoc($sli_result);
$total_slider = $sli_row['total'];


// contactus count
$cont_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM contactus");
$cont_row = mysqli_fetch_assoc($cont_result);
$total_contact = $cont_row['total'];


// testimonials count
$test_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM testimonials");
$test_row = mysqli_fetch_assoc($test_result);
$total_testimonials = $test_row['total'];

?>




<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from yashadmin.dexignzone.com/admin/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 04 Mar 2025 10:02:29 GMT -->

<head>
	<!--Title-->
	<title>Photography admin</title>

	<!-- Meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="author" content="DexignZone">
	<meta name="robots" content="index, follow">

	<meta name="keywords"
		content="YashAdmin, sales Admin Dashboard, Bootstrap Template, Web Application, sales Management, Responsive Design, User Experience, Customizable, Modern UI, Dashboard Template, Admin Panel, Bootstrap 5, HTML5, CSS3, JavaScript, Analytics, Products, Admin Template, UI Kit, SASS, SCSS, CRM, Analytics, Responsive Dashboard, responsive admin dashboard, sales dashboard, ui kit, web app, Admin Dashboard, Template, Admin, CMS pages, Authentication, FrontEnd Integration, Web Application UI, Bootstrap Framework, User Interface Kit, Financial Dashboard, SASS Integration, Customizable Template, Product Management, HTML5/CSS3, CRM Dashboard, Analytics Dashboard, Admin Dashboard UI, Mobile-Friendly Design, UI Components, Dashboard Widgets, Dashboard Framework, Data Visualization, User Experience (UX), Dashboard Widgets, Real-time Analytics, Cross-Browser Compatibility, Interactive Charts, Product Processing, Performance Optimization, Multi-Purpose Template, Efficient Admin Tools, Task Management, Modern Web Technologies, Product Tracking, Responsive Tables, Dashboard Widgets, Invoice Management, Access Control, Modular Design, Product History, Trend Analysis, User-Friendly Interface">

	<meta name="description"
		content="The Yash Admin Sales Management System is a robust and intuitive platform designed to streamline sales operations and enhance business productivity. This comprehensive admin dashboard offers a feature-rich environment tailored specifically for managing sales processes effectively.With its modern and responsive design, Yash Admin provides a seamless user experience across various devices and screen sizes. The user interface is highly customizable, allowing administrators to tailor the dashboard to their specific needs and branding requirements.">

	<meta property="og:title"
		content="YashAdmin -Sales Management System Admin Dashboard Bootstrap HTML Template | DexignZone">
	<meta property="og:description"
		content="The Yash Admin Sales Management System is a robust and intuitive platform designed to streamline sales operations and enhance business productivity. This comprehensive admin dashboard offers a feature-rich environment tailored specifically for managing sales processes effectively.With its modern and responsive design, Yash Admin provides a seamless user experience across various devices and screen sizes. The user interface is highly customizable, allowing administrators to tailor the dashboard to their specific needs and branding requirements.">
	<meta property="og:image" content="social-image.png">

	<meta name="format-detection" content="telephone=no">

	<meta name="twitter:title"
		content="YashAdmin -Sales Management System Admin Dashboard Bootstrap HTML Template| DexignZone">
	<meta name="twitter:description"
		content="The Yash Admin Sales Management System is a robust and intuitive platform designed to streamline sales operations and enhance business productivity. This comprehensive admin dashboard offers a feature-rich environment tailored specifically for managing sales processes effectively.With its modern and responsive design, Yash Admin provides a seamless user experience across various devices and screen sizes. The user interface is highly customizable, allowing administrators to tailor the dashboard to their specific needs and branding requirements.">
	<meta name="twitter:image" content="social-image.png">
	<meta name="twitter:card" content="summary_large_image">

	<!-- MOBILE SPECIFIC -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- FAVICONS ICON -->
	<link rel="shortcut icon" type="image/png" href="images/adminlogo3.png">

	<link href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
	<link href="vendor/swiper/css/swiper-bundle.min.css" rel="stylesheet">
	<link href="vendor/datatables/css/jquery.dataTables.min.css" rel="stylesheet">
	<link href="vendor/datatables/css/buttons.dataTables.min.css" rel="stylesheet">
	<link href="vendor/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css" rel="stylesheet">

	<!-- Style css -->
	<link class="main-css" href="css/style.css" rel="stylesheet">

</head>

<body>

	<!--*******************
		Preloader start
	********************-->
	<div id="preloader">
		<div>
			<img src="images/pre1.gif" alt="">
		</div>
	</div>
	<!--*******************
		Preloader end
	********************-->

	<!--**********************************
		Main wrapper start
	***********************************-->
	<div id="main-wrapper">

		<?php
		include("header.php");
		?>
		<!--**********************************
			Content body start
		***********************************-->

		<style>
			.dash-card {
				background: #ffffff;
				border-radius: 15px;
				text-align: center;
				padding: 30px 20px;
				box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
				transition: 0.3s ease;
			}

			.dash-card:hover {
				transform: translateY(-5px);
			}

			.dash-icon {
				width: 40px;
				height: 40px;
				border-radius: 12px;
				display: flex;
				justify-content: center;
				align-items: center;
				margin: 0 auto 15px auto;
			}

			.dash-icon i {
				font-size: 30px;
				color: #fff;
			}

			.dash-title {
				font-size: 18px;
				font-weight: 600;
				color: #444;
			}

			.dash-number {
				font-size: 32px;
				font-weight: bold;
				color: #0d47a1;
				margin-top: 5px;
			}
		</style>

		<div class="content-body">
			<div class="container-fluid">

				<div class="row">

					<!-- Total Categories -->
					<div class="col-xl-3 col-sm-6 mb-4">
						<div class="dash-card">
							<div class="dash-icon bg-info">
								<i class="fa fa-briefcase"></i>
							</div>
							<a href="validation.php">
								<h5 class="dash-title">Total Categories</h5>
								<h2 class="dash-number"><?php echo $total_categories; ?></h2>
							</a>

						</div>
					</div>

					<!-- Total Sub Categories -->
					<div class="col-xl-3 col-sm-6 mb-4">
						<div class="dash-card">
							<div class="dash-icon bg-info">
								<i class="fa fa-briefcase"></i>
							</div>
							<a href="subcategary.php">
								<h5 class="dash-title">Total Sub Categories</h5>
								<h2 class="dash-number"><?php echo $total_subcategories; ?></h2>
						</div>
						</a>
					</div>

					<!-- Total Portfolio -->
					<div class="col-xl-3 col-sm-6 mb-4">
						<div class="dash-card">
							<div class="dash-icon bg-info">
								<i class="fa fa-briefcase"></i>
							</div>
							<a href="portfolio.php">
								<h5 class="dash-title">Total Portfolios</h5>
								<h2 class="dash-number"><?php echo $total_portfolio; ?></h2>
							</a>
						</div>

					</div>

					<!-- Total slider -->
					<div class="col-xl-3 col-sm-6 mb-4">
						<div class="dash-card">
							<div class="dash-icon bg-info">
								<i class="fa fa-briefcase"></i>
							</div>
							<a href="slider.php">
								<h5 class="dash-title">Total slider</h5>
								<h2 class="dash-number"><?php echo $total_slider; ?></h2>
							</a>
						</div>

					</div>

					<!--total contactus -->
					<div class="col-xl-3 col-sm-6 mb-4">
						<div class="dash-card">
							<div class="dash-icon bg-info">
								<i class="fa fa-briefcase"></i>
							</div>
							<a href="contactus.php">
								<h5 class="dash-title">Total contactus</h5>
								<h2 class="dash-number"><?php echo $total_contact; ?></h2>
							</a>
						</div>
					</div>


					<!--total contactus -->
					<div class="col-xl-3 col-sm-6 mb-4">
						<div class="dash-card">
							<div class="dash-icon bg-info">
								<i class="fa fa-briefcase"></i>
							</div>
							<a href="testimonials.php">
								<h5 class="dash-title">Total testimonials</h5>
								<h2 class="dash-number"><?php echo $total_testimonials; ?></h2>
							</a>
						</div>
					</div>




				</div>



			</div>
		</div>
		<!--**********************************
			Content body end
		***********************************-->
		<!--**********************************
			Footer start
		***********************************-->
		<?php
		include("footeradmin.php");
		?>
		<!--**********************************
			Footer end
		***********************************-->

		<!--**********************************
		   Support ticket button start
		***********************************-->

		<!--**********************************
		   Support ticket button end
		***********************************-->



		<!--**********************************
		Main wrapper end
	***********************************-->

		<!--**********************************
		Scripts
	***********************************-->
		<!-- Required vendors -->
		<script src="vendor/global/global.min.js"></script>
		<script src="vendor/chart-js/chart.bundle.min.js"></script>
		<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
		<script src="vendor/apexchart/apexchart.js"></script>

		<!-- Dashboard 1 -->
		<script src="js/dashboard/dashboard-1.js"></script>
		<script src="vendor/draggable/draggable.js"></script>
		<script src="vendor/swiper/js/swiper-bundle.min.js"></script>

		<script src="vendor/datatables/js/jquery.dataTables.min.js"></script>
		<script src="vendor/datatables/js/dataTables.buttons.min.js"></script>
		<script src="vendor/datatables/js/buttons.html5.min.js"></script>
		<script src="vendor/datatables/js/jszip.min.js"></script>
		<script src="js/plugins-init/datatables.init.js"></script>

		<!-- Apex Chart -->

		<script src="vendor/bootstrap-datetimepicker/js/moment.js"></script>
		<script src="vendor/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js"></script>


		<!-- Vectormap -->
		<script src="vendor/jqvmap/js/jquery.vmap.min.js"></script>
		<script src="vendor/jqvmap/js/jquery.vmap.world.js"></script>
		<script src="vendor/jqvmap/js/jquery.vmap.usa.js"></script>
		<script src="js/custom.min.js"></script>
		<script src="js/deznav-init.js"></script>
		<script src="js/demo.js"></script>
		<script src="js/styleSwitcher.js"></script>
		<script>
			jQuery(document).ready(function () {
				setTimeout(function () {
					dzSettingsOptions.version = 'light';
					new dzSettings(dzSettingsOptions);

					setCookie('version', 'light');
				}, 1500)
			});
		</script>

</body>


<!-- Mirrored from yashadmin.dexignzone.com/admin/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 04 Mar 2025 10:02:30 GMT -->

</html>