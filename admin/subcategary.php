<?php 
 session_start();
   include("connection.php");

    //image insert query data and sumit
     if (isset($_POST['submit'])) {
        $sub_category = $_POST['sub_categories'];
        $category_id = $_POST['category_id'];
        $img = $_FILES['images']['name'];
        $tmp = $_FILES['images']['tmp_name'];

        if (!is_dir('uploads')) { @mkdir('uploads', 0777, true); }
        $target_file = 'uploads/' . $img;

        $profile_image = '';
        if (move_uploaded_file($tmp, $target_file)) {
            $profile_image = $target_file;
        }

        $i = "INSERT INTO sub_categary(category_id,sub_categories,images) VALUES('$category_id','$sub_category','$profile_image')";
    //   exit;
        mysqli_query($conn,$i);

        header("Location: subcategary.php"); 
        exit;
    }
    if (isset($_GET['toggle_id'])) {
    $id = intval($_GET['toggle_id']);
    $res = mysqli_query($conn, "SELECT status FROM sub_categary WHERE id=$id");
    if ($row = mysqli_fetch_assoc($res)) {
        $newStatus = ($row['status'] == 1) ? 0 : 1;
        mysqli_query($conn, "UPDATE sub_categary SET status=$newStatus WHERE id=$id");
          header("Location: subcategary.php");
        exit;
        }
    }

   /* ---- UPDATE (modal) ---- */
if (isset($_POST['update'])) {
    $id = (int)$_POST['edit_id'];
    $sub_categories = trim($_POST['sub_categories']);
    $category_id = (int)$_POST['category_id'];
    $old_image = $_POST['old_image'];

    $profile_image = $old_image;

    // If user uploads a new image
    if (!empty($_FILES['images']['name'])) {
        $img = $_FILES['images']['name'];
        $tmp = $_FILES['images']['tmp_name'];
        if (!is_dir('uploads')) { @mkdir('uploads', 0777, true); }
        $target_file = 'uploads/' . time() . '_' . basename($img);

        if (move_uploaded_file($tmp, $target_file)) {
            $profile_image = $target_file;
            if ($old_image && file_exists($old_image)) {
                @unlink($old_image);
            }
        }
    }

    $sql = "UPDATE sub_categary 
            SET sub_categories='".mysqli_real_escape_string($conn, $sub_categories)."', 
                category_id=$category_id, 
                images='".mysqli_real_escape_string($conn, $profile_image)."' 
            WHERE id=$id";

    mysqli_query($conn, $sql);
    header("Location: subcategary.php");
    exit;
}


    // DELETE operation
if (isset($_GET['delete_id'])) { 
    $id = intval($_GET['delete_id']);

    // Check if record exists
    $check = mysqli_query($conn, "SELECT * FROM sub_categary WHERE id=$id");
    if (mysqli_num_rows($check) > 0) {
        mysqli_query($conn, "DELETE FROM sub_categary WHERE id=$id");
        $msg = "Record deleted successfully.";
    } else {
        $err = "Record not found!";
    }

    header("Location: subcategary.php");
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

        <meta property="og:title" content="YashAdmin -Sales Management System Admin Dashboard Bootstrap HTML Template | DexignZone">
        <meta property="og:description"
            content="The Yash Admin Sales Management System is a robust and intuitive platform designed to streamline sales operations and enhance business productivity. This comprehensive admin dashboard offers a feature-rich environment tailored specifically for managing sales processes effectively.With its modern and responsive design, Yash Admin provides a seamless user experience across various devices and screen sizes. The user interface is highly customizable, allowing administrators to tailor the dashboard to their specific needs and branding requirements.">
        <meta property="og:image" content="social-image.png">

        <meta name="format-detection" content="telephone=no">

        <meta name="twitter:title" content="YashAdmin -Sales Management System Admin Dashboard Bootstrap HTML Template| DexignZone">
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
            <style>

/* ✅ Bootstrap-select dropdown ke liye scroll limit */
.bootstrap-select .dropdown-menu.inner {
  max-height: 150px !important; /* 3–4 options ke liye height limit */
  overflow-y: auto !important;
}

/* optional: scrollbar styling for better look */
.bootstrap-select .dropdown-menu.inner::-webkit-scrollbar {
  width: 6px;
}

.bootstrap-select .dropdown-menu.inner::-webkit-scrollbar-thumb {
  background: #ccc;
  border-radius: 3px;
}

.bootstrap-select .dropdown-menu.inner::-webkit-scrollbar-thumb:hover {
  background: #999;
}


            </style>
            <div class="content-body">
                <div class="container-fluid">
                    
                    <!-- row -->
                    <div class="row">
                        
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">sub category</h4>
                                </div>
                                <div class="card-body">
                                    <div class="basic-form">


<!--ctp statment-->

                                        <?php if (!empty($msg)): ?>
  <div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div>
<?php endif; ?>
<?php if (!empty($err)): ?>
  <div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div>
<?php endif; ?>

<?php
$edit_mode = false;
$edit_id = "";
$edit_category_id = "";
$edit_sub_categories = "";
$edit_image = "";

if (isset($_GET['edit_id'])) {
    $edit_mode = true;
    $id = intval($_GET['edit_id']);
    $res = mysqli_query($conn, "SELECT * FROM sub_categary WHERE id=$id");
    if ($row = mysqli_fetch_assoc($res)) {
        $edit_id = $row['id'];
        $edit_category_id = $row['category_id'];
        $edit_sub_categories = $row['sub_categories'];
        $edit_image = $row['images'];
    }
}
?>
<?php if (isset($_GET['edit_id'])): ?>
<?php endif; ?>
 

<style>
  select#main_category_id {
  -webkit-appearance: none;
  -moz-appearance: none;
  appearance: none;
  background: url('data:image/svg+xml,...') no-repeat right 0.75rem center;
  padding-right: 2.5rem; /* Arrow ke liye */
}

