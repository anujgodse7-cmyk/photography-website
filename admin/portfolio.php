<?php 
session_start();
include("connection.php");

if (isset($_POST['submit'])) {
    $category_id     = $_POST['category_id'];
    $sub_categories  = $_POST['sub_categories'];
    $portfolio_name  = $_POST['portfolio_name']; 
    $description     = $_POST['description'];

    $uploaded_images = [];

    if (!empty($_FILES['images']['name'][0])) {
        foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
            $file_name  = basename($_FILES['images']['name'][$key]);
            $file_tmp   = $_FILES['images']['tmp_name'][$key];
            $upload_dir = "portfolioimg/";
            $target_file = $upload_dir . $file_name;

            if (move_uploaded_file($file_tmp, $target_file)) {
                $uploaded_images[] = $file_name;
            } else {
                echo "Failed to move $file_name";
            }
        }
    }

    if (!empty($uploaded_images)) {
        $images_json = json_encode($uploaded_images);
    } else {
        $images_json = json_encode([]);
    }

    $sql = "INSERT INTO portfolio (category, subcategory, name, description, image) 
            VALUES ('$category_id', '$sub_categories', '$portfolio_name', '$description', '$images_json')";

    if (mysqli_query($conn, $sql)) {
        header("Location: portfolio.php?success=1");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// ✅ Delete Code
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];

    //  images also delete (optional)
    $res = mysqli_query($conn, "SELECT image FROM portfolio WHERE id = $delete_id");
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $images = json_decode($row['image'], true);
        if (!empty($images)) {
            foreach ($images as $img) {
                $file_path = "portfolioimg/" . $img;
                if (file_exists($file_path)) {
                    unlink($file_path); // image delete
                }
            }
        }
    }

    //  portfolio record delete 
    $del_sql = "DELETE FROM portfolio WHERE id = $delete_id";
  if (mysqli_query($conn, $del_sql)) {
    header("Location: portfolio.php");
    exit;
}
}

?>
<?php
if (isset($_POST['update'])) {
    $id             = (int)$_POST['update_id'];
    $category_id    = $_POST['category_id'];
    $sub_categories = $_POST['sub_categories'];
    $portfolio_name = $_POST['portfolio_name'];
    $description    = $_POST['description'];

    // Handle new image uploads
    $uploaded_images = [];
    if (!empty($_FILES['images']['name'][0])) {
        foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
            $file_name  = basename($_FILES['images']['name'][$key]);
            $file_tmp   = $_FILES['images']['tmp_name'][$key];
            $upload_dir = "portfolioimg/";
            $target_file = $upload_dir . $file_name;

            if (move_uploaded_file($file_tmp, $target_file)) {
                $uploaded_images[] = $file_name;
            }
        }
    }

    // Get existing images
    $res = mysqli_query($conn, "SELECT image FROM portfolio WHERE id=$id");
    $old_images = [];
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $old_images = json_decode($row['image'], true) ?? [];
    }

    // Handle deleted images
    $deleted_images = isset($_POST['deleted_images']) ? json_decode($_POST['deleted_images'], true) : [];
    if (!empty($deleted_images)) {
        $old_images = array_diff($old_images, $deleted_images);
        // Delete files from server
        foreach ($deleted_images as $del_img) {
            $path = "portfolioimg/" . $del_img;
            if (file_exists($path)) unlink($path);
        }
    }

    // Merge old + new images
    $final_images = array_merge($old_images, $uploaded_images);
    $images_json = json_encode(array_values($final_images));

    // ✅ FIXED: Missing update query
    $sql = "UPDATE portfolio 
            SET category='$category_id', 
                subcategory='$sub_categories',
                name='$portfolio_name', 
                description='$description', 
                image='$images_json'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: portfolio.php");
        exit;
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>

<?php
// ================================
// FETCH SAVED PREVIEW IMAGES (FOR MODAL TICK)
// ================================
if (isset($_GET['action']) && $_GET['action'] === 'get_preview') {
    header('Content-Type: application/json');

    $category_id = intval($_GET['category_id']);
    $subcategory_id = intval($_GET['subcategory_id']);

    $res = mysqli_query($conn,
        "SELECT image FROM preview_portfolio 
         WHERE category_id = $category_id 
         AND subcategory_id = $subcategory_id"
    );

    $images = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $images[] = ['image' => $row['image']];  // include as object for consistency
    }

    echo json_encode($images);
    exit;
}

