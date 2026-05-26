<?php 
 session_start();
  // Database Connection
include("connection.php");

  /* ---------- INSERT NEW TESTIMONIAL ---------- */
  if (isset($_POST['submit'])) {
      $Testimonials_name = mysqli_real_escape_string($conn, $_POST['Testimonials_name']);
      $Description = mysqli_real_escape_string($conn, $_POST['Description']);
      $img = $_FILES['Testimonials_image']['name'];
      $tmp = $_FILES['Testimonials_image']['tmp_name'];

      if (!is_dir('testimonialimages')) { 
          @mkdir('testimonialimages', 0777, true); 
      }

      $target_file = 'testimonialimages/' . $img;
      $Testimonials_image = '';

      if (move_uploaded_file($tmp, $target_file)) {
          $Testimonials_image = $target_file;
      }

      $insert = "INSERT INTO testimonials (Testimonials_image, Testimonials_name, Description) 
                VALUES ('$Testimonials_image', '$Testimonials_name', '$Description')";
      mysqli_query($conn, $insert);

      header("Location: testimonials.php");
      exit;
  }

  /* ---------- UPDATE TESTIMONIAL ---------- */
if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $Testimonials_name = mysqli_real_escape_string($conn, $_POST['Testimonials_name']);
    $Description = mysqli_real_escape_string($conn, $_POST['Description']);
    $old_image = $_POST['old_image'] ?? '';

    $Testimonials_image = $old_image; // Default old image rakho

    // Agar nayi image upload hui hai tabhi update kar
    if (isset($_FILES['Testimonials_image']) && $_FILES['Testimonials_image']['error'] == 0) {
        $img = $_FILES['Testimonials_image']['name'];
        $tmp = $_FILES['Testimonials_image']['tmp_name'];

        if (!is_dir('testimonialimages')) {
            mkdir('testimonialimages', 0777, true);
        }

        $target_file = 'testimonialimages/' . basename($img);

        if (move_uploaded_file($tmp, $target_file)) {
            // Purani image delete tabhi jab new upload success ho
            if (!empty($old_image) && file_exists($old_image)) {
                unlink($old_image);
            }
            $Testimonials_image = $target_file;
        }
    }

    // Database update
    $update = "UPDATE testimonials 
               SET Testimonials_image='$Testimonials_image', 
                   Testimonials_name='$Testimonials_name',
                   Description='$Description'
               WHERE id=$id";

    mysqli_query($conn, $update);

    header("Location: testimonials.php");
    exit;
}


  /* ---------- DELETE TESTIMONIAL ---------- */
  if (isset($_GET['delete_id'])) {
      $id = intval($_GET['delete_id']);

      $check = mysqli_query($conn, "SELECT Testimonials_image FROM testimonials WHERE id=$id");
      if ($row = mysqli_fetch_assoc($check)) {
          if (!empty($row['Testimonials_image']) && file_exists($row['Testimonials_image'])) {
              @unlink($row['Testimonials_image']);
          }
      }

      mysqli_query($conn, "DELETE FROM testimonials WHERE id=$id");
      header("Location: testimonials.php");
      exit;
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
 <style>
  .btn {
    padding: 0.719rem 1.375rem;
    border-radius: 0.375rem;
    font-weight: 500;
    font-size: 15px;
    line-height: 20px;
    width: 10%;
    break-after: auto;
    margin: 1%;
}


 </style>

<style>
    /* ✅ Niche wale testimonial table ke liye spacing fix */
  .testimonial-table-wrapper {
    margin-top: 30px;       /* form se thoda gap upar */
    margin-left: 25px;      /* sidebar se gap */
    margin-right: 25px;     /* right side se gap */
    background: #fff;       /* white clean background */
    border-radius: 12px;    /* smooth corners */
    padding: 20px;          /* inner spacing */
    box-shadow: 0 4px 12px rgba(0,0,0,0.08); /* subtle shadow */
  }

  /* ✅ Table look better inside the wrapper */
  .testimonial-table-wrapper table {
    width: 100%;
    border-collapse: collapse;
  }

  .testimonial-table-wrapper th,
  .testimonial-table-wrapper td {
    padding: 12px 15px;
    vertical-align: middle;
  }

  /* ✅ Make sure it looks good on small screens too */
  @media (max-width: 768px) {
    .testimonial-table-wrapper {
      margin-left: 10px;
      margin-right: 10px;
      padding: 10px;
    }
  }

  </style>
  <style>
  /* ================================
   Fix testimonial text overflow
   ================================ */

</style>
<style>
    .edit-btn {
    background-color: #e3f2fd; /* light blue background */
    border: none;
    padding: 6px 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    border-radius: 6px; /* square look with slightly rounded edges */
    transition: 0.3s;
  }

  .edit-btn i {
    font-size: 18px;
  }

  .edit-btn:hover {
    opacity: 0.85;
  }

  </style>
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
    <?php 
  include("header.php");
  ?>

      <!--**********************************
              Sidebar end
          ***********************************-->
          <style>
/* ✅ Fix Submit & Update button alignment */
#submitBtn, #updateBtn {
  width: auto !important;
  padding: 5px 10px !important;
  font-size: 10px;
  border-radius: 5px;
  margin-top: 10px;
  margin-bottom: 5px;
  display: inline-block;
}

