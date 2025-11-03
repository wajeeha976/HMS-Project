<?php
include 'db.php';

$sql = "
    SELECT cs.id AS assign_id, cs.date_added, c.customer_id, c.name AS customer_name,
           s.service_id, s.service_name
    FROM customer_services cs
    JOIN customers c ON cs.customer_id = c.customer_id
    JOIN services s ON cs.service_id = s.service_id
    ORDER BY cs.date_added DESC, cs.id DESC
";
$res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Assigned Services | Hotel Redisson</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="header"><h1>Assigned Services</h1></div>
<div class="container">
    <a href="index.php" class="back-btn">⬅ Back Home</a>

    <h2>All Assignments</h2>

    <table>
        <tr>
            <th>Customer</th>
            <th>Service</th>
            <th>Date Assigned</th>
            <th>Actions</th>
        </tr>

        <?php if ($res && mysqli_num_rows($res) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['service_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['date_added']); ?></td>
                    <td>
                        <a class="edit-btn" href="edit_assignment.php?id=<?php echo intval($row['assign_id']); ?>">Update</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4">No assignments found.</td></tr>
        <?php endif; ?>
    </table>
</div>
</body>
</html>
