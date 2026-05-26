<?php
session_start();

$current_page = basename($_SERVER['PHP_SELF']);


?>
<!--**********************************
			Nav header start
		***********************************-->
<!-- FAVICON TOP LOGO	 -->
<link rel="shortcut icon" type="image/png" href="images/adminlogo3.png">
<div class="nav-header">
	<a href="index.php" class="brand-logo">
		<img src="./images/adminlogo1.png" alt="Logo" style="height: 45px; width:500px object-fit: contain;">
	</a>

	<!-- <div class="nav-control">
		<div class="hamburger">
			<span class="line">
				<svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path
						d="M10.7468 5.58925C11.0722 5.26381 11.0722 4.73617 10.7468 4.41073C10.4213 4.0853 9.89369 4.0853 9.56826 4.41073L4.56826 9.41073C4.25277 9.72622 4.24174 10.2342 4.54322 10.5631L9.12655 15.5631C9.43754 15.9024 9.96468 15.9253 10.3039 15.6143C10.6432 15.3033 10.6661 14.7762 10.3551 14.4369L6.31096 10.0251L10.7468 5.58925Z"
						fill="#452B90" />
					<path opacity="0.3"
						d="M16.5801 5.58924C16.9056 5.26381 16.9056 4.73617 16.5801 4.41073C16.2547 4.0853 15.727 4.0853 15.4016 4.41073L10.4016 9.41073C10.0861 9.72622 10.0751 10.2342 10.3766 10.5631L14.9599 15.5631C15.2709 15.9024 15.798 15.9253 16.1373 15.6143C16.4766 15.3033 16.4995 14.7762 16.1885 14.4369L12.1443 10.0251L16.5801 5.58924Z"
						fill="#452B90" />
				</svg>
			</span>
		</div>
	</div> -->
</div>
<!--**********************************
			Nav header end
		***********************************-->

<!--**********************************
			Chat box start
		***********************************-->

<!--**********************************
			Chat box End
		***********************************-->

<!--**********************************
			Header start 
		***********************************-->

<div class="header">
	<div class="header-content">
		<nav class="navbar navbar-expand">
			<div class="collapse navbar-collapse justify-content-between">
				<div class="header-left">
					<div class="dashboard_bar">
						ADMIN
					</div>
				</div>

				<div class="header-right d-flex align-items-center">

					<li class="nav-item ps-3">
						<div class="dropdown header-profile2">
							<a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown"
								aria-expanded="false">
								<div class="header-info2 d-flex align-items-center">
									<div class="header-media">
										<img src="OIP (3).jpg" alt="">
									</div>
								</div>
							</a>
							<div class="dropdown-menu dropdown-menu-end">
								<div class="card border-0 mb-0">
									<div class="card-header py-2">
										<div class="products">
											<img src="OIP (3).jpg" class="avatar avatar-md" alt="">
											<div>
												<h6><?php if (isset($_SESSION['username'])) { ?>
						<li class="nav-item">
							<a class="nav-link" href="#">
								<?php echo $_SESSION['username']; ?>
							</a>
						</li>
					<?php } ?>
					</h6>
					<span>Web Designer</span>
				</div>
			</div>
	</div>
	<div class="card-body px-0 py-2">
		<a href="logout.php" class="dropdown-item ai-icon ">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path fill-rule="evenodd" clip-rule="evenodd"
					d="M11.9848 15.3462C8.11714 15.3462 4.81429 15.931 4.81429 18.2729C4.81429 20.6148 8.09619 21.2205 11.9848 21.2205C15.8524 21.2205 19.1543 20.6348 19.1543 18.2938C19.1543 15.9529 15.8733 15.3462 11.9848 15.3462Z"
					stroke="var(--primary)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
				<path fill-rule="evenodd" clip-rule="evenodd"
					d="M11.9848 12.0059C14.5229 12.0059 16.58 9.94779 16.58 7.40969C16.58 4.8716 14.5229 2.81445 11.9848 2.81445C9.44667 2.81445 7.38857 4.8716 7.38857 7.40969C7.38 9.93922 9.42381 11.9973 11.9524 12.0059H11.9848Z"
					stroke="var(--primary)" stroke-width="1.42857" stroke-linecap="round" stroke-linejoin="round" />
			</svg>


			<span class="ms-2 text-danger">Logout </span>
		</a>
	</div>
