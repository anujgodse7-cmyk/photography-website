<?php
session_start();
include("connection.php");

/* ---- UPDATE (modal se aata hai) ---- */
if (isset($_POST['update'])) {
  $id = (int) $_POST['id'];
  $slidername = mysqli_real_escape_string($conn, $_POST['slidername']);
  $description = mysqli_real_escape_string($conn, $_POST['description']);
  $old_image = $_POST['old_image'] ?? '';

  $profile_image = $old_image;

  if (!empty($_FILES['sliderimage']['name'])) {
    $img = $_FILES['sliderimage']['name'];
    $tmp = $_FILES['sliderimage']['tmp_name'];

    if (!is_dir('sliderimages')) {
      @mkdir('sliderimages', 0777, true);
    }
    $target_file = 'sliderimages/' . $img;

    if (move_uploaded_file($tmp, $target_file)) {
      $profile_image = $target_file;
      if ($old_image && file_exists($old_image)) {
        @unlink($old_image);
      }
    }
  }

  // Execute the update query
  $sql = "UPDATE slider1 
            SET slidername='$slidername', 
                sliderimage='$profile_image',
                description='$description'
            WHERE id=$id";

  $result = mysqli_query($conn, $sql);

  if (!$result) {
    die("Error updating record: " . mysqli_error($conn));
  }

  header("Location: slider.php");
  exit;
}


/* ---- INSERT (submit button se aata hai) ---- */
if (isset($_POST['submit'])) {
  $slidername = $_POST['slidername'];
  $description = $_POST['description'];
  $img = $_FILES['sliderimage']['name'];
  $tmp = $_FILES['sliderimage']['tmp_name'];


  if (!is_dir('sliderimages')) {
    @mkdir('sliderimages', 0777, true);
  }
  $target_file = 'sliderimages/' . $img;

  $profile_image = '';
  if (move_uploaded_file($tmp, $target_file)) {
    $profile_image = $target_file;
  }
  $i = "INSERT INTO slider1(slidername, sliderimage,description) 
      VALUES('$slidername','$profile_image','$description')";

  mysqli_query($conn, $i);

  header("Location: slider.php");
  exit;
}


if (isset($_GET['delete_id'])) {
  $id = intval($_GET['delete_id']);

  // Check if record exists
  $check = mysqli_query($conn, "SELECT * FROM slider1 WHERE id=$id");
  if (mysqli_num_rows($check) > 0) {
    mysqli_query($conn, "DELETE FROM slider1 WHERE id=$id");
    $msg = "Record deleted successfully.";
  } else {
    $err = "Record not found!";
  }

  header("Location: slider.php");
  exit;
}
/* ---- DELETE RECORD ---- */
if (isset($_GET['delete_id'])) {
  $id = intval($_GET['delete_id']);

  // Check if record exists
  $check = mysqli_query($conn, "SELECT sliderimage FROM slider1 WHERE id=$id");
  if ($row = mysqli_fetch_assoc($check)) {
    // Delete image from folder if exists
    if (!empty($row['sliderimage']) && file_exists($row['sliderimage'])) {
      @unlink($row['sliderimage']);
    }

    // Delete record
    mysqli_query($conn, "DELETE FROM slider1 WHERE id=$id");
  }

  header("Location: slider.php");
  exit;
}



// Handle status toggle
if (isset($_GET['toggle_id'])) {
  $id = intval($_GET['toggle_id']);
  $check = mysqli_query($conn, "SELECT status FROM slider1 WHERE id=$id");
  if ($row = mysqli_fetch_assoc($check)) {
    $new_status = ($row['status'] == 1) ? 0 : 1;
    mysqli_query($conn, "UPDATE slider1 SET status=$new_status WHERE id=$id");
  }
  header("Location: slider.php");
  exit;
}


?>




<!DOCTYPE html>

<html lang="en">


<!-- Mirrored from yashadmin.dexignzone.com/admin/form-validation.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 04 Mar 2025 10:22:45 GMT -->

