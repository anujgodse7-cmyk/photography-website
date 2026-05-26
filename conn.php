<?php
$server   = "localhost";
$db_user  = "root";
$db_pass  = "";
$database = "photography";

$conn = mysqli_connect($server, $db_user, $db_pass, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>