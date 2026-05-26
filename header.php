<?php
include("conn.php");
?>
<!-- Font Awesome 5 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<!-- OR Font Awesome 6 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!--==============================
     Preloader
    ==============================-->
<div class="preloader ">
    <div class="preloader-inner">
        <img src="assets/img/logo-white.svg" alt="ovation">
        <span class="loader"></span>
    </div>
</div>

<div class="sidemenu-wrapper">
    <div class="sidemenu-content">
        <button class="closeButton sideMenuCls"><i class="fas fa-times"></i></button>
        <div class="widget footer-widget">
            <div class="widget-about">
                <div class="footer-logo">
                    <a href="index.html"><img src="assets/img/logo-white.svg" alt="Ovation"></a>
                </div>
                <p class="about-text">Lorem ipsum dolor sit amet consectetur adipiscing elit sociosqu integer, suscipit
                    nascetur aliquet posuere aptent vehicula ligula pulvinar praesent.</p>
                <div class="social-btn style2">
                    <a href="https://www.facebook.com/"><i class="fab fa-facebook"></i></a>
                    <a href="https://twitter.com/"><i class="fab fa-twitter"></i></a>
                    <a href="https://pinterest.com/"><i class="fab fa-pinterest-p"></i></a>
                    <a href="https://instagram.com/"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
        <div class="widget widget_nav_menu footer-widget">
            <h3 class="widget_title">Quick Links</h3>
            <ul class="menu">
                <li><a href="about.html">About Us</a></li>
                <li><a href="project-details.html">Our Mission</a></li>
                <li><a href="team.html">Meet The Teams</a></li>
                <li><a href="project.html">Our Projects</a></li>
                <li><a href="contact.html">Contact Us</a></li>
            </ul>
        </div>
    </div>
</div>

<!--==============================
    Mobile Menu
    ============================== -->
<style>

</style>
<div class="mobile-menu-wrapper">
    <div class="mobile-menu-area">
        <button class="menu-toggle"><i class="fas fa-times"></i></button>

        <div class="mobile-logo">
            <a href="index.php"><img src="assets/img/logo-white.svg" alt="Ovation"></a>
        </div>

        <div class="mobile-menu">
            <ul>
                <li><a href="index.php">Home</a></li>

                <?php
                // Fetch all categories
                $cat_sql = "SELECT * FROM category WHERE status = 1 AND header_status = 1 ORDER BY id DESC";
                $cat_res = mysqli_query($conn, $cat_sql);
                if (mysqli_num_rows($cat_res) > 0) {
                    while ($cat = mysqli_fetch_assoc($cat_res)) {
                        $cat_id = $cat['id'];

                        // Fetch sub categories
                        $sub_sql = "SELECT * FROM sub_categary WHERE category_id = $cat_id AND status = 1";
                        $sub_res = mysqli_query($conn, $sub_sql);

                        if (mysqli_num_rows($sub_res) > 0) {
                            echo '<li class="mobile-menu-item has-submenu">
                            <a href="javascript:void(0);" class="submenu-toggle">' . $cat['name'] . '</a>
                            <ul class="mobile-submenu">';
                            while ($sub = mysqli_fetch_assoc($sub_res)) {
                                echo '<li><a href="portfolio.php?sub_id=' . $sub['id'] . '">' . $sub['sub_categories'] . '</a></li>';
                            }
                            echo '</ul></li>';
                        } else {
                            // No subcategories
                            echo '<li><a href="project.php?cat_id=' . $cat_id . '">' . $cat['name'] . '</a></li>';
                        }
                    }
                }
                ?>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>


    </div>

</div>

<!--==============================
    Header Area
    ==============================-->

<style>
    /* Container ko limit karein ki sirf 5 items visible ho */
    .main-menu {
        width: calc(5 * 170px);
        overflow-x: auto;
    }

    /* UL ko horizontal flex line me rakhein */
    .main-menu ul {
        display: flex;
        flex-wrap: nowrap;
        padding: 0;
        margin: 0;
        list-style: none;
    }

    /* Each LI ko shrink na hone dein */
    /* .main-menu ul li {
        flex: 0 0 auto;
        margin-right: 10px;
        box-sizing: border-box;
    } */

    .main-menu::-webkit-scrollbar {
        display: none;
    }
</style>
<style>
    /* MOST IMPORTANT FIX */
    .menu-area {
        overflow: visible;
        position: relative;
    }

    .main-menu {
        overflow-x: visible;
        overflow-y: visible;
        /* dropdown dikhe */
        position: relative;
        /* sub-menu ka reference */
        white-space: nowrap;
        /* items ek line me */
    }



    /* .sub-menu {
        position: absolute !important;
        z-index: 999999 !important;
    } */
</style>
<style>
    /* SUB-MENU KO ALWAYS VERTICAL RAKHO */
    .sub-menu {
        display: block !important;
        flex-direction: column !important;
        white-space: nowrap;
    }

    .sub-menu li {
        display: block !important;
        width: 100%;
    }

    .sub-menu li a {
        display: block !important;
        padding: 8px 15px;
    }
    /* 🔥 GAP REMOVE FIX */
.main-menu ul li {
    line-height: 1;
}

.main-menu ul li > a {
    display: inline-flex;
    align-items: center;
    line-height: normal;
}