?>


<?php



// ==========================
// SAVE PREVIEW IMAGES (LIMIT = 3)
// ==========================
if (isset($_POST['action']) && $_POST['action'] === 'save_preview') {
    header('Content-Type: application/json');

     $delete = mysqli_query($conn, 
        "DELETE FROM preview_portfolio"
    );

    // Decode JSON string to array
    $images = json_decode($_POST['images'], true) ?? [];

    // 0 images selected
    if (empty($images)) {
        echo json_encode(['status' => false, 'message' => 'No images selected']);
        exit;
    }

    // More than 3 images selected
    if (count($images) > 3) {
        echo json_encode(['status' => false, 'message' => 'Only 3 images allowed']);
        exit;
    }

    // All images will have same category & subcategory
    $category_id = intval($images[0]['category_id']);
    $subcategory_id = intval($images[0]['subcategory_id']);

    // DELETE OLD IMAGES FIRST (extra safety)
    mysqli_query($conn,
        "DELETE FROM preview_portfolio 
         WHERE category_id = $category_id 
         AND subcategory_id = $subcategory_id"
    );

    // INSERT NEW IMAGES
    $success = true;

    foreach ($images as $img) {
        $imgName = mysqli_real_escape_string($conn, $img['image']);

        $sql = "INSERT INTO preview_portfolio (category_id, subcategory_id, image)
                VALUES ($category_id, $subcategory_id, '$imgName')";

        if (!mysqli_query($conn, $sql)) {
            $success = false;
            break;
        }
    }

    if ($success) {
        echo json_encode(['status' => true, 'message' => 'Preview updated successfully!']);
    } else {
        echo json_encode(['status' => false, 'message' => mysqli_error($conn)]);
    }

    exit;
}


$abc = "SELECT * FROM preview_portfolio";
$result = mysqli_query($conn, $abc);

