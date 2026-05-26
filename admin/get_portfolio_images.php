<?php
$folder = "portfolioimg/"; // Folder jahan portfolio images upload hoti hain
$files = glob($folder . "*.{jpg,jpeg,png,gif,webp}", GLOB_BRACE);

$images = [];
foreach ($files as $file) {
    $images[] = basename($file);
}

header('Content-Type: application/json');
echo json_encode($images);
?>
