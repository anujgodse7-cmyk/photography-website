<?php
include("connection.php"); // your DB connection file

// Step 1: Fetch existing data (only one row expected)
$query = mysqli_query($conn, "SELECT * FROM cms_details LIMIT 1");
$data = mysqli_fetch_assoc($query);

// Step 2: If form submitted (insert/update)
if (isset($_POST['submit'])) {

    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city    = mysqli_real_escape_string($conn, $_POST['city']);

    // ✅ SOCIAL LINKS
    $facebook = mysqli_real_escape_string($conn, $_POST['facebook']);
    $twitter  = mysqli_real_escape_string($conn, $_POST['twitter']);
    $behance  = mysqli_real_escape_string($conn, $_POST['behance']);
    $youtube  = mysqli_real_escape_string($conn, $_POST['youtube']);

    if ($data) {
        // UPDATE
        $update = "UPDATE cms_details SET
            phone='$phone',
            email='$email',
            address='$address',
            city='$city',
            facebook='$facebook',
            twitter='$twitter',
            behance='$behance',
            youtube='$youtube'
            WHERE id=".$data['id'];

        mysqli_query($conn, $update);

    } else {
        // INSERT
        $insert = "INSERT INTO cms_details
            (phone, email, address, city, facebook, twitter, behance, youtube)
            VALUES
            ('$phone', '$email', '$address', '$city',
             '$facebook', '$twitter', '$behance', '$youtube')";

        mysqli_query($conn, $insert);
    }

    // reload data
    $query = mysqli_query($conn, "SELECT * FROM cms_details LIMIT 1");
    $data = mysqli_fetch_assoc($query);
}


?>



<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from yashadmin.dexignzone.com/xhtml/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 04 Mar 2025 10:02:29 GMT -->

<head>
    <!--Title-->
    <title>YashAdmin -Sales Management System Admin Dashboard Bootstrap HTML Template | DexignZone</title>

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
    <link rel="shortcut icon" type="image/png" href="images/favicon.png">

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


    <?php
    include("header.php");
    ?>
    <!--**********************************
            Content body start
        ***********************************-->



    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">CMS Details</h4>
                    </div>
                    <div class="card-body">
                        <div class="basic-form">
                            <form method="POST">
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Office Phone Number</label>
                                        <input type="tel" class="form-control" name="phone"
                                            placeholder="Enter phone number" pattern="[0-9]{10}" maxlength="10"
                                            value="<?php echo htmlspecialchars($data['phone'] ?? ''); ?>">
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" placeholder="Email"
                                            value="<?php echo htmlspecialchars($data['email'] ?? ''); ?>">
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Address</label>
                                        <textarea class="form-control" name="address" rows="2"
                                            placeholder="Enter your address"><?php echo htmlspecialchars($data['address'] ?? ''); ?></textarea>
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">City</label>
                                        <input type="text" class="form-control" name="city" placeholder="city"
                                            value="<?php echo htmlspecialchars($data['city'] ?? ''); ?>">
                                    </div>
                                    <div class="mb-3 col-md-6">
    <label class="form-label">Facebook Link</label>
    <input type="url" class="form-control" name="facebook"
        placeholder="https://facebook.com/yourpage"
        value="<?php echo htmlspecialchars($data['facebook'] ?? ''); ?>">
</div>

<div class="mb-3 col-md-6">
    <label class="form-label">Twitter Link</label>
    <input type="url" class="form-control" name="twitter"
        placeholder="https://twitter.com/username"
        value="<?php echo htmlspecialchars($data['twitter'] ?? ''); ?>">
</div>

<div class="mb-3 col-md-6">
    <label class="form-label">Behance Link</label>
    <input type="url" class="form-control" name="behance"
        placeholder="https://behance.net/username"
        value="<?php echo htmlspecialchars($data['behance'] ?? ''); ?>">
</div>

<div class="mb-3 col-md-6">
    <label class="form-label">YouTube Link</label>
    <input type="url" class="form-control" name="youtube"
        placeholder="https://youtube.com/@channel"
        value="<?php echo htmlspecialchars($data['youtube'] ?? ''); ?>">
</div>

                                </div>

                                <button type="submit" name="submit" class="btn btn-primary" 
                                    style="display:block; margin:20px auto;">Submit</button>
                            </form>
                        </div>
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


<!-- Mirrored from yashadmin.dexignzone.com/xhtml/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 04 Mar 2025 10:02:30 GMT -->

</html>