$selected_images = [];
while ($row = mysqli_fetch_assoc($result)) {
   // Decode JSON image field (since image column contains JSON array)
   $selected_images[] = $row["image"];
   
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


        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


        <style>
    .table td:nth-child(6) {
    max-width: 420px;
  
    -webkit-line-clamp: 3;  
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: normal;
    line-height: 1.6;
    font-size: 14px;
    color: #6c757d;
}

  </style>

  <style>
 

/* Image container behavior */
table tbody tr td:nth-child(4) {
  align-items: center;
}

/* Images */
table tbody tr td:nth-child(4) img {
  object-fit: cover;
  border-radius: 6px;
}

/* 🔴 Hide images after 4 */
table tbody tr td:nth-child(4) img:nth-child(n+6) {
  display: none;
}

/* Expanded view (safe scroll, no layout break) */
table tbody tr td:nth-child(4).show-all {
  overflow-y: auto;
}

/* Show all images when expanded */
table tbody tr td:nth-child(4).show-all img {
  display: inline-block !important;
}

/* +more text */
.more-btn {
  font-size: 12px;
  cursor: pointer;
}

td img {
  display: inline-block;
  margin: 2px;
}

td:not(.show-all) img:nth-child(n+5) {
  display: none; /* hide 5th and beyond images */
}

.more-btn {
  cursor: pointer;
  
  margin-left: 5px;
}


  </style>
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
                                    <h4 class="card-title">portfolio</h4>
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
                                    <!--form ctp-->
                                    <style>

/* ✅ Dropdown scroll limit for Category and Subcategory */
.bootstrap-select .dropdown-menu.inner {
  max-height: 150px !important; /* 3–4 items tak visible */
  overflow-y: auto !important;
}

/* ✅ Normal <select> ke liye bhi (agar bootstrap-select use nahi ho raha) */
select.form-control {
  max-height: 150px;
  overflow-y: auto;
}

/* ✅ Dropdown ke andar scrollbar look improve */
.bootstrap-select .dropdown-menu.inner::-webkit-scrollbar {
  width: 6px;
}
.bootstrap-select .dropdown-menu.inner::-webkit-scrollbar-thumb {
  background-color: #ccc;
  border-radius: 3px;
}
.bootstrap-select .dropdown-menu.inner::-webkit-scrollbar-thumb:hover {
  background-color: #999;
}

.image-upload-box{
  position: relative;
  width: 100%;
  min-height: 180px;
  border: 2px dashed #ccc;
  border-radius: 10px;
  cursor: pointer;
  padding: 10px;
}

.image-upload-box input{
  position: absolute;
  inset: 0;
  opacity: 0;
  cursor: pointer;
  z-index: 5;
}

/* Camera Icon */
.camera-icon{
  position: absolute;
  inset: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  color: #999;
}

/* Image Grid */
.preview-grid{
  display: grid;
  grid-template-columns: repeat(5, 1fr); /* 5 images per row */
  gap: 6px;
  z-index: 10;
  position: relative;
}

.preview-grid img{
  width: 100%;
  height: 50px;
  object-fit: cover;
  border-radius: 5px;
}

/* Hide camera icon when images exist */
.preview-grid:not(:empty) + .camera-icon,
.preview-grid:not(:empty) ~ .camera-icon{
  display: none;
}



                                    </style>
                                    
                                        
<form method="post" enctype="multipart/form-data" id="portfolioForm" class="needs-validation" novalidate>
  <input type="hidden" name="update_id" id="update_id">

  <div class="row">
    <!-- Category -->
    <div class="col-lg-3 mb-3">
      <label class="text-label form-label required">Category</label>
      <select id="category" name="category_id" class="form-control" required>
        <option value="">Choose...</option>
        <?php
          $res = mysqli_query($conn, "SELECT id,name FROM category ORDER BY name");
          while ($row = mysqli_fetch_assoc($res)) {
              echo '<option value="'.$row['id'].'">'.htmlspecialchars($row['name']).'</option>';
          }
        ?>
      </select>
      <div class="invalid-feedback">Please select a category.</div>
    </div>

    <!-- Subcategory -->
    <div class="col-lg-3 mb-3">
      <label class="text-label form-label required">Sub-Category</label>
      <select id="subcategory" name="sub_categories" class="form-control" required>
        <option value="">Choose...</option>
      </select>
      <div class="invalid-feedback">Please select a sub-category.</div>
    </div>

    <!-- Image -->
    <div class="col-lg-3 mb-3">
  <label class="text-label form-label required">Images</label>

  <div class="image-upload-box" id="uploadBox">
    <input type="file" name="images[]" id="images" multiple accept="image/*">

    <!-- Camera Icon -->
    <div class="camera-icon">
      <i class="fa fa-camera"></i>
    </div>

    <!-- Preview -->
    <div class="preview-grid" id="imagePreview"></div>
  </div>
</div>


    <!-- Name -->
    <div class="col-lg-3 mb-3">
      <label class="text-label form-label required">Name</label>
      <input type="text" class="form-control" name="portfolio_name" id="portfolio_name" required>
      <div class="invalid-feedback">Please enter a name.</div>
    </div>

    <!-- Description -->
    <div class="col-lg-12 mb-3">
      <label>Description</label>
      <textarea class="form-control" name="description" id="description" rows="3"></textarea>
    </div>

    <div class="col-12 text-center mb-2">
      <button type="submit" name="submit" id="formBtn" class="btn btn-primary">Submit</button>
    </div>
  </div>
</form>
</tr>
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
                        <th><strong>category_id</strong></th>
                        <th><strong>sub_categories</strong></th>
                        <th><strong>Image</strong>
                <!-- <button type="button" class="btn btn-sm btn-info ms-2" id="previewAllBtn">
    Preview
</button> -->

            </th>
                         <th><strong>name</strong></th>
                         <th><strong>Description</strong></th>
                        <th style="width:80px;"><strong>Action</strong></th>
                    </tr>
                    
                </thead>
                
                <tbody>
                    

                    <tr>
                        <style>
                             
        /* Align action buttons to the right edge of the Action column */
td:last-child {
  text-align: right;
  vertical-align: middle;
  padding-right: 20px; /* adjust spacing from edge if needed */
}

td:last-child .d-flex {
  justify-content: flex-end;  /* push buttons to the right */
  align-items: center;        /* keep vertically aligned */
  gap: 8px;                   /* spacing between buttons */
}
    .circle-btn {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 20px;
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


.preview-img {
  position: relative;
  display: inline-block;
  margin: 5px;
}
.preview-img img {
  border-radius: 5px;
  border: 1px solid #ccc;
}
.preview-img .remove-img {
  position: absolute;
  top: -6px;
  right: -6px;
  background: red;
  color: white;
  font-size: 12px;
  border-radius: 50%;
  width: 16px;
  height: 16px;
  line-height: 14px;
  text-align: center;
  cursor: pointer;
}

</style>
                        </style>
                        
                   <tbody>
<?php
$sql = "SELECT p.id, 
               p.category, 
               p.subcategory, 
               c.name AS category_name, 
               s.sub_categories AS subcategory_name, 
               p.name AS portfolio_name, 
               p.image, 
               p.description
        FROM portfolio p
        LEFT JOIN category c ON p.category = c.id
        LEFT JOIN sub_categary s ON p.subcategory = s.id
        ORDER BY p.id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    echo "<tr><td colspan='6' class='text-danger'>Error: " . mysqli_error($conn) . "</td></tr>";
} elseif (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".htmlspecialchars($row['category_name'])."</td>";
        echo "<td>".htmlspecialchars($row['subcategory_name'])."</td>";

        // Decode and display multiple images
        $images = json_decode($row['image'], true);
        echo "<td>";
        if (!empty($images)) {
            foreach ($images as $img) {
                echo "<img src='portfolioimg/".htmlspecialchars($img)."' width='70' style='margin:5px; border-radius:5px;'>";
            }
        }
        echo "</td>";

        echo "<td>".htmlspecialchars($row['portfolio_name'])."</td>";
        echo "<td>".htmlspecialchars($row['description'])."</td>";

        // Action buttons
        echo "<td>
              <div class='d-flex justify-content-end align-items-center gap-2'>";

        // STATUS TOGGLE (optional - if you have a status column)

        // EDIT BUTTON (with SweetAlert trigger)
echo "<button type='button' 
        class='circle-btn bg-light-blue edit-btn' 
        data-id='".$row['id']."' 
        data-category='".$row['category']."' 
        data-subcategory='".$row['subcategory']."' 
        data-name=\"".htmlspecialchars($row['portfolio_name'], ENT_QUOTES)."\" 
        data-description=\"".htmlspecialchars($row['description'], ENT_QUOTES)."\" 
        data-images='".json_encode(json_decode($row['image'], true))."' 
        title='Edit'>
        <i class='fas fa-edit text-primary'></i>
      </button>";


       // DELETE BUTTON (SweetAlert)
        echo "<a href='?delete_id=".$row['id']."' 
                 class='circle-btn bg-light-red delete-btn' 
                 data-id='".$row['id']."'
                 title='Delete'>
                 <i class='fa fa-trash text-danger'></i>
              </a>";

        echo "</div>
              </td>";

        echo "</tr>";

// Modal HTML for editing this row
?>
<div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Edit Portfolio (ID: <?php echo $row['id']; ?>)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="post" enctype="multipart/form-data">
        <div class="modal-body">
          <input type="hidden" name="update_id" value="<?php echo $row['id']; ?>">

          <!-- Category -->
          <div class="mb-3">
            <label class="form-label">Category</label>
<select name="category_id" class="form-control category-select" required data-id="<?php echo $row['id']; ?>">

              <option value="">Choose...</option>
              <?php
              $res2 = mysqli_query($conn, "SELECT id,name FROM category ORDER BY name");
              while ($rowc = mysqli_fetch_assoc($res2)) {
                  $sel = ($row['category'] == $rowc['id']) ? "selected" : "";
                  echo '<option value="'.$rowc['id'].'" '.$sel.'>'.htmlspecialchars($rowc['name']).'</option>';
              }
              ?>
            </select>
          </div>

         <!-- Sub-Category -->
<div class="mb-3">
  <label class="form-label">Sub-Category</label>
  <select name="sub_categories" class="form-control subcategory-select" required id="sub_<?php echo $row['id']; ?>">
    <option value="">Choose...</option>
    <?php
    $res3 = mysqli_query($conn, "SELECT id,sub_categories FROM sub_categary WHERE category_id='".$row['category']."'");
    while ($rowsub = mysqli_fetch_assoc($res3)) {
        $sel = ($row['subcategory'] == $rowsub['id']) ? "selected" : "";
        echo '<option value="'.$rowsub['id'].'" '.$sel.'>'.htmlspecialchars($rowsub['sub_categories']).'</option>';
    }
    ?>
            </select>
          </div>

          <!-- Portfolio Name -->
          <div class="mb-3">
            <label class="form-label">Portfolio Name</label>
            <input type="text" class="form-control" name="portfolio_name"
                   value="<?php echo htmlspecialchars($row['portfolio_name']); ?>" required>
          </div>

          <!-- Description -->
          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" rows="3"><?php echo htmlspecialchars($row['description']); ?></textarea>
          </div>

          <!-- Images -->
          <div class="mb-3">
            <label class="form-label">Images</label>
            <input type="file" class="form-control" name="images[]" multiple>
            <div class="mt-2">
              <?php
              $imgs = json_decode($row['image'], true);
              if ($imgs) {
                foreach ($imgs as $img) {
                  echo "<img src='portfolioimg/".htmlspecialchars($img)."' width='70' style='margin:5px; border-radius:5px;'>";
                }
              }
              ?>
            </div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="submit" name="update" class="btn btn-primary">Update</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </form>

    </div>
  </div>
</div>
<?php


       
    }
} else {
    echo "<tr><td colspan='8' class='text-center'>No records found</td></tr>";
}

