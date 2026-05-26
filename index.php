<?php
// Database connection

include("conn.php");

?>


<!doctype html>
<html class="no-js" lang="zxx">


<!-- Mirrored from tfhtml.themepul.com/ovation/demo/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 23 Sep 2025 10:44:53 GMT -->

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


    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Lora:wght@400;500&display=swap"
        rel="stylesheet">
    <!-- Font Awesome 5 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- OR Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&display=swap" rel="stylesheet">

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
<style>
    .hero-title {
        font-family: Cormorant Garamond;
        font-size: 38px;
        font-weight: 500;
        color: #b4854bff;
        letter-spacing: 1px;
    }

    .hero-style1 .hero-subtitle2 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 25px;
        font-weight: 400;
        color: #555555;
        line-height: 1.8;
        letter-spacing: 0.6px;
        font-style: 'Cormorant Garamond', serif;
    }
</style>

<body>
    <!--********************************
           Code Start From Here 
    ******************************** -->


    <!-- Cursor -->
    <div class="cursor"></div>
    <div class="cursor-follower"></div>
    <!-- Cursor End -->

    <!--==============================
     Preloader
    ==============================-->
    <?php include("header.php"); ?>

    <!--==============================
    Hero Area
    ==============================-->
    <div class="global-carousel" id="heroSlider1" data-fade="true" data-slide-show="1" data-lg-slide-show="1"
        data-md-slide-show="1" data-sm-slide-show="1" data-xs-slide-show="1" data-arrows="false">

        <?php
        $sql = "SELECT * FROM slider1 WHERE status=1";
        $result = mysqli_query($conn, $sql);

        while ($f = mysqli_fetch_assoc($result)) {
            ?>

            <!-- Each Record = 1 Slide -->
            <div class="hero-slider" data-bg-src="assets/img/hero/hero_bg_1_1.png">

                <!-- Static Shape -->
                <div class="hero-shape1_1 shape-mockup movingX" data-bottom="0" data-left="0">
                    <img src="assets/img/hero/hero_shape_1_1.png" alt="shape">
                </div>

                <!-- DB Image (optional shape) -->
                <div class="hero-shape1_2 shape-mockup movingX" data-top="-25%" data-right="35%">
                    <!-- <img src="admin/<?php echo $f['sliderimage']; ?>" alt="shape2"> -->
                </div>

                <div class="container">
                    <div class="row flex-row-reverse">

                        <div class="col-lg-6 col-md-12">
                            <div class="hero-style1">

                                </span>

                                <h1 class="hero-title" data-ani="slideindown" data-ani-delay="0.1s">
                                    <?php echo $f['slidername']; ?>
                                </h1>

                                <span class="hero-subtitle2" data-ani="slideindown" data-ani-delay="0.4s">
                                    <?php echo $f['description']; ?>
                                </span>
                                <a href="contact.php"> <button type="submit" name="submit" class="btn hero-btn"
                                        data-ani="slideindown" data-ani-delay="0.7s">
                                        MAKE RESERVATION
                                    </button>
                                </a>

                            </div>
                        </div>

                        <div class="col-lg-6 align-self-end">
                            <div class="hero-thumb1" data-ani="slideinleft" data-ani-delay="0.1s">
                                <img src="admin/<?php echo $f['sliderimage']; ?>" alt="main image">
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- End Slide -->

        <?php } ?>
    </div>
    </div>
    <div>
        <style>
            .product-title,
            .product-title a,
            .sec-title,
            .sub-title {
                text-transform: capitalize;
            }
        </style>
        <!--==============================
    About Area  
    ==============================-->
        <div class="space">
            <div class="container">
                <div class="row flex-row-reverse align-items-center justify-content-between">
                    <div class="col-lg-7 ">
                        <div class="about-thumb mb-5 mb-lg-0 text-lg-end fade_left">
                            <img class="about-img-1" src="assets/img/normal/about_1-1.png" alt="img">
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="about-content-wrap title-anim">
                            <div class="title-area mb-0">
                                <span class="sub-title">OUR WEDDING</span>
                                <h2 class="sec-title">OUR <br> WEDDING STORY TO DATE</h2>
                                <p class="sec-text">Lorem ipsum dolor sit amet consectetur adipiscing elit sociosqu
                                    integer, suscipit nascetur aliquet posuere aptent vehicula ligula pulvinar praesent.
                                </p>
                            </div>
                            <div class="btn-wrap mt-40">
                                <a href="about.php" class="btn">ABOUT US</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PRODUCTS -->

        <?php  
        $sql = "SELECT * FROM category WHERE status = 1 ORDER BY id DESC";
        $ra = mysqli_query($conn, $sql);

        if (mysqli_num_rows($ra) > 0) {
            ?>
            <section class="portfolio-page space">
                <div class="container">
                    <div class="title-area text-center title-anim">
                        <span class="sub-title style2">THERE IS SOMETHING FOR EVERYONE</span>
                        <h2 class="sec-title">Category Of Wedding Images</h2>
                    </div>

                    <div class="row gy-4 filter-active mb-60">

                        <?php while ($h = mysqli_fetch_assoc($ra)) { ?>

                            <div class="col-md-6 col-lg-4 filter-item cat4">
                                <a href="project.php?cat_id=<?php echo $h['id']; ?>">
                                    <div class="project-box title-anim">

                                        <div class="project-img global-img">
                                            <img src="admin/<?php echo $h['image']; ?>" alt="<?php echo $h['name']; ?>"
                                                style="width:100%; height:250px; object-fit:cover; border-radius:10px;">
                                        </div>

                                        <div class="project-card-details">
                                            <p class="subtitle"><?php echo $h['name']; ?></p>
                                            <h3 class="title">
                                                <a href="project.php?cat_id=<?php echo $h['id']; ?>">
                                                    <?php echo $h['name']; ?>
                                                </a>
                                            </h3>
                                        </div>

                                    </div>
                                </a>
                            </div>

                        <?php } ?>

                    </div>
                </div>
            </section>

            <?php
        } else {
            echo "No products found.";
        }
        ?>


        <!--==============================
        Portfolio Area  
