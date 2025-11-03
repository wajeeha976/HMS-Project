<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Hotel Redisson | Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body class="home-bg">

<div class="header">
    <h1>Hotel Redisson Management System</h1>
</div>

<div class="menu-container">

<a class="menu-card" href="customers_list.php">
    <h2>Customers</h2>
    <p>View & Manage Guests</p>
</a>

<a class="menu-card" href="rooms_list.php">
    <h2>Rooms</h2>
    <p>View Rooms & Pricing</p>
</a>


<a class="menu-card" href="staff_list.php">
    <h2>Staff</h2>
    <p>Hotel Team Directory</p>
</a>

<a class="menu-card" href="assign_services.php">
    <h2>Assign Services</h2>
    <p>Select a customer & service to assign</p>
</a>

<a class="menu-card" href="view_assignments.php">
    <h2>View Assignments</h2>
    <p>See which customer has which service</p>
</a>



</div>

</body>
</html>
