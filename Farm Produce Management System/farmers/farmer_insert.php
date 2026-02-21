<?php
include "../includes/db_connect.php";

$farmer_id      = $_POST['farmer_id'];
$farmer_name    = $_POST['farmer_name'];
$contact_no     = $_POST['contact_no'];
$email          = $_POST['email'];
$address        = $_POST['address'];
$farm_location  = $_POST['farm_location'];

$sql = "INSERT INTO farmer (farmer_id, farmer_name, contact_no, email, address, farm_location)
        VALUES ('$farmer_id', '$farmer_name', '$contact_no', '$email', '$address', '$farm_location')";

if (mysqli_query($conn, $sql)) {
    header("Location: list.php?success=1");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
