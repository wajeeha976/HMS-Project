<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    mysqli_query($conn, "DELETE FROM customer_services WHERE customer_id='$id'");

    mysqli_query($conn, "DELETE FROM customers WHERE customer_id='$id'");

    echo "<script>alert('Customer deleted successfully!'); window.location='customers_list.php';</script>";
} else {
    echo "<script>alert('Customer ID missing!'); window.location='customers_list.php';</script>";
}
?>