</div>

</div>
</div>
</li>
</ul>
</div>
</div>
</nav>
</div>
</div>
<!--**********************************
			Header end ti-comment-alt
		***********************************-->

<!--**********************************
			Sidebar start
		***********************************-->

<div class="deznav">
	<div class="deznav-scroll">
		<ul class="metismenu" id="menu">


			<li>
				<a href="index.php">
					<div class="menu-icon">
						 <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_113_177)">
                                <path
                                    d="M17 4H6C4.79111 4 4 4.7 4 6V18C4 19.3 4.79111 20 6 20H18C19.2 20 20 19.3 20 18V7.20711C20 7.0745 19.9473 6.94732 19.8536 6.85355L17 4ZM17 11H7V4H17V11Z"
                                    fill="#90959F" />
                                <path opacity="0.3"
                                    d="M14.5 4H12.5C12.2239 4 12 4.22386 12 4.5V8.5C12 8.77614 12.2239 9 12.5 9H14.5C14.7761 9 15 8.77614 15 8.5V4.5C15 4.22386 14.7761 4 14.5 4Z"
                                    fill="white" />
                            </g>
                            <defs>
                                <clipPath id="clip0_113_177">
                                    <rect width="24" height="24" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
					</div>
					<span class="nav-text">DASHBOARD</span>
				</a>
			</li>
			<li>
				<a href="validation.php">
					<div class="menu-icon">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_113_177)">
                                <path
                                    d="M17 4H6C4.79111 4 4 4.7 4 6V18C4 19.3 4.79111 20 6 20H18C19.2 20 20 19.3 20 18V7.20711C20 7.0745 19.9473 6.94732 19.8536 6.85355L17 4ZM17 11H7V4H17V11Z"
                                    fill="#90959F" />
                                <path opacity="0.3"
                                    d="M14.5 4H12.5C12.2239 4 12 4.22386 12 4.5V8.5C12 8.77614 12.2239 9 12.5 9H14.5C14.7761 9 15 8.77614 15 8.5V4.5C15 4.22386 14.7761 4 14.5 4Z"
                                    fill="white" />
                            </g>
                            <defs>
                                <clipPath id="clip0_113_177">
                                    <rect width="24" height="24" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
					</div>
					<span class="nav-text">MANAGE CATEGORY</span>
				</a>
			</li>

			<li>
				<a href="subcategary.php">
					<div class="menu-icon">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_113_177)">
                                <path
                                    d="M17 4H6C4.79111 4 4 4.7 4 6V18C4 19.3 4.79111 20 6 20H18C19.2 20 20 19.3 20 18V7.20711C20 7.0745 19.9473 6.94732 19.8536 6.85355L17 4ZM17 11H7V4H17V11Z"
                                    fill="#90959F" />
                                <path opacity="0.3"
                                    d="M14.5 4H12.5C12.2239 4 12 4.22386 12 4.5V8.5C12 8.77614 12.2239 9 12.5 9H14.5C14.7761 9 15 8.77614 15 8.5V4.5C15 4.22386 14.7761 4 14.5 4Z"
                                    fill="white" />
                            </g>
                            <defs>
                                <clipPath id="clip0_113_177">
                                    <rect width="24" height="24" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
					</div>
					<span class="nav-text">SUB-CATEGORY</span>
				</a>
			</li>
			<li>
				<a href="slider.php">
					<div class="menu-icon">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_113_177)">
                                <path
                                    d="M17 4H6C4.79111 4 4 4.7 4 6V18C4 19.3 4.79111 20 6 20H18C19.2 20 20 19.3 20 18V7.20711C20 7.0745 19.9473 6.94732 19.8536 6.85355L17 4ZM17 11H7V4H17V11Z"
                                    fill="#90959F" />
                                <path opacity="0.3"
                                    d="M14.5 4H12.5C12.2239 4 12 4.22386 12 4.5V8.5C12 8.77614 12.2239 9 12.5 9H14.5C14.7761 9 15 8.77614 15 8.5V4.5C15 4.22386 14.7761 4 14.5 4Z"
                                    fill="white" />
                            </g>
                            <defs>
                                <clipPath id="clip0_113_177">
                                    <rect width="24" height="24" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
					</div>
					<span class="nav-text">SLIDER</span>
				</a>
			</li>
			<li class="<?php echo ($current_page == 'portfolio.php') ? 'mm-active' : ''; ?>">
    <a href="portfolio.php" class="<?php echo ($current_page == 'portfolio.php') ? 'active' : ''; ?>">
        <div class="menu-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_113_177)">
                    <path
                        d="M17 4H6C4.79111 4 4 4.7 4 6V18C4 19.3 4.79111 20 6 20H18C19.2 20 20 19.3 20 18V7.20711C20 7.0745 19.9473 6.94732 19.8536 6.85355L17 4ZM17 11H7V4H17V11Z"
                        fill="#90959F" />
                    <path opacity="0.3"
                        d="M14.5 4H12.5C12.2239 4 12 4.22386 12 4.5V8.5C12 8.77614 12.2239 9 12.5 9H14.5C14.7761 9 15 8.77614 15 8.5V4.5C15 4.22386 14.7761 4 14.5 4Z"
                        fill="white" />
                </g>
            </svg>
        </div>
        <span class="nav-text">PORTFOLIO</span>
    </a>
