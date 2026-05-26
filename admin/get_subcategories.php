<?php
include("connection.php");

if (isset($_POST['category_id'])) {
    $category_id = intval($_POST['category_id']);
    $query = "SELECT id, sub_categories FROM sub_categary WHERE category_id = '$category_id'";
    $result = mysqli_query($conn, $query);
    echo '<option value="">Choose...</option>';
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<option value="'.$row['id'].'">'.htmlspecialchars($row['sub_categories']).'</option>';
    }
}
?> 