</style>
                                    <!--form ctp most imp for image-->
                                        
  <form class="needs-validation" method="post" enctype="multipart/form-data" novalidate>
  <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?>">
  <input type="hidden" name="old_image" value="<?php echo $edit_image; ?>">

  <div class="row">
    <!-- Sub Category -->
    <div class="col-lg-4 mb-3">
      <label class="text-label form-label required">Sub Category Name</label>
      <input type="text" class="form-control br-style" name="sub_categories"
             value="<?php echo htmlspecialchars($edit_sub_categories); ?>"
             placeholder="e.g. Running Shoes" required>
      <div class="invalid-feedback">Please enter sub category name.</div>
    </div>

    <!-- Category -->
    <div class="col-lg-4 mb-3">
      <label class="text-label form-label  required">Category</label>
     <select name="category_id" id="main_category_id"
        class="form-control" required>
  <option value="">Choose...</option>
        <?php
          $res = mysqli_query($conn, "SELECT id, name FROM category WHERE status = 1 ORDER BY name");
          while ($cat = mysqli_fetch_assoc($res)) {
            $selected = ($edit_category_id == $cat['id']) ? "selected" : "";
            echo "<option value='{$cat['id']}' $selected>".htmlspecialchars($cat['name'])."</option>";
          }
        ?>
      </select>
      <div class="invalid-feedback">Please select a category.</div>
    </div>

    <!-- Image -->
<div class="col-lg-4 mb-3">
  <label class="text-label form-label required">Image</label>
<input type="file" id="imagesInput" class="form-control" name="images" <?php echo $edit_mode ? '' : 'required'; ?>>
  <div class="invalid-feedback">Please upload an image.</div>

  <!-- Old image preview container -->
  <div id="oldImagePreview" style="margin-top:10px;">
    <?php if ($edit_image && $edit_mode) { ?>
      <img src="<?php echo $edit_image; ?>" width="50" style="border-radius:8px;">
    <?php } ?>
  </div>
</div>

    <div class="col-12 d-flex justify-content-center">
      <?php if ($edit_mode) { ?>
        <button type="submit" name="update" class="btn btn-warning">Update</button>
        <a href="subcategary.php" class="btn btn-secondary ms-2">Cancel</a>
      <?php } else { ?>
        <button type="submit" name="submit" class="btn btn-primary">Submit</button>
      <?php } ?>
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


</style>
                    <div class="table-responsive">
            <table class="table table-responsive-md">
                <thead>
                    <tr>
                        <th style="width:80px;"><strong>id</strong></th>
                        <th><strong>category name</strong></th>
                        <th><strong>sub categories</strong></th>
                        <th><strong>sub image</strong></th>
                        <th style="width:70px;"><strong>Action</strong></th>	     
                  </tr>
                    </tr>
                </thead>
                <tbody>
                    
                       
                    <tbody>
<?php
// fetch data from sub_categary with category name
$sql = "SELECT sc.id, sc.sub_categories, sc.status, sc.images, sc.category_id, 
               c.name AS category_name 
        FROM sub_categary sc 
        LEFT JOIN category c ON sc.category_id = c.id 
        ORDER BY sc.id DESC";

$res = mysqli_query($conn, $sql);

