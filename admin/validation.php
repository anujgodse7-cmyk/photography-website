  <?php
  session_start();
  include("connection.php");

  /* ---- UPDATE (modal se aata hai) ---- */
  if (isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $name = $_POST['name'];
    $old_image = $_POST['old_image'] ?? '';

    $profile_image = $old_image;

    if (!empty($_FILES['category']['name'])) {
      $img = $_FILES['category']['name'];
      $tmp = $_FILES['category']['tmp_name'];
      // ensure folder exists: images/
      if (!is_dir('images')) {
        @mkdir('images', 0777, true);
      }
      $target_file = 'images/' . $img;

      if (move_uploaded_file($tmp, $target_file)) {
        $profile_image = $target_file;
        if ($old_image && file_exists($old_image)) {
          @unlink($old_image);
        }


      }
    }

    $sql = "UPDATE category SET name='$name', image='$profile_image' WHERE id='$id'";
    mysqli_query($conn, $sql);

    header("Location: validation.php");
    exit;
  }

  /* ---- INSERT (submit button se aata hai) ---- */
  if (isset($_POST['submit'])) {
    $name = $_POST['name'];

    $img = $_FILES['category']['name'];
    $tmp = $_FILES['category']['tmp_name'];

    if (!is_dir('images')) {
      @mkdir('images', 0777, true);
    }
    $target_file = 'images/' . $img;

    $profile_image = '';
    if (move_uploaded_file($tmp, $target_file)) {
      $profile_image = $target_file;
    }

    $i = "INSERT INTO category(name,image) VALUES('$name','$profile_image')";
    mysqli_query($conn, query: $i);

    header("Location: validation.php");
    exit;
  }

  /* ---------------- UPDATE ---------------- */

  /* ---------------- FINAL UPDATE CODE ---------------- */
  if (isset($_POST['update'])) {
    $id = intval($_POST['id']);

    // Fetch old record
    $res = mysqli_query($conn, "SELECT * FROM category WHERE id='$id'");
    $old = mysqli_fetch_assoc($res);

    $old_name = $old['name'];
    $old_image = $old['image'];

    // ✅ Name update check
    $name = trim($_POST['name']);
    if ($name == "" || $name == $old_name) {
      $final_name = $old_name;      // no change
    } else {
      $final_name = $name;          // changed name
    }

    // ✅ Image update check
    $final_image = $old_image;
    if (!empty($_FILES['category']['name'])) {

      $img = time() . "_" . basename($_FILES['category']['name']);
      $tmp = $_FILES['category']['tmp_name'];

      if (!is_dir("images")) {
        mkdir("images");
      }

      $newPath = "images/" . $img;

      if (move_uploaded_file($tmp, $newPath)) {
        $final_image = $newPath;

        // delete old image
        if ($old_image && file_exists($old_image)) {
          unlink($old_image);
        }
      }
    }

    // ✅ Update final values
    mysqli_query($conn, "
          UPDATE category
          SET name='$final_name', image='$final_image'
          WHERE id='$id'
      ");

    header("Location: validation.php");
    exit;
  }


  // Toggle status
  if (isset($_GET['toggle_id'])) {
    $id = intval($_GET['toggle_id']);
    $res = mysqli_query($conn, "SELECT status FROM category WHERE id=$id");
    if ($row = mysqli_fetch_assoc($res)) {
      $newStatus = ($row['status'] == 1) ? 0 : 1;
      mysqli_query($conn, "UPDATE category SET status=$newStatus WHERE id=$id");
    }
    // Redirect back to validation.php to avoid resubmission
    header("Location: validation.php");
    exit;
  }

  // New header toggle
  if (isset($_GET['header_toggle_id'])) {
    $id = intval($_GET['header_toggle_id']);
    $sql = "UPDATE category SET header_status = IF(header_status=1, 0, 1) WHERE id = $id";
    mysqli_query($conn, $sql);
    header("Location: validation.php");
    exit;
  }

  // ---- DELETE operation ----
  if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);

    // Check if record exists
    $check = mysqli_query($conn, "SELECT image FROM category WHERE id = $id");
    if ($row = mysqli_fetch_assoc($check)) {
      // Delete image file if exists
      if (!empty($row['image']) && file_exists($row['image'])) {
        @unlink($row['image']);
      }

      // Delete record from DB
      mysqli_query($conn, "DELETE FROM category WHERE id = $id");
    }

    // Redirect back to avoid resubmission
    header("Location: validation.php");
    exit;
  }


  // Fetch all categories
  $result2 = mysqli_query($conn, "SELECT * FROM category ORDER BY id ASC");


  ?>

  <!DOCTYPE html>

  <html lang="en">


  <!-- Mirrored from yashadmin.dexignzone.com/admin/form-validation.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 04 Mar 2025 10:22:45 GMT -->

  <head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Lightbox CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">

    <!-- Lightbox JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>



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
      content="Photography admin">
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
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet">

    <link href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
    <link class="main-css" href="css/style.css" rel="stylesheet">

  </head>


  <body>

    <!--*******
          Preloader start
      ********-->
    <div id="preloader">
      <div>
        <img src="images/pre1.gif" alt="">
      </div>
    </div>
    <!--*******
          Preloader end
      ********-->


    <!--************
          Main wrapper start
      *************-->
    <div id="main-wrapper">

      <!--************
              Nav header start
          *************-->

      <!--************
              Chat box End
          *************-->


      <?php
      include("header.php");
      ?>

      <!--************
              Header start
          *************-->
      <div class="">

      </div>

      <!--************
              Header end ti-comment-alt
          *************-->

      <!--************
              Sidebar start
          *************-->

      <!--************
              Sidebar end
          *************-->

      <!--************
              Content body start
          *************-->
      <div class="content-body">
        <div class="container-fluid">

          <!-- row -->
          <div class="row">

            <div class="col-lg-12">
              <div class="card">
                <div class="card-header">
                  <h4 class="card-title">category</h4>
                </div>
                <div class="card-body">
                  <div class="basic-form">

                    <form class="form-validate-with-icon needs-validation" method="post" enctype="multipart/form-data"
                      novalidate>

                      <input type="hidden" name="id" id="editId">
                      <input type="hidden" name="old_image" id="oldImageInput">

                      <div class="row">
                        <!-- Name field -->
                        <div class="col-lg-4 mb-3">
                          <label class="text-label form-label required" for="nameInput">Name</label>
                          <div class="input-group">
                            <input type="text" class="form-control br-style" name="name" id="nameInput"
                              placeholder="Enter name" required>
                            <div class="invalid-feedback">Please enter a name.</div>
                          </div>
                        </div>

      <!-- Image field -->
  <div class="col-lg-4 mb-3">
      <label class="text-label form-label required">Image</label>

      <input 
          type="file" 
          class="form-control" 
          name="category" 
          id="imageInput"
          accept="image/*"
          <?php echo (!isset($edit_mode) || !$edit_mode) ? 'required' : ''; ?>
      >

      <div class="invalid-feedback">Please select an image.</div>

      <!-- Preview old / selected image below input -->
      <div style="margin-top:10px;">
          <img id="previewImage" 
              src="<?php echo $edit_image ?? ''; ?>" 
              width="100" 
              style="border-radius:8px; display:<?php echo !empty($edit_image) ? 'block' : 'none'; ?>;">
      </div>
  </div>



                        <!-- Buttons -->
                        <div class="col-lg-4 mb-3 vertical-radius">
                          <button type="submit" name="submit" id="submitBtn"
                            class="btn me-2 btn-primary my-4">Submit</button>
                          <button type="button" id="cancelEdit" class="btn btn-danger my-4"
                            style="display:none;">Cancel</button>
                        </div>
                      </div>
                    </form>

                  </div>

                </div>

              </div>

            </div>
          </div>
          <style>
            /* Table border and layout */
            .table,
            .table th,
            .table td {
              border: 1px solid #ddd !important;
              border-collapse: collapse;
            }

            .table th,
            .table td {
              padding: 5px;
              text-align: center;
              vertical-align: middle;
            }

            .table thead {
              background-color: #f9f9f9;
            }

            /* Fix image size */
            .table td img {
              width: 50px;
              height: 50px;
              object-fit: cover;
              border-radius: 8px;
              border: 1px solid #ccc;
            }

            /* Make action icons smaller */
            .table td i,
            .table td .fa,
            .table td svg {
              font-size: 16px !important;
              margin: 0 4px;
              vertical-align: middle;
            }

            /* If using button elements for icons */
            .table td button {
              padding: 2px 3px !important;
              font-size: 5px !important;
              line-height: 1 !important;
            }

            /* Make the Header column smaller */
            .table th:nth-child(4),
            .table td:nth-child(4) {
              width: 90px;
              /* adjust width as needed */
              text-align: center;
            }

            /* Keep other columns auto */
            .table th,
            .table td {
              white-space: nowrap;
            }

            /* Optional: tighter table overall */
            .table {
              border-collapse: collapse;
              table-layout: auto;
            }
          </style>
          <div class="table-responsive">
            <table class="table table-responsive-md">
              <thead>
                <tr>
                  <th style="width:80px;"><strong>ID </strong></th>
                  <th><strong>image</strong></th>
                  <th><strong>name</strong></th>
                  <th><strong>Header</strong></th>
                  <th style="width:80px;"><strong>Action</strong></th>
                  <!-- <th style="width:80px;"><strong>Header</strong></th>
            <th style="width:80px;"><strong>Update </strong></th>
            <th style="width:80px;"><strong>Delete </strong></th> -->


                  <?php
                  $conn = mysqli_connect($server, $db_user, $db_pass, $database);
                  $i2 = "SELECT * FROM category WHERE 1 ORDER BY id DESC";
                  $result2 = mysqli_query($conn, $i2);
                  $i = 1;
                  while ($fetch = mysqli_fetch_assoc($result2)) {
                    echo "";

                    ?>
                  <tr>
                    <td> <?php echo $i++; ?> </td>
                    <td>
                      <a href="<?php echo $fetch['image']; ?>" data-lightbox="admin-images"
                        data-title="<?php echo htmlspecialchars($fetch['name']); ?>">
                        <img src="<?php echo $fetch['image']; ?>" width="50" height="50" alt="">
                      </a>
                    </td>
                    <td>
                      <?php echo htmlspecialchars($fetch['name']); ?>
                    </td>

                    <style>
                      .circle-btn {
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        width: 20px;
                        height: 20px;
                        border-radius: 50%;
                        text-decoration: none;
                        border: none;
                        cursor: pointer;
                        transition: 0.3s;
                      }

                      .circle-btn i {
                        font-size: 18px;
                      }

                      /* Background colors */
                      .bg-light-pink {
                        background-color: #fce4ec;
                      }

                      .bg-light-blue {
                        background-color: #e3f2fd;
                      }

                      .bg-light-red {
                        background-color: #ffebee;
                      }

                      .bg-light-green {
                        background-color: #e8f5e9;
                      }

                      .bg-light-success {
                        background-color: #e0f2f1;
                      }

                      /* Optional: hover effect */
                      .circle-btn:hover {
                        opacity: 0.8;
                      }
                    </style>

                    </td>
                    <!-- <td>
      <?php if ($fetch['status'] == 1) { ?>
          <a href="validation.php?toggle_id=<?php echo $fetch['id']; ?>" 
            class="btn btn-success action-btn">
            <i class="fa-solid fa-toggle-on"></i>
          </a>
      <?php } else { ?>
          <a href="validation.php?toggle_id=<?php echo $fetch['id']; ?>" 
            class="btn btn-danger action-btn">
            <i class="fa-solid fa-toggle-off"></i>
          </a>
      <?php } ?>
  </td>
  <td>
      <?php if ($fetch['header_status'] == 1) { ?>
          <a href="validation.php?header_toggle_id=<?php echo $fetch['id']; ?>" 
            class="btn btn-info action-btn">
            <i class="fa-solid fa-toggle-on"></i>
          </a>
      <?php } else { ?>
          <a href="validation.php?header_toggle_id=<?php echo $fetch['id']; ?>" 
            class="btn btn-secondary action-btn">
            <i class="fa-solid fa-toggle-off"></i>
          </a>
      <?php } ?>
  </td>


  <td> 
      <button type="button" class="btn btn-warning action-btn"
          data-bs-toggle="modal"
          data-bs-target="#editModal<?php echo $fetch['id']; ?>">
          <i class="fas fa-edit"></i>
      </button>
  </td>

  <td>
      <a href="delete.php?id=<?php echo $fetch['id'] ?>" 
        class="btn btn-outline-danger action-btn">
        <i class="fa fa-trash-o"></i>
      </a>
  </td> -->


                    <td>



                      <!-- HEADER TOGGLE -->
                      <a href="validation.php?header_toggle_id=<?php echo $fetch['id']; ?>"
                        class="circle-btn <?php echo ($fetch['header_status'] == 1) ? 'bg-light-blue' : 'bg-light-pink'; ?>"
                        title="Header Toggle">
                        <i
                          class="fa-solid fa-toggle-<?php echo ($fetch['header_status'] == 1) ? 'on text-info' : 'off text-danger'; ?>"></i>
                      </a>
                    </td>

                    <td>
                      <div class="d-flex flex-row gap-3 align-items-center">
                        <!-- STATUS TOGGLE -->
                        <?php if ($fetch['status'] == 1) { ?>
                          <a href="validation.php?toggle_id=<?php echo $fetch['id']; ?>" class="circle-btn bg-light-green"
                            title="Active">
                            <i class="fa-solid fa-toggle-on text-success"></i>
                          </a>
                        <?php } else { ?>
                          <a href="validation.php?toggle_id=<?php echo $fetch['id']; ?>" class="circle-btn bg-light-pink"
                            title="Inactive">
                            <i class="fa-solid fa-toggle-off text-danger"></i>
                          </a>
                        <?php } ?>

                        <!-- EDIT BUTTON -->
                        <button type="button" class="circle-btn bg-light-blue edit-btn"
                          data-id="<?php echo $fetch['id']; ?>" data-name="<?php echo htmlspecialchars($fetch['name']); ?>"
                          data-image="<?php echo $fetch['image']; ?>" title="Edit">
                          <i class="fas fa-edit text-primary"></i>
                        </button>


                        <!-- DELETE BUTTON -->
                        <a href="validation.php?delete_id=<?php echo $fetch['id']; ?>"
                          class="circle-btn bg-light-red delete-btn" data-id="<?php echo $fetch['id']; ?>" title="Delete">
                          <i class="fa fa-trash text-danger"></i>
                        </a>


                      </div>
                    </td>






                    <!-- Edit Modal -->
                    <!-- <div class="modal fade" id="editModal<?php echo $fetch['id']; ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST" enctype="multipart/form-data">
          <div class="modal-header">
            <h5 class="modal-title">Edit Record #<?php echo $fetch['id']; ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body">
            <input type="hidden" name="id" value="<?php echo $fetch['id']; ?>">
            <input type="hidden" name="old_image" value="<?php echo $fetch['image']; ?>">

            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" name="name" value="<?php echo htmlspecialchars($fetch['name']); ?>" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Current Image</label><br>
              <img src="<?php echo $fetch['image']; ?>" width="100" alt=""><br><br>
              <input type="file" name="category" class="form-control">
              <div class="form-text">choose a new file.</div>
            </div>
          </div>

          <div class="modal-footer">
            <button type="submit" name="update" class="btn btn-primary">Save Changes</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          </div>
        </form>
      </div>
    </div>
  </div> -->

                    <?php
                    "";
                  }


                  ?>



                </tr>

              </thead>
              <tbody>
                <!-- <tr>
            <td><strong></strong></td>
            <td> </td>
            <td> </td>
            <td> </td>
            <td>
              <div >
                <div class="dropdown-menu">
                  <a class="dropdown-item" href="#">Edit</a>
                  <a class="dropdown-item" href="#">Delete</a>
                </div>
              </div>
            </td>
          </tr>
          <tr>
            -- <td><strong> </strong></td> -->
                <!-- <td> </td>
            <td> </td>
            <td> </td>
            <td>
              <div >  -->
                <!-- <div>
                </div>
              </div>
            </td>
          </tr>
          <tr>
            <td><strong> </strong></td>
            <td> </td>
            <td> </td>
            <td> </td>
            <td>
              <div >
                <div >
                </div>
              </div>
            </td>
          </tr>  -->
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <!--************
              Content body end
          *************-->


      <!--************
              Footer start
          *************-->
      <?php
      include("footeradmin.php");
      ?>
      <!--************
              Footer end
          *************-->

      <!--************
            Support ticket button start
          *************-->

      <!--************
            Support ticket button end
          *************-->


    </div>
    <!--************
          Main wrapper end
      *************-->

    <!--************
          Scripts
      *************-->
    <!-- Required vendors -->
    <script src="vendor/global/global.min.js"></script>

    <script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>

    <script src="js/custom.min.js"></script>
    <script src="js/deznav-init.js"></script>
    <script src="js/demo.js"></script>
    <script src="js/styleSwitcher.js"></script>
    <script>
      (function () {
        'use strict'

        // Fetch all the forms we want to apply custom Bootstrap validation styles to
        var forms = document.querySelectorAll('.needs-validation')

        // Loop over them and prevent submission
        Array.prototype.slice.call(forms)
          .forEach(function (form) {
            form.addEventListener('submit', function (event) {
              if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
              }

              form.classList.add('was-validated')
            }, false)
          })
      })()
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        // Attach event to all delete buttons
        document.querySelectorAll('.delete-btn').forEach(function (button) {
          button.addEventListener('click', function (e) {
            e.preventDefault(); // stop normal link navigation

            const deleteUrl = this.getAttribute('href');

            Swal.fire({
              title: "Are you sure?",
              text: "This action will permanently delete the record.",
              icon: "warning",
              showCancelButton: true,
              confirmButtonColor: "#d33",
              cancelButtonColor: "#3085d6",
              confirmButtonText: "Yes, delete it!",
              cancelButtonText: "Cancel"
            }).then((result) => {
              if (result.isConfirmed) {
                // Redirect if confirmed
                window.location.href = deleteUrl;
              }
            });
          });
        });
      });


  document.querySelectorAll(".edit-btn").forEach(button => {
      button.addEventListener("click", function () {
          const id = this.dataset.id;
          const name = this.dataset.name;
          const image = this.dataset.image;

          Swal.fire({
              title: "Edit Record",
              text: "Do you want to edit this record?",
              icon: "question",
              showCancelButton: true,
              confirmButtonText: "Yes, Edit"
          }).then((result) => {
              if (result.isConfirmed) {
                  const form = document.querySelector(".form-validate-with-icon");
                  form.querySelector("#editId").value = id;
                  form.querySelector("#nameInput").value = name;
                  form.querySelector("#oldImageInput").value = image;

                  const preview = form.querySelector("#previewImage");
                  preview.src = image;
                  preview.style.display = image ? 'block' : 'none';

                  // Remove 'required' on file input for edit
                  form.querySelector("#imageInput").removeAttribute('required');

                  // Button updates
                  const submitBtn = form.querySelector("#submitBtn");
                  submitBtn.textContent = "Update";
                  submitBtn.name = "update";
                  document.getElementById("cancelEdit").style.display = "inline-block";

                  setTimeout(() => {
                      form.scrollIntoView({ behavior: "smooth", block: "center" });
                  }, 400);
              }
          });
      });
  });

  // Cancel Edit
  document.getElementById("cancelEdit").addEventListener("click", function () {
      const form = document.querySelector(".form-validate-with-icon");
      form.reset();
      form.querySelector("#editId").value = "";
      form.querySelector("#oldImageInput").value = "";

      const preview = form.querySelector("#previewImage");
      preview.src = "";
      preview.style.display = "none";

      const submitBtn = form.querySelector("#submitBtn");
      submitBtn.textContent = "Submit";
      submitBtn.name = "submit";

      // Make image required again
      form.querySelector("#imageInput").setAttribute('required', 'required');

      this.style.display = "none";
  });

    </script>

  
    <script>
      // ✅ INSERT mode (default)
      function setInsertMode() {
        document.getElementById("imageInput").setAttribute("required", "required");
        document.getElementById("submitBtn").innerText = "Submit";
        document.getElementById("cancelEdit").style.display = "none";
      }

      // ✅ EDIT mode
      function setEditMode(oldImagePath, oldName) {

        // Fill old data
        document.getElementById("nameInput").value = oldName;
        document.getElementById("previewImage").src = oldImagePath;
        document.getElementById("previewImage").style.display = "block";

        // Image NOT required in EDIT
        document.getElementById("imageInput").removeAttribute("required");

        // Change button
        document.getElementById("submitBtn").innerText = "Update";
        document.getElementById("cancelEdit").style.display = "inline-block";
      }

      // ✅ Cancel Edit
      document.getElementById("cancelEdit").onclick = function () {
        document.getElementById("nameInput").value = "";
        document.getElementById("imageInput").value = "";
        document.getElementById("previewImage").style.display = "none";

        setInsertMode();
      };
    </script>


  </body>

  <!-- Mirrored from yashadmin.dexignzone.com/admin/form-validation.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 04 Mar 2025 10:22:45 GMT -->

  </html>