?>

	
                    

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
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function(){

  // ✅ For main Add form
  $("#category").change(function(){
    var category_id = $(this).val();
    $.ajax({
      url:  "get_subcategories.php",
      type: "POST",
      data: {category_id: category_id},
      success: function(data){
        $("#subcategory").html(data);
      }
    });
  });

  // ✅ For Edit Modals (dynamic subcategory loading)
  $(document).on('change', '.category-select', function(){
    var category_id = $(this).val();
    var modal_id = $(this).data('id'); // unique id for this row
    var targetSelect = "#sub_" + modal_id; // target subcategory dropdown

    $.ajax({
      url: "get_subcategories.php",
      type: "POST",
      data: {category_id: category_id},
      success: function(data){
        $(targetSelect).html(data);
      }
    });
  });

});

document.addEventListener('DOMContentLoaded', function() {
  // Select all delete buttons
  document.querySelectorAll('.delete-btn').forEach(function(button) {
    button.addEventListener('click', function(e) {
      e.preventDefault(); // Stop normal navigation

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
          window.location.href = deleteUrl; // Proceed to deletion
        }
      });
    });
  });
});


document.addEventListener("DOMContentLoaded", function() {
  // Attach SweetAlert to all edit buttons
  document.querySelectorAll(".edit-btn").forEach(button => {
    button.addEventListener("click", function() {
      const modalTarget = this.getAttribute("data-target");

      Swal.fire({
        title: "Edit Record",
        text: "Are you sure you want to edit this record?",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, Edit it!"
      }).then((result) => {
        if (result.isConfirmed) {
          // Open the Bootstrap modal dynamically
          const modal = document.querySelector(modalTarget);
          const bsModal = new bootstrap.Modal(modal);
          bsModal.show();
        }
      });
    });
  });
});

