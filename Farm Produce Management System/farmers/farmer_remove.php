<?php
include "../includes/db_connect.php";

$farmer_id = $_GET['farmer_id'];

$sql = "DELETE FROM farmer WHERE farmer_id='$farmer_id'";

if (mysqli_query($conn, $sql)) {
    header("Location: list.php?deleted=1");
    exit();
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
?>