#testimonialForm .col-12 {
  text-align: center;
}

/* ✅ Make sure the button text stays centered even if the text wraps */
#submitBtn span, #updateBtn span {
  display: inline-block;
  line-height: normal;
  vertical-align: middle;
}


          </style>
  <div class="content-body">
                  <div class="container-fluid">
                      
                      <!-- row -->
                      <div class="row">
                          
                          <div class="col-lg-12">
                              <div class="card">
                                  <div class="card-header">
                                      <h4 class="card-title">Testimonials</h4>
                                  </div>
                                  <div class="card-body">
                                      <div class="basic-form">
                                          
      <form action="" method="POST" enctype="multipart/form-data" class="row needs-validation" id="testimonialForm" novalidate>
    <input type="hidden" name="id" id="edit_id">
    <input type="hidden" name="old_image" id="old_image">

    <!-- Testimonials Name -->
    <div class="col-lg-4 mb-3">
        <label class="text-label form-label required" for="Testimonials_name">Testimonials Name</label>
        <div class="input-group">
            <input type="text" class="form-control br-style" name="Testimonials_name" id="Testimonials_name"
                placeholder="Enter a Testimonials name.." required>
            <div class="invalid-feedback">Please enter testimonial name.</div>
        </div>
    </div>

    <!-- Testimonials Image -->
    <div class="col-lg-4 mb-3">
        <label class="text-label form-label required" for="Testimonials_image">Testimonials Image</label>
        <div class="input-group transparent-append">
            <input type="file" class="form-control" name="Testimonials_image" id="Testimonials_image" required>
            <div class="invalid-feedback">Please select an image.</div>
        </div>
        <img id="previewImage" src="" alt="" style="width:80px;margin-top:10px;display:none;border-radius:8px;">
    </div>

    <!-- Description -->
    <div class="col-lg-4 mb-3">
        <label class="text-label form-label required">Description</label>
        <textarea class="form-control rounded-0" name="Description" id="Description" rows="1"
            style="resize: both; min-height: 35px; max-height: 200px;" required></textarea>
        <div class="invalid-feedback">Please enter a description.</div>
    </div>

    <!-- Buttons -->
    <div class="col-12 d-flex justify-content-center">
        <button type="submit" name="submit" class="btn btn-primary" id="submitBtn">Submit</button>
        <button type="submit" name="update" class="btn btn-success my-3 px-4" id="updateBtn" style="display:none;">Update</button>
    </div>
</form>


    </div>

                                </div>      
                                  </div>                               
                              </div>
                          </div>
                      </div>
<style>
  #submitBtn, #updateBtn {
    width: auto !important;
    padding: 9px 29px !important;
    font-size: 15px;
  }
</style>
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