</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function(){

  // ✅ Load subcategories for main form
  $("#category").change(function(){
    var category_id = $(this).val();
    $.ajax({
      url: "get_subcategories.php",
      type: "POST",
      data: {category_id: category_id},
      success: function(data){
        $("#subcategory").html(data);
      }
    });
  });

  // ✅ EDIT BUTTON CLICK (move data to form)
  $(".edit-btn").click(function(e){
    e.preventDefault();

    const btn = $(this);
    const id = btn.data("id");
    const category = btn.data("category");
    const subcategory = btn.data("subcategory");
    const name = btn.data("name");
    const desc = btn.data("description");
    const images = JSON.parse(btn.attr("data-images") || "[]");

    Swal.fire({
      title: "Edit Record?",
      text: "Do you want to edit this record?",
      icon: "question",
      showCancelButton: true,
      confirmButtonText: "Yes, Edit it!",
      cancelButtonText: "Cancel"
    }).then((result) => {
      if (result.isConfirmed) {

        // Fill form fields
        // Remove required for edit (old images exist)
$("#images").prop("required", false);

        $("#update_id").val(id);
        $("#category").val(category).trigger("change");

        // Wait for subcategories to load
        setTimeout(() => { $("#subcategory").val(subcategory); }, 300);

        $("#portfolio_name").val(name);
        $("#description").val(desc);

       // Show images
let imgHTML = "";
if (images.length > 0) {
  images.forEach(img => {
    imgHTML += `
      <div class="preview-img" data-name="${img}">
        <img src="portfolioimg/${img}" width="30" style="border-radius:5px;">
        <span class="remove-img">&times;</span>
      </div>`;
  });
}
$("#imagePreview").html(imgHTML); 

// ✅ Remove required during edit
$("#images").prop("required", false);

// Change button text
$("#formBtn").text("Update").attr("name","update").removeClass("btn-primary").addClass("btn-success");
$("html, body").animate({ scrollTop: $("#portfolioForm").offset().top - 100 }, "slow");
      }
    });
  });

  // ✅ DELETE CONFIRM
  $(".delete-btn").click(function(e){
    e.preventDefault();
    const href = $(this).attr("href");

    Swal.fire({
      title: "Are you sure?",
      text: "This will permanently delete the record.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#d33",
      cancelButtonText: "Cancel",
      confirmButtonText: "Yes, Delete it!"
    }).then((result)=>{
      if(result.isConfirmed){
        window.location.href = href;
      }
    });
  });

});