/* dropdown ko bilkul chipka de */
.sub-menu {
    top: 100%;
    margin-top: 0 !important;
}
.menu-item-has-children > a {
    padding-bottom: 0;
}
/* ✅ PARENT ko anchor banao */
.main-menu ul li.menu-item-has-children {
    position: relative;
}

/* ✅ Dropdown bilkul menu ke niche */
.main-menu ul li.menu-item-has-children > .sub-menu {
    position: absolute;
    top: 100%;
    left: 0;
    margin-top: 5px; /* 🔥 GAP REMOVE */
    padding-top: 0;
    z-index: 99999;
}

/* ✅ Anchor height fix */
.main-menu ul li > a {
    display: inline-flex;
    align-items: center;
    padding-bottom: 6px; /* optional */
    line-height: 1.2;
}

/* ❌ Theme ka unwanted gap hatao */
.sub-menu::before,
.sub-menu::after {
    display: none !important;
}

</style>
<?php
$current_page = basename($_SERVER['PHP_SELF']);
$active_cat = $_GET['cat_id'] ?? '';
$active_sub = $_GET['sub_id'] ?? '';
?>

<header class="nav-header header-layout1">

    <div class="sticky-wrapper">
        <!-- Main Menu Area -->
        <div class="menu-area">
            <div class="container-fluid">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto">
                        <div class="header-logo">
                            <a href="index.php"><img src="assets/img/logo.svg" alt="logo"></a>
                        </div>
                    </div>
                    <div class="col-auto">
                       <nav class="main-menu d-none d-lg-inline-block">
<ul>

<li class="<?= ($current_page == 'index.php') ? 'active' : '' ?>">
    <a href="index.php">Home</a>
</li>
<style>
    .main-menu ul li.active > a {
    color: #c48f6a; /* exact hover color */
}

</style>
<?php
$cat_sql = "SELECT * FROM category WHERE status = 1 AND header_status = 1 ORDER BY id DESC";
$cat_res = mysqli_query($conn, $cat_sql);

while ($cat = mysqli_fetch_assoc($cat_res)) {

    $cat_id = $cat['id'];
    $is_cat_active = ($current_page == 'project.php' && $active_cat == $cat_id);

    $sub_sql = "SELECT * FROM sub_categary WHERE category_id = $cat_id AND status = 1";
    $sub_res = mysqli_query($conn, $sub_sql);

    $has_active_sub = false;
    $sub_html = '';

    while ($sub = mysqli_fetch_assoc($sub_res)) {
        if ($current_page == 'portfolio.php' && $active_sub == $sub['id']) {
            $has_active_sub = true;
        }

        $sub_html .= '<li class="'.(($active_sub == $sub['id']) ? 'active' : '').'">
            <a href="portfolio.php?sub_id='.$sub['id'].'">'.$sub['sub_categories'].'</a>
        </li>';
    }

    $active_class = ($is_cat_active || $has_active_sub) ? 'active' : '';

    echo '<li class="menu-item-has-children '.$active_class.'">
        <a href="project.php?cat_id='.$cat_id.'">'.$cat['name'].'</a>';

    if ($sub_html != '') {
        echo '<ul class="sub-menu">'.$sub_html.'</ul>';
    }

    echo '</li>';
}
?>

</ul>
</nav>


                        <div class="navbar-right d-inline-flex d-lg-none">
                            <button type="button" class="menu-toggle icon-btn"><i class="fas fa-bars"></i></button>
                        </div>
                    </div>
                    <div class="col-auto d-none d-lg-block">
                        <div class="header-button">
                            <a href="contact.php" class="btn d-none d-xl-block">
                                GET A QUOTATION
                            </a>
                            <!-- <button type="button" class="sidebar-btn sideMenuToggler">
                                Menu
                            </button> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- WhatsApp Floating Button -->
<a href="https://wa.me/6355231341" class="whatsapp-float hidden" target="_blank">
    <img src="assets/img/R.png" alt="WhatsApp" class="whatsapp-icon">
</a>


<style>
    .whatsapp-float {
        position: fixed;
        bottom: 90px;
        right: 29px;
        z-index: 99999;
        background: #67d991;
        padding: 12px;
        border-radius: 50%;
        transition: 0.3s ease;
        opacity: 1;
        visibility: visible;
    }

    .whatsapp-float.hidden {
        opacity: 0;
        visibility: hidden;
        transform: translateY(20px);
        /* same behaviour jese scroll top btn slide hota hai */
    }

    .whatsapp-icon {
        width: 28px;
        height: 28px;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const menuToggle = document.querySelector('.menu-toggle');
        const mobileMenu = document.querySelector('.mobile-menu');

        menuToggle.addEventListener('click', function () {
            mobileMenu.classList.toggle('active');
            menuToggle.classList.toggle('open'); // optional: icon toggle
        });
    });
</script>
<script>
    window.addEventListener('scroll', function () {
        const wp = document.querySelector('.whatsapp-float');

        if (window.scrollY > 150) {
            wp.classList.remove('hidden');  // Show icon
        } else {
            wp.classList.add('hidden');  // Hide icon
        }
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".has-submenu > .submenu-toggle").forEach(toggle => {
            toggle.addEventListener("click", function (e) {
                e.preventDefault();
                const submenu = this.parentElement.querySelector(".mobile-submenu");
                if (submenu.style.display === "block") {
                    submenu.style.display = "none";
                } else {
                    submenu.style.display = "block";
                }
            });
        });
    });

</script>