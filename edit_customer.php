<?php 
include 'db.php'; 

$id = $_GET['id'];
$sql = "SELECT * FROM customers WHERE customer_id = '$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$rooms = mysqli_query($conn, "SELECT * FROM rooms");
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Customer</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header"><h1>Edit Customer Details</h1></div>

<div class="container">
<a href="customers_list.php" class="back-btn">⬅ Back</a>

<form method="POST">
<label>Name</label>
<input type="text" name="name" value="<?php echo $row['name']; ?>" required>

<label>Phone</label>
<input type="text" name="phone" value="<?php echo $row['phone']; ?>" required>

<label>Room</label>
<select name="room_id">
<?php while($r = mysqli_fetch_assoc($rooms)){ ?>
<option value="<?php echo $r['room_id']; ?>" <?php if($r['room_id']==$row['room_id']) echo "selected"; ?>>
<?php echo $r['room_number']; ?>
</option>
<?php } ?>
</select>

<label>Check-In Date</label>
<input type="date" name="checkin" value="<?php echo $row['checkin_date']; ?>" required>

<label>Check-Out Date</label>
<input type="date" name="checkout" value="<?php echo $row['checkout_date']; ?>" required>

<button type="submit" name="update">Update</button>
</form>
</div>

</body>
</html>

<?php
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $room = $_POST['room_id'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];

    $update = "UPDATE customers SET 
                name='$name', 
                phone='$phone', 
                room_id='$room',
                checkin_date='$checkin',
                checkout_date='$checkout' 
               WHERE customer_id='$id'";

    mysqli_query($conn, $update);

    echo "<script>alert('Customer updated successfully!'); window.location='customers_list.php';</script>";
}
?>