// ✅ Track deleted images
let deletedImages = [];

$(document).on("click", ".remove-img", function() {
  const parent = $(this).closest(".preview-img");
  const imgName = parent.data("name");
  deletedImages.push(imgName);
  parent.fadeOut(300, function(){ $(this).remove(); });
});

// ✅ Before submitting form, add deleted images info
$("#portfolioForm").on("submit", function() {
  if (deletedImages.length > 0) {
    $("<input>").attr({
      type: "hidden",
      name: "deleted_images",
      value: JSON.stringify(deletedImages)
    }).appendTo(this);
  }
});



</script>



<script>
// (function() {
//   'use strict';
//   const form = document.getElementById('portfolioForm');

//   form.addEventListener('submit', function(event) {
//     // Custom validation for file input
//     const images = document.getElementById('images');
//     if (images.files.length === 0) {
//       images.classList.add('is-invalid');
//     } else {
//       images.classList.remove('is-invalid');
//       images.classList.add('is-valid');
//     }

//     // Standard Bootstrap validation
//     if (!form.checkValidity()) {
//       event.preventDefault();
//       event.stopPropagation();
//     }

//     form.classList.add('was-validated');
//   }, false);
// })();
</script>

<script>
  // Remove invalid class if files are selected
  if (this.files.length > 0) {
    this.classList.remove('is-invalid');
    this.classList.add('is-valid');
  }
</script>
<script>
  // Pass PHP array into JS
  const selectedImagesFromDB = <?php echo json_encode($selected_images); ?>;
  console.log(selectedImagesFromDB);
</script>