</li>

			<li>
				<a href="testimonials.php">
					<div class="menu-icon">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_113_177)">
                                <path
                                    d="M17 4H6C4.79111 4 4 4.7 4 6V18C4 19.3 4.79111 20 6 20H18C19.2 20 20 19.3 20 18V7.20711C20 7.0745 19.9473 6.94732 19.8536 6.85355L17 4ZM17 11H7V4H17V11Z"
                                    fill="#90959F" />
                                <path opacity="0.3"
                                    d="M14.5 4H12.5C12.2239 4 12 4.22386 12 4.5V8.5C12 8.77614 12.2239 9 12.5 9H14.5C14.7761 9 15 8.77614 15 8.5V4.5C15 4.22386 14.7761 4 14.5 4Z"
                                    fill="white" />
                            </g>
                            <defs>
                                <clipPath id="clip0_113_177">
                                    <rect width="24" height="24" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
					</div>
					<span class="nav-text">TESTIMONIALS</span>
				</a>
			</li>
			<li>
				<a href="contactus.php">
					<div class="menu-icon">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_113_177)">
                                <path
                                    d="M17 4H6C4.79111 4 4 4.7 4 6V18C4 19.3 4.79111 20 6 20H18C19.2 20 20 19.3 20 18V7.20711C20 7.0745 19.9473 6.94732 19.8536 6.85355L17 4ZM17 11H7V4H17V11Z"
                                    fill="#90959F" />
                                <path opacity="0.3"
                                    d="M14.5 4H12.5C12.2239 4 12 4.22386 12 4.5V8.5C12 8.77614 12.2239 9 12.5 9H14.5C14.7761 9 15 8.77614 15 8.5V4.5C15 4.22386 14.7761 4 14.5 4Z"
                                    fill="white" />
                            </g>
                            <defs>
                                <clipPath id="clip0_113_177">
                                    <rect width="24" height="24" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
					</div>
					<span class="nav-text">CONTACT US</span>
				</a>
			</li>
			<li>
				<a href="homesetting.php">
					<div class="menu-icon">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_113_177)">
                                <path
                                    d="M17 4H6C4.79111 4 4 4.7 4 6V18C4 19.3 4.79111 20 6 20H18C19.2 20 20 19.3 20 18V7.20711C20 7.0745 19.9473 6.94732 19.8536 6.85355L17 4ZM17 11H7V4H17V11Z"
                                    fill="#90959F" />
                                <path opacity="0.3"
                                    d="M14.5 4H12.5C12.2239 4 12 4.22386 12 4.5V8.5C12 8.77614 12.2239 9 12.5 9H14.5C14.7761 9 15 8.77614 15 8.5V4.5C15 4.22386 14.7761 4 14.5 4Z"
                                    fill="white" />
                            </g>
                            <defs>
                                <clipPath id="clip0_113_177">
                                    <rect width="24" height="24" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
					</div>
					<span class="nav-text">HOME SETTINGS</span>
				</a>
			</li>
			<li>
				<a href="cmsdetails.php">
					<div class="menu-icon">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_113_177)">
                                <path
                                    d="M17 4H6C4.79111 4 4 4.7 4 6V18C4 19.3 4.79111 20 6 20H18C19.2 20 20 19.3 20 18V7.20711C20 7.0745 19.9473 6.94732 19.8536 6.85355L17 4ZM17 11H7V4H17V11Z"
                                    fill="#90959F" />
                                <path opacity="0.3"
                                    d="M14.5 4H12.5C12.2239 4 12 4.22386 12 4.5V8.5C12 8.77614 12.2239 9 12.5 9H14.5C14.7761 9 15 8.77614 15 8.5V4.5C15 4.22386 14.7761 4 14.5 4Z"
                                    fill="white" />
                            </g>
                            <defs>
                                <clipPath id="clip0_113_177">
                                    <rect width="24" height="24" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
					</div>
					<span class="nav-text">CMS DETAILS</span>
				</a>
			</li>

			<!-- <li>
	<a href="blog.php">
		<div class="menu-icon">
	   </div>
		<span class="nav-text">Blog</span>
	</a>
