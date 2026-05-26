<?php
include("conn.php");

$category_name = "Gallery";
$subcategory_name = "";
$category_id = 0;

if (isset($_GET['sub_id'])) {
    $sub_id = intval($_GET['sub_id']);

    $sub_q = mysqli_query($conn, "SELECT * FROM sub_categary WHERE id = $sub_id");
    if ($sub = mysqli_fetch_assoc($sub_q)) {
        $subcategory_name = $sub['sub_categories'];
        $category_id = $sub['category_id'];

        $cat_q = mysqli_query($conn, "SELECT * FROM category WHERE id = $category_id");
        if ($cat = mysqli_fetch_assoc($cat_q)) {
            $category_name = $cat['name'];
        }
    }
}
?>

<!doctype html>
<html class="no-js" lang="zxx">


<!-- Mirrored from tfhtml.themepul.com/ovation/demo/project-2.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 23 Sep 2025 10:47:42 GMT -->

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Ovation - Wedding & Event Photography HTML Template</title>
    <meta name="description" content="Ovation - Wedding & Event Photography HTML Template">
    <meta name="keywords" content="Ovation - Wedding & Event Photography HTML Template">
    <meta name="robots" content="INDEX,FOLLOW">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Favicons - Place favicon.ico in the root directory -->
    <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicons/favicon.png">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="assets/img/favicons/ms-icon-144x144.html">
    <meta name="theme-color" content="#ffffff">

    <!--==============================
      Google Fonts
    ============================== -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@400;500;600;700;800&amp;family=Prompt:wght@100;200;300;400;500;600;700;800&amp;display=swap"
        rel="stylesheet">
<!-- Font Awesome 5 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<!-- OR Font Awesome 6 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!--==============================
        All CSS File
    ============================== -->
    <!-- Bootstrap -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- Fontawesome Icon -->
    <link rel="stylesheet" href="assets/css/all.min.css">
    <!-- Magnific Popup -->
    <link rel="stylesheet" href="assets/css/magnific-popup.min.css">
    <!-- Slick Slider -->
    <link rel="stylesheet" href="assets/css/slick.min.css">
    <!-- Odometer -->
    <link rel="stylesheet" href="assets/css/odometer.css">
    <!-- Theme Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>
    <!--********************************
           Code Start From Here 
    ******************************** -->

    <!-- Cursor -->
    <div class="cursor"></div>
    <div class="cursor-follower"></div>
    <!-- Cursor End -->


   
    <!--==============================
    Header Area
    ==============================-->
    
    <!-- </header> -->
    <?php include("header.php"); ?>


 <style>
    .breadcumb-wrapper {
        padding: 50px !important;
    }
    .breadcumb-title {
    font-size: 40px; /* apne hisaab se number badhao/ghatao */
}

</style>
    <!--==============================
    Breadcumb
    ============================== -->
       <div class="breadcumb-wrapper" data-bg-src="assets/img/bg/breadcrumb-bg.png">
    <div class="container">
        <div class="row justify-content-between align-items-center">
            
            <div class="col-md-8">
                <div class="breadcumb-content">
                    <h1 class="breadcumb-title">
                        <?php echo $subcategory_name ?: $category_name; ?>
                    </h1>
                </div>
            </div>

            <div class="col-md-4">
                <ul class="breadcumb-menu text-md-end">
                    <li><a href="index.php">Home</a></li>

                    <li>
                        <a href="project.php?cat_id=<?php echo $category_id; ?>">
                            <?php echo $category_name; ?>
                        </a>
                    </li>

                    <?php if (!empty($subcategory_name)) { ?>
                        <li class="active"><?php echo $subcategory_name; ?></li>
                    <?php } ?>
                </ul>
            </div>

        </div>
    </div>
</div>
                        
<style>
    /* Reduce space between breadcrumb and portfolio */
.breadcumb-wrapper {
    padding-bottom: 50px !important; /* adjust this number */
}

.portfolio-page-2 {
    margin-top: 10px !important; /* remove extra top margin */
}

</style>
    <!--==============================
    Portfolio Area  
    ==============================-->
   <?php
include("conn.php");

if (isset($_GET['sub_id'])) {
    $sub_id = intval($_GET['sub_id']);

    $sql = "SELECT * FROM portfolio WHERE subcategory = $sub_id";
    $result = mysqli_query($conn, $sql);
    ?>

    <section class="portfolio-page-2">
        <div class="container-fluid p-0">
            <div class="row gy-4 masonary-active justify-content-center align-items-center"
                 style="min-height:10px;">

                <?php
                $hasImages = false;

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {

                        $images = json_decode($row['image'], true);

                        if (is_array($images)) {
                            foreach ($images as $image) {
                                if (!empty($image)) {
                                    $hasImages = true;
                                    ?>
                                    <div class="col-xl-6 filter-item">
                                        <div class="portfolio-thumb fade_left">
                                            <a class="popup-image icon-btn"
                                               href="admin/portfolioimg/<?php echo $image; ?>">
                                                <i class="far fa-eye"></i>
                                            </a>
                                            <img src="admin/portfolioimg/<?php echo $image; ?>" alt="portfolio">
                                        </div>
                                    </div>
                                    <?php
                                }
                            }
                        }
                    }
                }

                if (!$hasImages) {
                    ?>
                    <div class="col-12 text-center">
                        <h2 class="no-portfolio-text">
                            No Portfolio Images Available
                        </h2>
                    </div>
                    <?php
                }
                ?>

            </div>
        </div>
    </section>

<?php } ?>

<style>
    /* No Portfolio Message - Ovation Theme Style */
.no-portfolio-text {
    font-family: 'EB Garamond', serif;
    font-size: 38px;
    font-weight: 500;
    color: #b4854b;            /* theme golden brown */
    letter-spacing: 1.5px;
    text-transform: capitalize;
    opacity: 0.85;
}

/* Optional subtitle */
.no-portfolio-subtext {
    font-family: 'Prompt', sans-serif;
    font-size: 16px;
    color: #777;
    margin-top: 8px;
    letter-spacing: 0.5px;
}

</style>



    <!--==============================
        Footer Area
    ==============================-->
   <?php 
  include("footer.php");
   ?>
    <!--********************************
            Code End  Here 
    ******************************** -->

    <!-- Scroll To Top -->
    <div class="scroll-top">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;"></path>
        </svg>
    </div>

    <!--==============================
    All Js File
    ============================== -->
    <!-- Jquery -->
    <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
    <!-- Slick Slider -->
    <script src="assets/js/slick.min.js"></script>
    <!-- Bootstrap -->
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- Magnific Popup -->
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <!-- Counter Up -->
    <script src="assets/js/jquery.counterup.min.js"></script>
    <!-- Range Slider -->
    <script src="assets/js/jquery-ui.min.js"></script>
    <!-- odometer -->
    <script src="assets/js/odometer.min.js"></script>
    <script src="assets/js/viewport.jquery.js"></script>

    <!-- Isotope Filter -->
    <script src="assets/js/imagesloaded.pkgd.min.js"></script>
    <script src="assets/js/isotope.pkgd.min.js"></script>
    <!-- gsap -->
    <script src="assets/js/gsap.min.js"></script>
    <script src="assets/js/ScrollSmoother.min.js"></script>
    <script src="assets/js/ScrollTrigger.min.js"></script>
    <script src="assets/js/SplitText.min.js"></script>

    <!-- Main Js File -->
    <script src="assets/js/main.js"></script>
    
</body>


<!-- Mirrored from tfhtml.themepul.com/ovation/demo/project-2.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 23 Sep 2025 10:47:48 GMT -->

</html>