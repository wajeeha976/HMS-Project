<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Rooms | Hotel Redisson</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="header">
    <h1>Rooms List</h1>
</div>

<div class="container">
<a href="index.php" class="back-btn">⬅ Back</a>

<h2>Room Records</h2>

<table>
<tr>
    <th>Room Number</th>
    <th>Room Type</th>
    <th>Status</th>
</tr>

<?php
$sql = "SELECT * FROM rooms ORDER BY room_number ASC";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['room_number']) . "</td>";
        echo "<td>" . htmlspecialchars($row['room_type']) . "</td>";
        echo "<td>" . htmlspecialchars($row['status']) . "</td>";
        echo "</tr>";
    }
}else{
    echo "<tr><td colspan='3'>No rooms found.</td></tr>";
}
?>
</table>
</div>

</body>
</html>