if (mysqli_num_rows($res) > 0) {
    while ($row = mysqli_fetch_assoc($res)) {
        ?>
        <tr>
  <td><?php echo $row['id']; ?></td>
  <td><?php echo htmlspecialchars($row['category_name']); ?></td>
  <td><?php echo htmlspecialchars($row['sub_categories']); ?></td>
  <td>
    <?php if (!empty($row['images'])) { ?>
      <img src="<?php echo $row['images']; ?>" width="60" height="60">
    <?php } else { ?>
      No Image
    <?php } ?>
  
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

/* Background styles */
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

/* Optional hover */
.circle-btn:hover {
  opacity: 0.8;
}

</style>

    	<td>
  <div class="d-flex flex-row gap-2 align-items-center">

    <!-- STATUS TOGGLE -->
    <?php if ($row['status'] == 1) { ?>
      <a href="subcategary.php?toggle_id=<?php echo $row['id']; ?>" 
         class="circle-btn bg-light-green" title="Active">
         <i class="fa-solid fa-toggle-on text-success"></i>
      </a>
    <?php } else { ?>
      <a href="subcategary.php?toggle_id=<?php echo $row['id']; ?>" 
         class="circle-btn bg-light-pink" title="Inactive">
         <i class="fa-solid fa-toggle-off text-danger"></i>
      </a>
    <?php } ?>

    <!-- EDIT BUTTON -->
 <a href="#" 
   class="circle-btn bg-light-blue edit-btn" 
   data-id="<?= $row['id'] ?>" 
   data-subcategory="<?= htmlspecialchars($row['sub_categories']) ?>" 
   data-category="<?= $row['category_id'] ?>" 
   data-image="<?= $row['images'] ?>"
   title="Edit">
   <i class="fas fa-edit text-primary"></i>
</a>


  <!-- DELETE BUTTON -->
<a href="subcategary.php?delete_id=<?php echo $row['id']; ?>" 
   class="circle-btn bg-light-red delete-btn"
   data-id="<?php echo $row['id']; ?>"
   title="Delete">
  <i class="fa fa-trash text-danger"></i>
</a>


  </div>
</td>




        <?php
    }
} else {
    echo "<tr><td colspan='5' class='text-center'>No records found.</td></tr>";
}
?>
</tbody>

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
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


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

// Show old image in form
const previewContainer = document.querySelector("#oldImagePreview");

if (previewContainer) {
  // Ensure image variable is defined and not empty
  if (typeof image !== "undefined" && image) {
    previewContainer.innerHTML = '<img src="' + image + '" width="50" style="border-radius:8px;">';
  } else {
    previewContainer.innerHTML = '';
  }
}


document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".edit-btn").forEach(button => {
    button.addEventListener("click", function (e) {
      e.preventDefault();

      const id = this.dataset.id;
      const subcategory = this.dataset.subcategory;
      const category = this.dataset.category;
      const image = this.dataset.image;

      Swal.fire({
        title: "Edit Sub-Category?",
        text: "Do you want to edit this sub-category?",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Yes, Edit",
        cancelButtonText: "Cancel"
      }).then(result => {
        if (result.isConfirmed) {
          // Fill form fields
          document.querySelector("input[name='edit_id']").value = id;
          document.querySelector("input[name='sub_categories']").value = subcategory;
          document.querySelector("select[name='category_id']").value = category;
          document.querySelector("input[name='old_image']").value = image;

         // Show old image
const previewContainer = document.querySelector("#oldImagePreview");
if (previewContainer) {
    if (image) {
        previewContainer.innerHTML = `<img src="${image}" width="50" style="border-radius:8px;">`;
        // Remove required attribute if old image exists
        document.getElementById("imagesInput").removeAttribute("required");
    } else {
        previewContainer.innerHTML = "";
        // Add required attribute if no old image
        document.getElementById("imagesInput").setAttribute("required", "required");
    }
}


          // Change button to UPDATE
          const btn = document.querySelector("button[name='submit'], button[name='update']");
          btn.textContent = "Update";
          btn.name = "update";
          btn.classList.remove("btn-primary");
          btn.classList.add("btn-warning");

          // Scroll to form
          document.getElementById("subCategoryForm").scrollIntoView({ behavior: "smooth" });
        }
      });
    });
  });
});


        </script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    // Select all delete buttons
    document.querySelectorAll(".delete-btn").forEach(button => {
        button.addEventListener("click", function(e) {
            e.preventDefault();
            const id = this.dataset.id;

            Swal.fire({
                title: "Are you sure?",
                text: "Do you really want to delete this item?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to delete URL
                    window.location.href = "?delete_id=" + id;
                }
            });
        });
    });
});
</script>
        
    </body>

    <!-- Mirrored from yashadmin.dexignzone.com/xhtml/form-validation.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 04 Mar 2025 10:22:45 GMT -->
    </html>