<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Customers | Hotel Redisson</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>Customer List</h1>
</div>

<div class="container">
<a href="index.php" class="back-btn">⬅ Back</a>

<h2>Customer Records</h2>

<table>
<tr>
    <th>Name</th>
    <th>Phone</th>
    <th>Room</th>
    <th>Check-In</th>
    <th>Check-Out</th>
    <th>Actions</th>
</tr>

<?php
$sql = "SELECT customers.*, rooms.room_number 
        FROM customers 
        JOIN rooms ON customers.room_id = rooms.room_id";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['phone']."</td>";
    echo "<td>".$row['room_number']."</td>";
    echo "<td>".$row['checkin_date']."</td>";
    echo "<td>".$row['checkout_date']."</td>";
    echo "<td>
        <a class='edit-btn' href='edit_customer.php?id=".$row['customer_id']."'>Edit</a>
        <a class='delete-btn' href='delete_customer.php?id=".$row['customer_id']."'>Delete</a>
        <a class='service-btn' href='assign_services.php?id=".$row['customer_id']."'>Add Service</a>
    </td>";
    echo "</tr>";
}
?>
</table>
</div>

</body>
</html>
