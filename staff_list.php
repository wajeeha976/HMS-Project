<?php
include 'db.php';

$q = mysqli_query($conn, "SELECT * FROM staff ORDER BY staff_id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Staff List | Hotel Redisson</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header"><h1>Staff List</h1></div>
<div class="container">
<a href="index.php" class="back-btn">⬅ Home</a>

<table>
<tr>
<th>Photo</th>
<th>Name</th>
<th>Department</th>
<th>Actions</th>
</tr>

<?php if(mysqli_num_rows($q) > 0): ?>
<?php while($row = mysqli_fetch_assoc($q)): ?>
<tr>
<td><img src="staff/<?php echo $row['photo']; ?>" width="60" style="border-radius:6px;"></td>
<td><?php echo htmlspecialchars($row['staff_name']); ?></td>
<td><?php echo htmlspecialchars($row['department']); ?></td>
<td>
<a class="edit-btn" href="edit_staff.php?id=<?php echo $row['staff_id']; ?>">Edit</a>
<a class="delete-btn" href="delete_staff.php?id=<?php echo $row['staff_id']; ?>"
onclick="return confirm('Delete this staff member?');">Delete</a>
</td>
</tr>
<?php endwhile; else: ?>
<tr><td colspan="4">No staff found.</td></tr>
<?php endif; ?>
</table>

</div>
</body>
</html>
