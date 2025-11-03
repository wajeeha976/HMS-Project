<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: view_assignments.php");
    exit;
}

$assign_id = intval($_GET['id']);

$aq = mysqli_query($conn, "SELECT * FROM customer_services WHERE id = $assign_id");
if (!$aq || mysqli_num_rows($aq) == 0) {
    header("Location: view_assignments.php");
    exit;
}
$assign = mysqli_fetch_assoc($aq);

$customers = mysqli_query($conn, "SELECT customer_id, name FROM customers ORDER BY name ASC");
$services = mysqli_query($conn, "SELECT service_id, service_name FROM services ORDER BY service_name ASC");

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = isset($_POST['customer_id']) ? intval($_POST['customer_id']) : 0;
    $service_id = isset($_POST['service_id']) ? intval($_POST['service_id']) : 0;

    if ($customer_id <= 0 || $service_id <= 0) {
        $error = "Please select both customer and service.";
    } else {
        $upd = mysqli_query($conn, "UPDATE customer_services SET customer_id = $customer_id, service_id = $service_id WHERE id = $assign_id");
        if ($upd) {
        echo "<script>alert('Service updated successfully!'); window.location='view_assignments.php';</script>";
            exit;
        } else {
            $error = "Update failed.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Assignment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="header"><h1>Edit Assignment</h1></div>
<div class="container">
    <a href="view_assignments.php" class="back-btn">⬅ Back</a>

    <?php if ($error): ?>
        <p style="color:#ffdddd; background:#660000; padding:8px; border-radius:6px;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Customer</label>
        <select name="customer_id" required>
            <option value="">-- choose customer --</option>
            <?php while ($c = mysqli_fetch_assoc($customers)): ?>
                <option value="<?php echo intval($c['customer_id']); ?>"
                    <?php if ($c['customer_id'] == $assign['customer_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($c['name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Service</label>
        <select name="service_id" required>
            <option value="">-- choose service --</option>
            <?php while ($s = mysqli_fetch_assoc($services)): ?>
                <option value="<?php echo intval($s['service_id']); ?>"
                    <?php if ($s['service_id'] == $assign['service_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($s['service_name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit" class="btn" style="margin-top:12px;">Update Assignment</button>
    </form>
</div>
</body>
</html>