</li> -->


	</div>
	<span class="nav-text">Table</span>
	</a>

	</li>
	<li><a class="has-arrow " href="javascript:void(0);" aria-expanded="false">
			<div class="menu-icon">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<g opacity="0.5">
						<path opacity="0.4"
							d="M2.00018 11.0785C2.05018 13.4165 2.19018 17.4155 2.21018 17.8565C2.28118 18.7995 2.64218 19.7525 3.20418 20.4245C3.98618 21.3675 4.94918 21.7885 6.29218 21.7885C8.14818 21.7985 10.1942 21.7985 12.1812 21.7985C14.1762 21.7985 16.1122 21.7985 17.7472 21.7885C19.0712 21.7885 20.0642 21.3565 20.8362 20.4245C21.3982 19.7525 21.7592 18.7895 21.8102 17.8565C21.8302 17.4855 21.9302 13.1445 21.9902 11.0785H2.00018Z"
							fill="white" />
						<path
							d="M11.2454 15.3842V16.6782C11.2454 17.0922 11.5814 17.4282 11.9954 17.4282C12.4094 17.4282 12.7454 17.0922 12.7454 16.6782V15.3842C12.7454 14.9702 12.4094 14.6342 11.9954 14.6342C11.5814 14.6342 11.2454 14.9702 11.2454 15.3842Z"
							fill="white" />
						<path fill-rule="evenodd" clip-rule="evenodd"
							d="M10.2113 14.5564C10.1113 14.9194 9.7623 15.1514 9.38431 15.1014C6.8333 14.7454 4.39531 13.8404 2.33731 12.4814C2.12631 12.3434 2.00031 12.1074 2.00031 11.8554V8.3894C2.00031 6.2894 3.71231 4.5814 5.81731 4.5814H7.78431C7.97231 3.1294 9.20231 2.0004 10.7043 2.0004H13.2863C14.7873 2.0004 16.0183 3.1294 16.2063 4.5814H18.1833C20.2823 4.5814 21.9903 6.2894 21.9903 8.3894V11.8554C21.9903 12.1074 21.8633 12.3424 21.6543 12.4814C19.5923 13.8464 17.1443 14.7554 14.5763 15.1104C14.5413 15.1154 14.5073 15.1174 14.4733 15.1174C14.1343 15.1174 13.8313 14.8884 13.7463 14.5524C13.5443 13.7564 12.8213 13.1994 11.9903 13.1994C11.1483 13.1994 10.4333 13.7444 10.2113 14.5564ZM13.2863 3.5004H10.7043C10.0313 3.5004 9.46931 3.9604 9.30131 4.5814H14.6883C14.5203 3.9604 13.9583 3.5004 13.2863 3.5004Z"
							fill="white" />
					</g>
				</svg>
			</div>
			<span class="nav-text">Pages</span>
		</a>

	</li>
	</ul>
	<div class="copyright">
		<p>Yash Admin Sales Management System © <span class="current-year">2024</span> All Rights Reserved
		</p>
		<p>Made with <span class="heart"></span> by DexignZone</p>
	</div>
</div>
</div>

<!--**********************************
			Sidebar end
		***********************************-->