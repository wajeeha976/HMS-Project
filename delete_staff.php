<?php
include 'db.php';

if(!isset($_GET['id'])){
    header("Location: staff_list.php");
    exit;
}

$id = intval($_GET['id']);
mysqli_query($conn, "DELETE FROM staff WHERE staff_id = $id");

echo "<script>alert('Employee Deleted successfully!'); window.location='staff_list.php';</script>";
exit;
?>