<!-- ✅ Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Preview Portfolio Images</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="previewGallery" class="d-flex flex-wrap justify-content-start gap-3"></div>
      </div>
      <div class="modal-footer">
        <button type="button" id="saveSelection" class="btn btn-success">Save</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {

    $("#previewAllBtn").click(function() {

        let gallery = $("#previewGallery");
        gallery.empty();

        let imagesToSave = [];

        $("table tbody tr").each(function() {
            const row = $(this);

            const category_id = row.find(".edit-btn").data("category");
            const subcategory_id = row.find(".edit-btn").data("subcategory");

            row.find("td:nth-child(4) img").each(function() {
                const src = $(this).attr("src");
                if (!src) return;

                const imgName = src.split("/").pop();

                imagesToSave.push({
                    image: imgName,
                    category_id: category_id,
                    subcategory_id: subcategory_id
                });

                const imgBlock = `
                    <div class="text-center" style="width: 90px;">
                        <img src="${src}" class="img-thumbnail mb-1"
                             style="width:80px; height:80px; object-fit:cover;">
                        <div>
                            <input type="checkbox" class="img-check mt-1"
                                   data-category="${category_id}"
                                   data-subcategory="${subcategory_id}"
                                   value="${imgName}">
                        </div>
                    </div>`;
                gallery.append(imgBlock);
            });
        });

        // ✅ Check boxes according to current selectedImagesFromDB
        $(".img-check").each(function() {
            const imgName = $(this).val();
            if (selectedImagesFromDB.includes(imgName)) {
                $(this).prop("checked", true);
            }
        });

        const modal = new bootstrap.Modal(document.getElementById("previewModal"));
        modal.show();

        // ---- SAVE BUTTON HANDLER ----
        $("#saveSelection").off("click").click(function() {

            const selected = [];

            $(".img-check:checked").each(function() {
                selected.push({
                    image: $(this).val(),
                    category_id: $(this).data("category"),
                    subcategory_id: $(this).data("subcategory")
                });
            });

            if (selected.length !== 3) {
                Swal.fire({
                    icon: "error",
                    title: "Select 3 Images",
                    text: "Exactly 3 images required!"
                });
                return;
            }

            $.ajax({
                url: "portfolio.php",
                type: "POST",
                dataType: "json",
                data: {
                    action: "save_preview",
                    images: JSON.stringify(selected)
                },
                success: function(res) {
                    if (res.status) {
                        // ✅ Update selectedImagesFromDB dynamically
                        selectedImagesFromDB.length = 0; // clear old array
                        selected.forEach(img => selectedImagesFromDB.push(img.image));

                        Swal.fire({
                            icon: "success",
                            title: "Updated!",
                            text: res.message,
                            timer: 1500,
                            showConfirmButton: false
                        });

                        $("#previewModal").modal("hide");

                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: res.message
                        });
                    }
                }
            });

        });

    });

    // Optional: keep selectedImagesFromDB in sync live
    $(document).on("change", ".img-check", function() {
        const imgName = $(this).val();
        if ($(this).is(":checked")) {
            if (!selectedImagesFromDB.includes(imgName)) selectedImagesFromDB.push(imgName);
        } else {
            const index = selectedImagesFromDB.indexOf(imgName);
            if (index > -1) selectedImagesFromDB.splice(index, 1);
        }
    });

});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll("table tbody tr td:nth-child(4)").forEach(td => {
    const imgs = td.querySelectorAll("img");
    const total = imgs.length;

    if (total > 4) {
      const more = document.createElement("span");
      more.className = "more-btn";
      more.textContent = `+${total - 4} more`;

      more.addEventListener("click", () => {
        td.classList.toggle("show-all");
        more.textContent = td.classList.contains("show-all")
          ? "Show less"
          : `+${total - 4} more`;
      });

      td.appendChild(more);
    }
  });
});
</script>

<script>
const input = document.getElementById("images");
const preview = document.getElementById("imagePreview");

// ✅ Don't clear old images when adding new ones
input.addEventListener("change", function () {
  // Don't reset innerHTML — keep old images
  Array.from(this.files).forEach(file => {
    if (!file.type.startsWith("image/")) return;

    const reader = new FileReader();
    reader.onload = e => {
      const wrapper = document.createElement("div");
      wrapper.classList.add("preview-img");
      wrapper.innerHTML = `
        <img src="${e.target.result}" width="50" style="border-radius:5px;">
        <span class="remove-img">&times;</span>
      `;
      preview.appendChild(wrapper);
    };
    reader.readAsDataURL(file);
  });
});

// ✅ Handle remove click
$(document).on("click", ".remove-img", function() {
  const parent = $(this).closest(".preview-img");
  const imgName = parent.data("name");
  if (imgName) deletedImages.push(imgName); // only if old image
  parent.fadeOut(200, () => parent.remove());
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const uploadBox = document.getElementById("uploadBox");
  const inputFile = document.getElementById("images");

  // ✅ Clicking anywhere inside box will open file dialog
  uploadBox.addEventListener("click", function(e) {
    // avoid conflict when clicking remove icons
    if (!e.target.classList.contains("remove-img")) {
      inputFile.click();
    }
  });

  // ✅ Stop click from triggering twice
  inputFile.addEventListener("click", function(e) {
    e.stopPropagation();
  });
});
</script>


    </body> 

    <!-- Mirrored from yashadmin.dexignzone.com/admin/form-validation.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 04 Mar 2025 10:22:45 GMT -->
    </html>.