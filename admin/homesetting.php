<?php
session_start();
include("connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    for ($i = 1; $i <= 3; $i++) {
        $imgName = $_POST["image$i"] ?? '';

        if (!empty($imgName)) {
            // check if this slot already exists
            $check = mysqli_query($conn, "SELECT * FROM home_gallery WHERE slot_no = $i");
            if (mysqli_num_rows($check) > 0) {
                // fetch old image
                $old = mysqli_fetch_assoc($check);
                $oldFile = "portfolioimg/" . $old['image'];

                // Update database only if new image is different
                if ($old['image'] != $imgName) {
                    // ? Do NOT delete old file, just update DB
                    mysqli_query($conn, "UPDATE home_gallery SET image='$imgName' WHERE slot_no=$i");
                }
            } else {
                mysqli_query($conn, "INSERT INTO home_gallery (slot_no, image) VALUES ($i, '$imgName')");
            }
        }
    }

    $_SESSION['home_saved'] = true;
header("Location: homesetting.php"); 
exit;

}

// fetch existing images to show in boxes
$existing = [];
$res = mysqli_query($conn, "SELECT * FROM home_gallery");
while ($row = mysqli_fetch_assoc($res)) {
    $existing[$row['slot_no']] = $row['image'];
}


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
            .upload-box {
                background-color: #f8f9fa;
                border: 2px dashed #bbb;
                cursor: pointer;
                transition: all 0.3s ease;
                overflow: hidden;
                position: relative;
            }

            .upload-box:hover {
                border-color: #0d6efd;
                background-color: #eef5ff;
            }

            .large-box {
                aspect-ratio: 2 / 2;
                /* same ratio even after image */
            }

            .small-box {
                aspect-ratio: 12 / 6;
            }

            .upload-box img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                /* image resize properly */
                position: absolute;
                inset: 0;
                border-radius: 10px;
            }

            .upload-icon {
                font-size: 2.5rem;
                color: #777;
                user-select: none;
                z-index: 2;
            }

            .file-input {
                position: absolute;
                inset: 0;
                opacity: 0;
                cursor: pointer;
            }
        </style>

        <div class="content-body">
            <div class="container py-4">
                <h4 class="mb-4 fw-bold">Home Page Image Grid</h4>

                <form method="POST" id="homeImageForm">

                    <div class="row g-3">

                        <!-- Left Large Box -->
                        <div class="col-lg-6">
                            <div class="upload-box large-box position-relative d-flex justify-content-center align-items-center rounded-3"
                                data-slot="1">
                                <input type="hidden" name="image1" id="slot1">
                                <div class="upload-icon">+</div>
                                <img id="preview1"
                                    src="<?php echo !empty($existing[1]) ? 'portfolioimg/' . htmlspecialchars($existing[1]) : ''; ?>"
                                    alt="" class="<?php echo empty($existing[1]) ? 'd-none' : ''; ?>">
                            </div>
                        </div>

                        <!-- Right Side Small Boxes -->
                        <div class="col-lg-6">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="upload-box small-box position-relative d-flex justify-content-center align-items-center rounded-3"
                                        data-slot="2">
                                        <input type="hidden" name="image2" id="slot2">
                                        <div class="upload-icon">+</div>
                                        <img id="preview2"
                                            src="<?php echo !empty($existing[2]) ? 'portfolioimg/' . htmlspecialchars($existing[2]) : ''; ?>"
                                            alt="" class="<?php echo empty($existing[2]) ? 'd-none' : ''; ?>">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="upload-box small-box position-relative d-flex justify-content-center align-items-center rounded-3"
                                        data-slot="3">
                                        <input type="hidden" name="image3" id="slot3">
                                        <div class="upload-icon">+</div>
                                        <img id="preview3"
                                            src="<?php echo !empty($existing[3]) ? 'portfolioimg/' . htmlspecialchars($existing[3]) : ''; ?>"
                                            alt="" class="<?php echo empty($existing[3]) ? 'd-none' : ''; ?>">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 text-center mt-4">
                            <button type="submit" name="save" class="btn btn-primary px-5 py-2">SAVE</button>
                        </div>

                    </div>
                </form>
            </div>


        </div>

        <!-- Modal -->
        <!-- ? Image Selection Modal -->
        <div class="modal fade" id="imageSelectModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Select Image for Home Grid</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <!-- Gallery container -->
                        <div id="modalGallery" class="d-flex flex-wrap justify-content-start gap-3"></div>
                    </div>

                    <div class="modal-footer">
                        <!-- Optional Save button -->

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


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

        <script>
            let currentSlot = null; // track which slot is clicked
            let modalImagesLoaded = false; // to load images only once

            // ?? Load modal images (only once)
            function loadModalImages() {
                if (modalImagesLoaded) return; // already loaded

                $.ajax({
                    url: "get_portfolio_images.php", // returns JSON array of image filenames
                    type: "GET",
                    dataType: "json",
                    success: function (images) {
                        const gallery = $("#modalGallery");
                        gallery.empty(); // just in case
                        images.forEach(img => {
                            gallery.append(`
                    <div class="text-center" style="width:90px;">
                        <img src="portfolioimg/${img}" class="img-thumbnail mb-1" 
                             style="width:80px;height:80px;object-fit:cover;cursor:pointer;"
                             data-img="${img}">
                    </div>
                `);
                        });
                        modalImagesLoaded = true;
                    },
                    error: function () {
                        console.error("Could not load portfolio images.");
                    }
                });
            }

            // ?? Click image in modal to select it
            $(document).on("click", "#modalGallery img", function () {
                const imgName = $(this).data("img");
                const imgPath = "portfolioimg/" + imgName;

                // Update the preview in the selected slot
                $("#preview" + currentSlot)
                    .attr("src", imgPath)
                    .removeClass("d-none");

                // Update hidden input value
                $("#slot" + currentSlot).val(imgName);

                // Hide + icon
                $(`[data-slot='${currentSlot}'] .upload-icon`).addClass("d-none");

                // Keep modal open or close (optional)
                $("#imageSelectModal").modal("hide"); // close after selection
            });

            // ?? Optional: if you want "change image" functionality
            $(document).on("click", ".upload-box img", function () {
                $(this).siblings(".upload-icon").removeClass("d-none");
            });
        </script> 
<script>
$(document).on("click", ".upload-icon", function () {

    const slot = $(this).closest(".upload-box").data("slot");

    Swal.fire({
        title: "Are you sure?",
        text: "Do you want to edit this image?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, Edit",
        cancelButtonText: "Cancel"
    }).then((result) => {
        if (result.isConfirmed) {
            currentSlot = slot;
            loadModalImages();
            $("#imageSelectModal").modal("show");
        }
    });

});
</script>

</body>
<!-- Mirrored from yashadmin.dexignzone.com/admin/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 04 Mar 2025 10:02:30 GMT -->

</html>