<head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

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
  <link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet">

  <link href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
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

    <!--**********************************
                Nav header start
            ***********************************-->

    <!--**********************************
                Chat box End
            ***********************************-->


    <?php
    include("header.php");
    ?>

    <!--**********************************
                Header start
            ***********************************-->
    <div class="">

    </div>

    <!--**********************************
                Header end ti-comment-alt
            ***********************************-->

    <!--**********************************
                Sidebar start
            ***********************************-->

    <!--**********************************
                Sidebar end
            ***********************************-->

    <!--**********************************
                Content body start
            ***********************************-->
    <div class="content-body">
      <div class="container-fluid">

        <!-- row -->
        <div class="row">

          <div class="col-lg-12">
            <div class="card">
              <div class="card-header">
                <h4 class="card-title">Slider</h4>
              </div>
              <div class="card-body">
                <div class="basic-form">




                  <form action="" method="POST" enctype="multipart/form-data" class="row needs-validation" novalidate>

                    <input type="hidden" name="id" id="id">
                    <input type="hidden" name="old_image" id="old_image">

                    <!-- Slider Name -->
                    <div class="col-lg-4 mb-3">
                      <label class="text-label form-label required">Slider Name</label>
                      <input type="text" class="form-control br-style" name="slidername" id="slidername"
                        placeholder="Enter a slider name.." required>
                      <div class="invalid-feedback">Please enter a slider name.</div>
                    </div>

                    <!-- Slider Image -->
                    <div class="col-lg-4 mb-3">
                      <label class="text-label form-label required">Slider Image</label>
                      <input type="file" class="form-control" name="sliderimage" id="sliderimage" accept="image/*" required>
                      <div class="invalid-feedback">Please select an image.</div>

                      <!-- Image Preview -->
                      <div id="imagePreview" class="mt-2"></div>
                    </div>

                    <!-- Description -->
                    <div class="col-lg-4 mb-3">
                      <label class="text-label form-label required">Description</label>
                      <textarea class="form-control rounded-0" name="description" id="description" rows="1"
                        placeholder="Enter a description..." required></textarea>
                      <div class="invalid-feedback">Please enter a description.</div>
                    </div>

                    <!-- Buttons -->
                    <div class="col-12 d-flex justify-content-center">
                      <button type="submit" name="submit" id="submitBtn"
                        class="btn btn-primary my-3 px-4">Submit</button>
                      <button type="submit" name="update" id="updateBtn" class="btn btn-success my-3 px-4"
                        style="display:none;">Update</button>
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
          /* Description column styling */
.table td.description-cell {
  max-width: 250px;      /* Column ki maximum width */
  white-space: normal;   /* Text ko normal wrap karne de */
  word-wrap: break-word; /* Bade words ko bhi break kare */
  line-height: 1.3;
}

        </style>
        <div class="table-responsive">
          <table class="table table-responsive-md">
            <div class="table-responsive">
              <table class="table table-responsive-md">
                <thead>
                  <tr>
                    <th><strong>ID</strong></th>
                    <th><strong>Slider Image</strong></th>
                    <th><strong>Slider Name</strong></th>
                    <th><strong>Description</strong></th>
                    <th><strong>Action</strong></th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $result2 = mysqli_query($conn, "SELECT * FROM slider1 ORDER BY id DESC");
                  $i = 1;
                  while ($fetch = mysqli_fetch_assoc($result2)) {
                    ?>
                    <tr>
                      <td><?php echo $i++; ?></td>
                      <td><img src="<?php echo $fetch['sliderimage']; ?>" width="80px" alt=""></td>
                      <td><?php echo $fetch['slidername']; ?></td>
                      <td class="description-cell">
                        <?php echo nl2br($fetch['description']); ?>
                      </td>


                      <!-- Action Column -->
                      <td>
                        <div class="d-flex flex-row gap-3 align-items-center">



                          <style>
                            /* Align action buttons to the right edge of the Action column */
                            td:last-child {
                              text-align: right;
                              vertical-align: middle;
                              padding-right: 20px;
                              /* adjust spacing from edge if needed */
                            }

                            td:last-child .d-flex {
                              justify-content: flex-end;
                              /* push buttons to the right */
                              align-items: center;
                              /* keep vertically aligned */
                              gap: 8px;
                              /* spacing between buttons */
                            }


                            .circle-btn {
                              display: flex;
                              justify-content: center;
                              align-items: center;
                              width: 10px;
                              height: 20px;
                              border-radius: 10%;
                              text-decoration: none;
                              border: none;
                              cursor: pointer;
                              transition: 0.3s;
                            }

                            .circle-btn i {
                              font-size: 18px;
                            }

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

                            .circle-btn:hover {
                              opacity: 0.85;
                            }
                          </style>

                          <!-- STATUS TOGGLE -->
                          <?php if ($fetch['status'] == 1) { ?>
                            <a href="slider.php?toggle_id=<?php echo $fetch['id']; ?>" class="circle-btn bg-light-green"
                              title="Active">
                              <i class="fa-solid fa-toggle-on text-success"></i>
                            </a>
                          <?php } else { ?>
                            <a href="slider.php?toggle_id=<?php echo $fetch['id']; ?>" class="circle-btn bg-light-pink"
                              title="Inactive">
                              <i class="fa-solid fa-toggle-off text-danger"></i>
                            </a>
                          <?php } ?>

                          <!-- EDIT BUTTON -->
                          <button type="button" class="circle-btn bg-light-blue editBtn"
                            data-id="<?php echo $fetch['id']; ?>"
                            data-name="<?php echo htmlspecialchars($fetch['slidername']); ?>"
                            data-desc="<?php echo htmlspecialchars($fetch['description']); ?>"
                            data-image="<?php echo $fetch['sliderimage']; ?>" title="Edit">
                            <i class="fas fa-edit text-primary"></i>
                          </button>



                          <!-- DELETE BUTTON -->
                          <a href="slider.php?delete_id=<?php echo $fetch['id']; ?>"
                            class="circle-btn bg-light-red delete-btn" data-id="<?php echo $fetch['id']; ?>"
                            title="Delete">
                            <i class="fa fa-trash text-danger"></i>
                          </a>

                        </div>
                      </td>
                    </tr>




                  <?php } ?>
                </tbody>
              </table>
            </div>

            <tr>

              </tbody>
          </table>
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


  </div>
  <!--**********************************
            Main wrapper end
        ***********************************-->

  <!--**********************************
            Scripts
        ***********************************-->
  <!-- Required vendors -->