==============================-->



<div class="portfolio-area-1 space overflow-hidden" data-bg-src="assets/img/bg/portfolio-1-bg.png">
            <div class="portfolio-shape1_1 shape-mockup jump d-lg-block d-none" data-top="0%" data-right="-10%">
                <img src="assets/img/normal/portfolio-shape_1-1.png" alt="img">
            </div>

            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="title-area title-anim">
                            <span class="sub-title style2">THERE IS SOMETHING FOR EVERYONE</span>
                            <h2 class="sec-title">WELCOME TO OUR WEDDING &
                                CONCEPT STUDIO</h2>
                        </div>
                    </div>
                </div>

                <div class="row gy-30 masonary-active">
                    <?php
                    include("admin/connection.php"); // adjust path if needed
                    
                    // ✅ Fetch images from home_gallery table
                    $sql = "SELECT * FROM home_gallery ORDER BY slot_no ASC";
                    $res = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($res) > 0) {
                        $i = 1; // counter for layout pattern
                        while ($row = mysqli_fetch_assoc($res)) {
                            // Define layout pattern (1st big, next 2 small)
                            $col = ($i == 1) ? "col-lg-7" : "col-lg-5";

                            // Full image path
                            $imagePath = "admin/portfolioimg/" . htmlspecialchars($row['image']);
                            ?>
                            <div class="<?php echo $col; ?> filter-item">
                                <div class="portfolio-thumb fade_left">
                                    <a class="popup-image icon-btn" href="<?php echo $imagePath; ?>">
                                        <i class="far fa-eye"></i>
                                    </a>
                                    <div class="img-anim">
                                        <img src="<?php echo $imagePath; ?>" alt="portfolio">
                                    </div>
                                    <div class="portfolio-details">
                                        <p>Miranda & Malena</p>
                                        <h3><a href="#">Best Wedding Of The Year</a></h3>
                                    </div>
                                </div>
                            </div>
                            <?php
                            $i++;
                        }
                    } else {
                        echo "<p class='text-center'>No images available at the moment.</p>";
                    }
                    ?>
                </div>
            </div>
        </div>