</style>

                    <div class="table-responsive testimonial-table-wrapper">

      <table class="table table-responsive-md">
          <thead>
              <tr>
                  <th><strong>ID</strong></th>
                  <th><strong>Testimonials Image</strong></th>
                  <th><strong>Testimonials Name</strong></th>
                  <th><strong>Description</strong></th>
                  <th><strong>Action</strong></th>
              </tr>
          </thead>
          <tbody>
              <?php
              $query = "SELECT * FROM testimonials ORDER BY id DESC";
              $result = mysqli_query($conn, $query);
              $i = 1;

              if (mysqli_num_rows($result) > 0) {
                  while ($row = mysqli_fetch_assoc($result)) {
              ?>
                      <tr>
                          <td><strong><?php echo $i++; ?></strong></td>

                          <!-- Testimonials Image -->
                          <td>
                              <img src="<?php echo htmlspecialchars($row['Testimonials_image']); ?>" 
                                  alt="Image" 
                                  width="80" 
                                  height="80" 
                                  style="object-fit: cover; border-radius: 10px;">
                          </td>

                          <!-- Testimonials Name -->
                          <td><?php echo htmlspecialchars($row['Testimonials_name']); ?></td>

                          <!-- Description -->
                          <td class="testi-description"><?php echo htmlspecialchars($row['Description']); ?></td>


                        <td>
    <!-- EDIT BUTTON -->
<button type="button" 
    class="edit-btn"
    data-id="<?php echo $row['id']; ?>"
    data-name="<?php echo htmlspecialchars($row['Testimonials_name']); ?>"
    data-description="<?php echo htmlspecialchars($row['Description']); ?>"
    data-image="<?php echo htmlspecialchars($row['Testimonials_image']); ?>"
    title="Edit">
    <i class="fas fa-edit text-primary"></i>
</button>



  <!-- DELETE BUTTON -->
  <a href="javascript:void(0);" 
    class="delete-btn" 
    data-id="<?php echo $row['id']; ?>"
    style="font-size: 20px; display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px;">
    <i class="fa fa-trash text-danger"></i>
  </a>
  </td>
      </tr>

                      
                      </div>
              <?php
                  }
              } else {
                  echo "<tr><td colspan='5' class='text-center'>No testimonials found.</td></tr>";
              }
              ?>
          </tbody>
      </table>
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
   <!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("testimonialForm");
    const submitBtn = document.getElementById("submitBtn");
    const updateBtn = document.getElementById("updateBtn");
    const cancelBtn = document.getElementById("cancelBtn");
    const preview = document.getElementById("previewImage");
    const imageInput = document.getElementById("Testimonials_image");
    const editBtns = document.querySelectorAll(".edit-btn");
    const deleteBtns = document.querySelectorAll(".delete-btn");

    // ---------------------------
    // DELETE buttons
    // ---------------------------
    deleteBtns.forEach(button => {
        button.addEventListener("click", function() {
            const id = this.getAttribute("data-id");
            Swal.fire({
                title: "Are you sure?",
                text: "Do you really want to delete this testimonial?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "?delete_id=" + id;
                }
            });
        });
    });

    // ---------------------------
    // EDIT buttons
    // ---------------------------
    editBtns.forEach(btn => {
        btn.addEventListener("click", function(e) {
            e.preventDefault();

            // Get data attributes
            const id = this.dataset.id;
            const name = this.dataset.name;
            const desc = this.dataset.description;
            const img = this.dataset.image;

            // SweetAlert confirmation
            Swal.fire({
                title: "Do you want to edit this testimonial?",
                text: "Press 'Yes' to continue or 'Cancel' to abort.",
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#6f42c1",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, Edit it!",
                cancelButtonText: "Cancel"
            }).then(result => {
                if (result.isConfirmed) {
                    // Fill form after confirmation
                    document.getElementById("edit_id").value = id;
                    document.getElementById("Testimonials_name").value = name;
                    document.getElementById("Description").value = desc;
                    document.getElementById("old_image").value = img;

                    // Show image preview if available
                    if (img) {
                        preview.src = img;
                        preview.style.display = "block";
                    } else {
                        preview.style.display = "none";
                    }

                    // Toggle buttons
                    submitBtn.style.display = "none";
                    updateBtn.style.display = "inline-block";
                    if(cancelBtn) cancelBtn.style.display = "inline-block";

                    // Remove required from image for edit
                    imageInput.removeAttribute("required");

                    // Scroll to form
                    window.scrollTo({ top: 0, behavior: "smooth" });
                }
            });
        });
    });

    // ---------------------------
    // CANCEL button resets form
    // ---------------------------
    if(cancelBtn) {
        cancelBtn.addEventListener("click", function() {
            form.reset();
            document.getElementById("edit_id").value = "";
            document.getElementById("old_image").value = "";
            preview.style.display = "none";

            submitBtn.style.display = "inline-block";
            updateBtn.style.display = "none";
            cancelBtn.style.display = "none";

            // Re-add required for image in insert mode
            imageInput.setAttribute("required", "required");
        });
    }

    // ---------------------------
    // Toggle required attribute on submit/update
    // ---------------------------
    submitBtn.addEventListener("click", function() {
        imageInput.setAttribute("required", "required");
    });

    updateBtn.addEventListener("click", function() {
        imageInput.removeAttribute("required");
    });

    // ---------------------------
    // Bootstrap validation
    // ---------------------------
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    });
});
</script>



  </body>


  <!-- Mirrored from yashadmin.dexignzone.com/admin/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 04 Mar 2025 10:02:30 GMT -->
  </html>