<?php
include("admin/connection.php"); // make sure this path is correct

// Fetch data from CMS table
$result = mysqli_query($conn, "SELECT * FROM cms_details LIMIT 1");
$data = mysqli_fetch_assoc($result);
?>


<!--==============================
        Footer Area
    ==============================-->
<footer class="footer-wrapper footer-layout1 overflow-hidden" data-bg-src="assets/img/bg/footer-1-bg.png">
    <div class="shape-mockup footer1-shape1 jump" data-top="20%" data-left="-2%">
        <img src="assets/img/normal/footer-1-shape1.png" alt="img">
    </div>
    <div class="shape-mockup footer1-shape2 jump-reverse" data-top="-10%" data-right="-10%">
        <img src="assets/img/normal/footer-1-shape2.png" alt="img">
    </div>
    <div class="container">
        <div class="footer-top">
            <div class="row align-items-center justify-content-between">
                <div class="col-sm-auto">
                    <div class="footer-logo mb-40 mb-sm-0">
                        <a href="index.php"><img src="assets/img/logo.svg" alt="logo"></a>
                    </div>
                </div>
                <div class="col-sm-auto">
                    <div class="social-btn style2">
                        <?php if (!empty($data['facebook'])) { ?>
                            <a href="<?php echo $data['facebook']; ?>" target="_blank">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        <?php } ?>

                        <?php if (!empty($data['twitter'])) { ?>
                            <a href="<?php echo $data['twitter']; ?>" target="_blank">
                                <i class="fab fa-twitter"></i>
                            </a>
                        <?php } ?>

                        <?php if (!empty($data['behance'])) { ?>
                            <a href="<?php echo $data['behance']; ?>" target="_blank">
                                <i class="fab fa-behance"></i>
                            </a>
                        <?php } ?>

                        <?php if (!empty($data['youtube'])) { ?>
                            <a href="<?php echo $data['youtube']; ?>" target="_blank">
                                <i class="fab fa-youtube"></i>
                            </a>
                        <?php } ?>
                    </div>

                </div>
            </div>
        </div>
        <div class="widget-area">

            <div class="row justify-content-between">
                <div class="col-md-12 ">
                    <div class="widget footer-widget">
                        <div class="widget-contact">
                            <h3 class="widget_title">Contact Info</h3>
                            <ul class="contact-info-list d-flex flex-wrap"
                                style="list-style:none; padding:0; margin: 0; gap:190px;">
                                <li><i class="fas fa-phone"></i> Reception: +91 <?php echo $data['phone'] ?? 'N/A'; ?>
                                </li>
                                <li><i class="fas fa-building"></i> Office: <?php echo $data['city'] ?? 'N/A'; ?></li>
                                <li><i class="fas fa-envelope"></i> E-mail: <?php echo $data['email'] ?? 'N/A'; ?></li>
                                <li><i class="fas fa-map-marker-alt"></i> Address:
                                    <?php echo $data['address'] ?? 'N/A'; ?>
                                </li>
                            </ul>

                        </div>
                    </div>
                </div>
                <style>
                    .contact-info-list {
                        display: flex;
                        flex-wrap: wrap;
                        align-items: flex-start;
                        gap: 120px !important;
                        /* inline 190px ko override */
                    }

                    /* Desktop: 4 equal columns */
                    .contact-info-list li {
                        flex: 0 0 25%;
                        max-width: 18%;
                        white-space: normal;
                        word-break: break-word;
                        line-height: 1.6;
                    }

                    /* icon spacing */
                    .contact-info-list li i {
                        margin-right: 6px;
                    }

                    /* 📱 Mobile */
                    @media (max-width: 991px) {
                        .contact-info-list {
                            gap: 20px !important;
                        }

                        .contact-info-list li {
                            flex: 0 0 100%;
                            max-width: 100%;
                        }
                    }
                </style>


                <div class="footer-menu-area">
                    <ul class="footer-menu-list">
                        <?php
                        if ($conn) {
                            $cat_sql = $cat_sql = "SELECT * FROM category  WHERE status = 1 AND header_status = 1  ORDER BY id DESC";
                            $cat_res = mysqli_query($conn, $cat_sql);
                            if ($cat_res && mysqli_num_rows($cat_res) > 0) {
                                while ($cat = mysqli_fetch_assoc($cat_res)) {
                                    ?>
                                    <li>
                                        <a href="project.php?cat_id=<?php echo $cat['id']; ?>">
                                            <?php echo htmlspecialchars($cat['name']); ?>
                                        </a>
                                    </li>
                                    <?php
                                }
                            }
                        }
                        ?>
                    </ul>
                </div>

            </div>
        </div>
    </div>
    <div class="copyright-wrap text-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-auto align-self-center">
                    <p class="copyright-text">© 2025 </p>
                    <p class="copyright-text"><a href="https://webmastersinfotech.in/">Webmasters.</a> All Rights
                        Reserved.</p>
                </div>
            </div>
        </div>
    </div>
</footer>

<!--********************************
            Code End  Here 
    ******************************** -->