<!--==============================
    Product Area  
    ==============================-->

        <!--==============================
        Contact Area  
    ==============================-->

        <!--==============================
        Contact Area  
    ==============================-->
      

        <style>
            /* make all testimonial boxes same height */
            .testi-box {
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                height: 420px;
                /* adjust as per your layout */
                box-sizing: border-box;
                text-align: center;
            }

            /* make image, name, text properly spaced */
            .testi-box_thumb {
                margin-bottom: 20px;
            }

            .testi-box_name {
                margin-bottom: 15px;
            }

            /* for smaller screens - let it auto adjust */
            @media (max-width: 768px) {
                .testi-box {
                    height: auto;
                }
            }
        </style>

        <!--==============================
    Testimonial Area  
    ==============================-->
        <style>
            .testi-box_name,
            .testi-box_text {
                text-transform: capitalize;
            }
        </style>
        <?php
       
        
        // adjust path if needed
        $sql = "SELECT * FROM testimonials ORDER BY id ASC";
        $result = mysqli_query($conn, $sql);
        ?>

        <div class="testimonial-area-1 space-top overflow-hidden">
            <div class="container">
                <div class="title-area title-anim">
                    <!-- <span class="sub-title style2">Feedbacks</span> -->
                    <h2 class="sec-title">Our Testimonials</h2>
                </div>
            </div>

            <div class="container-fluid p-0">

                <div class="row global-carousel testi-slider1" data-slide-show="3" data-lg-slide-show="2"
                    data-md-slide-show="2">

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <div class="col-lg-4">
                            <div class="testi-box title-anim" data-bg-src="assets/img/testimonial/testi_box-bg.png">

                                <div class="testi-box_thumb">
                                    <img src="admin/testimonialimages/<?php echo htmlspecialchars(basename($row['Testimonials_image'])); ?>"
                                        alt="testimonial"
                                        style="border-radius:50%; width:150px; height:150px; object-fit:cover;">

                                </div>

                                <div class="testi-box_profile">
                                    <h4 class="testi-box_name">
                                        <?php echo htmlspecialchars($row['Testimonials_name']); ?>
                                    </h4>
                                </div>

                                <p class="testi-box_text">
                                    “<?php echo htmlspecialchars($row['Description']); ?>”
                                </p>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <!--==============================
    Blog Area  
    ==============================-->
        <section class="blog-area space">
            <div class="container">
                <div class="title-area text-center title-anim">
                    <span class="sub-title style2">Our Blog Posts
                    </span>
                    <h2 class="sec-title">Latest from our Journal</h2>
                </div>

                <div class="row flex-row-reverse">
                    <div class="col-lg-4 mb-30 mb-lg-0">
                        <div class="blog-grid style2 style-big">
                            <div class="blog-img">
                                <img src="assets/img/blog/blog_1_3.png" alt="blog image">
                            </div>
                            <div class="blog-content">
                                <div class="post-meta-item blog-meta">
                                    <a href="#">15 JAN, 2023</a>
                                    <a href="#">BY HARSH ARKA</a>
                                </div>
                                <h3 class="blog-title"><a href="#">Enthusiast's Handbook: From Manicures
                                        to Nail Health</a></h3>
                                <a href="#" class="link-btn style2">Continue Reading <i
                                        class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="blog-grid style2 style-small">
                            <div>
                                <div class="blog-img">
                                    <img src="assets/img/blog/blog_1_1.png" alt="blog image">
                                </div>
                            </div>
                            <div class="blog-content">
                                <div class="post-meta-item blog-meta">
                                    <a href="#">15 JAN, 2023</a>
                                    <a href="#">BY HARSH ARKA</a>
                                </div>
                                <h3 class="blog-title"><a href="#">Enthusiast's Handbook: From Manicures
                                        to Nail Health</a></h3>
                                <a href="#" class="link-btn style2">Continue Reading <i
                                        class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                        <div class="blog-grid style2 style-small">
                            <div>
                                <div class="blog-img">
                                    <img src="assets/img/blog/blog_1_2.png" alt="blog image">
                                </div>
                            </div>
                            <div class="blog-content">
                                <div class="post-meta-item blog-meta">
                                    <a href="#">15 JAN, 2023</a>
                                    <a href="#">BY HARSH ARKA</a>
                                </div>
                                <h3 class="blog-title"><a href="#">Enthusiast's Handbook: From Manicures
                                        to Nail Health</a></h3>
                                <a href="#" class="link-btn style2">Continue Reading <i
                                        class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!--==============================
        Footer Area
    ==============================-->
        <?php
        include("footer.php");
        ?>

        <!--********************************
            Code End  Here 
    ******************************** -->



        <div class="scroll-top">
            <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
                <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"
                    style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;">
                </path>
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


<!-- Mirrored from tfhtml.themepul.com/ovation/demo/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 23 Sep 2025 10:46:22 GMT -->

</html>