<!doctype html>
<html class="no-js" lang="zxx">


<!-- Mirrored from tfhtml.themepul.com/ovation/demo/contact.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 23 Sep 2025 10:46:51 GMT -->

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
   Header
    ============================== -->

    <?php
    include("header.php");
    ?>

    <!--==============================
    Breadcumb
    ============================== -->

    <div class="breadcumb-wrapper" data-bg-src="assets/img/bg/breadcrumb-bg.png">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-md-8">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">Contact Us</h1>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcumb-menu text-md-end">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <style>
        .breadcumb-wrapper {
            padding: 50px !important;
            /* wrapper ka padding set kare */
        }

        .breadcumb-title {
            font-size: 40px;
            /* title ka size adjust kare */
        }
    </style>

    <!--==============================
    Contact Area  
    ==============================-->
    <div class="contact-area space" data-bg-src="assets/img/bg/contact-page-bg.html">
        <div class="container">
            <div class="row gy-4 justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info">
                        <div class="contact-icon">
                            <img src="assets/img/icon/location-icon.svg" alt="icon">
                        </div>
                        <div class="contact-details">
                            <h4 class="title">Office Address</h4>
                            <span>03 PM - 04 PM</span>
                            <p>Sunday, Sept. 18th 2022. One</p>
                            <p>World Observatory, 285 Fulton</p>
                            <p>Street</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info">
                        <div class="contact-icon">
                            <img src="assets/img/icon/envelope.svg" alt="icon">
                        </div>
                        <div class="contact-details">
                            <h4 class="title">Email Address</h4>
                            <span>24/7 Anytime</span>
                            <p>info@ovation-wedding.com</p>
                            <p>live-event@ovation.com</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info">
                        <div class="contact-icon">
                            <img src="assets/img/icon/phone.svg" alt="icon">
                        </div>
                        <div class="contact-details">
                            <h4 class="title">Phone Number</h4>
                            <span>24/7 Anytime</span>
                            <p>+(258) 159 21 21536,</p>
                            <p>+(856) 215 21 5692</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--==============================
    Reservation Area  
    ==============================-->
    <div class="space">
        <div class="container">
            <div class="contact-page-wrap">
                <div class="row gx-0 justify-content-center flex-row-reverse">
                    <div class="col-xl-5">
                        <div class="map-sec">
                            <iframe
                                src="https://maps.google.com/maps?q=London%20Eye%2C%20London%2C%20United%20Kingdom&amp;t=m&amp;z=10&amp;output=embed&amp;iwloc=near"
                                allowfullscreen="" loading="lazy"></iframe>
                        </div>
                    </div>
                    <div class="col-xl-7">
                        <div class="contact-form-wrap">
                            <div class="title-area mb-30">
                                <span class="sub-title style2">Contact Us
                                </span>
                                <h2 class="sec-title">Get In Touch!</h2>
                            </div>
                            <?php
                            include("conn.php");

                            if ($_SERVER["REQUEST_METHOD"] == "POST") {

                                $name = mysqli_real_escape_string($conn, $_POST['name']);
                                $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
                                $message = mysqli_real_escape_string($conn, $_POST['message']);

                                // Insert into contactus table
                                $sql = "INSERT INTO contactus (name, mobile, message) VALUES ('$name', '$mobile', '$message')";
                                $result = mysqli_query($conn, $sql);


                            }
                            ?>

                            <form id="whatsappForm" class="contact-form ajax-contact" method="POST" action="contact.php"
                                novalidate>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group style-4 form-icon-left">
                                            <i class="far fa-user"></i>
                                            <input type="text" class="form-control style-border" name="name" id="name"
                                                placeholder="Enter Full Name" required>
                                            <div class="invalid-feedback"></div>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="form-group style-4 form-icon-left">
                                            <i class="fas fa-mobile-alt"></i>
                                            <input type="text" class="form-control style-border" name="mobile"
                                                id="mobile" pattern="[0-9]{10}" maxlength="10"
                                                placeholder="Enter Mobile Number" required>
                                            <div class="invalid-feedback"></div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="form-group style-4 form-icon-left">
                                            <i class="far fa-comment"></i>
                                            <textarea name="message" id="contactForm" class="form-control style-border"
                                                placeholder="Type Your Message" required></textarea>
                                            <div class="invalid-feedback"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-btn col-12 text-center">
                                    <button type="submit" class="btn">MAKE RESERVATION</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"
                style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;">
            </path>
        </svg>
    </div>

    <!--==============================
    All Js File
    ============================== -->
   <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
<script src="assets/js/slick.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/jquery.counterup.min.js"></script>
<script src="assets/js/jquery-ui.min.js"></script>
<script src="assets/js/odometer.min.js"></script>
<script src="assets/js/viewport.jquery.js"></script>
<script src="assets/js/imagesloaded.pkgd.min.js"></script>
<script src="assets/js/isotope.pkgd.min.js"></script>
<script src="assets/js/gsap.min.js"></script>
<script src="assets/js/ScrollSmoother.min.js"></script>
<script src="assets/js/ScrollTrigger.min.js"></script>
<script src="assets/js/SplitText.min.js"></script>
<script src="assets/js/main.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("whatsappForm");

    // Disable template’s default AJAX behavior
    $(form).off("submit");

    form.addEventListener("submit", function (event) {
        event.preventDefault(); // Stop default immediate redirect

        // ✅ Check HTML5 validation
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        // ✅ Collect field values
        const name = document.getElementById("name").value.trim();
        const mobile = document.getElementById("mobile").value.trim();
        const message = document.getElementById("contactForm").value.trim();

        // ✅ Your admin WhatsApp number (no +, include country code)
        const waNumber = "6355231341"; // Example: 91 + number

        // ✅ Create prefilled WhatsApp message
        const waMessage = encodeURIComponent(
            `New Enquiry Received:\n👤 Name: ${name}\n📞 Mobile: ${mobile}\n💬 Message: ${message}`
        );

        // ✅ Submit form data to PHP (DB insert)
        fetch("", {
            method: "POST",
            body: new FormData(form)
        }).then(() => {
            // ✅ After successful DB insert → open WhatsApp
            window.open(`https://wa.me/${waNumber}?text=${waMessage}`, "_blank");
            form.reset(); // optional: clear form
        }).catch(() => {
            alert("Something went wrong! Please try again.");
        });
    });
});
</script>



</body>


<!-- Mirrored from tfhtml.themepul.com/ovation/demo/contact.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 23 Sep 2025 10:46:54 GMT -->

</html>