<script src="vendor/global/global.min.js"></script>
<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="js/custom.min.js"></script>
<script src="js/deznav-init.js"></script>
<script src="js/demo.js"></script>
<script src="js/styleSwitcher.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
(function () {
  'use strict';

  // Bootstrap validation
  var forms = document.querySelectorAll('.needs-validation');
  Array.prototype.slice.call(forms).forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });
})();
</script>

<script>
document.addEventListener("DOMContentLoaded", () => {
  // DELETE BUTTON CONFIRMATION
  document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', e => {
      e.preventDefault();
      const deleteUrl = button.getAttribute('href');
      Swal.fire({
        title: "Are you sure?",
        text: "This action will permanently delete the record.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!",
        cancelButtonText: "Cancel"
      }).then(result => {
        if (result.isConfirmed) {
          window.location.href = deleteUrl;
        }
      });
    });
  });

  // EDIT BUTTON LOGIC (for slider / image form)
  const editBtns = document.querySelectorAll(".editBtn");
  const idField = document.getElementById("id");
  const nameField = document.getElementById("slidername");
  const descField = document.getElementById("description");
  const oldImgField = document.getElementById("old_image");
  const preview = document.getElementById("imagePreview");
  const submitBtn = document.getElementById("submitBtn");
  const updateBtn = document.getElementById("updateBtn");
  const imageInput = document.getElementById("sliderimage");

  // DEFAULT: INSERT MODE → image required
  if (imageInput) imageInput.setAttribute("required", true);

  editBtns.forEach(btn => {
    btn.addEventListener("click", () => {
      Swal.fire({
        title: "Edit this slider?",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Yes, Edit"
      }).then(result => {
        if (result.isConfirmed) {
          // Fill form fields
          if (idField) idField.value = btn.dataset.id;
          if (nameField) nameField.value = btn.dataset.name;
          if (descField) descField.value = btn.dataset.desc;
          if (oldImgField) oldImgField.value = btn.dataset.image;

          // Show old image
          if (preview) preview.innerHTML = `<img src="${btn.dataset.image}" width="100" class="mt-2 border">`;

          // EDIT MODE → remove required from image input
          if (imageInput) imageInput.removeAttribute("required");

          // Toggle buttons
          if (submitBtn) submitBtn.style.display = "none";
          if (updateBtn) updateBtn.style.display = "inline-block";

          // Scroll to top
          window.scrollTo({ top: 0, behavior: "smooth" });
        }
      });
    });
  });
});
</script>



</body>

<!-- Mirrored from yashadmin.dexignzone.com/admin/form-validation.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 04 Mar 2025 10:22:45 GMT -->

</html>