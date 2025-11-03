<?php
include 'db.php';

$error = '';
$success = false;

$customers = mysqli_query($conn, "SELECT customer_id, name FROM customers ORDER BY name ASC");
$services = mysqli_query($conn, "SELECT service_id, service_name FROM services ORDER BY service_name ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = isset($_POST['customer_id']) ? intval($_POST['customer_id']) : 0;
    $service_id = isset($_POST['service_id']) ? intval($_POST['service_id']) : 0;
    $date_added = date('Y-m-d');

    if ($customer_id <= 0) {
        $error = "Please select a customer.";
    } elseif ($service_id <= 0) {
        $error = "Please select a service.";
    } else {
        $cchk = mysqli_query($conn, "SELECT customer_id FROM customers WHERE customer_id = $customer_id");
        $schk = mysqli_query($conn, "SELECT service_id FROM services WHERE service_id = $service_id");

        if (!$cchk || mysqli_num_rows($cchk) == 0) {
            $error = "Selected customer not found.";
        } elseif (!$schk || mysqli_num_rows($schk) == 0) {
            $error = "Selected service not found.";
        } else {
            $ins = mysqli_query($conn, "INSERT INTO customer_services (customer_id, service_id, date_added) VALUES ($customer_id, $service_id, '$date_added')");
            if ($ins) {
                $success = true;
            } else {
                $error = "Database error — could not assign service.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Assign Service | Hotel Redisson</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="header"><h1>Assign Services</h1></div>
<div class="container">
    <a href="index.php" class="back-btn">⬅ Back Home</a>

    <?php if ($success): ?>
        <div style="padding:12px; background: rgba(0,128,0,0.1); border:1px solid gold; margin:12px 0; border-radius:6px;">
            <strong>Service assigned successfully.</strong>
            <div style="margin-top:10px;">
                <a href="assign_services.php" class="service-btn">Assign More</a>
            </div>
        </div>
    <?php else: ?>

        <?php if ($error): ?>
            <p style="color:#ffdddd; background:#660000; padding:8px; border-radius:6px;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="post" style="margin-top:12px;">
            <label>Select Customer</label>
            <select name="customer_id" required>
                <option value="">-- Choose customer --</option>
                <?php
                mysqli_data_seek($customers, 0);
                while ($c = mysqli_fetch_assoc($customers)) {
                    echo '<option value="'.intval($c['customer_id']).'">'.htmlspecialchars($c['name']).'</option>';
                }
                ?>
            </select>

            <label>Select Service</label>
            <select name="service_id" required>
                <option value="">-- Choose service --</option>
                <?php
                mysqli_data_seek($services, 0);
                while ($s = mysqli_fetch_assoc($services)) {
                    echo '<option value="'.intval($s['service_id']).'">'.htmlspecialchars($s['service_name']).'</option>';
                }
                ?>
            </select>

            <button type="submit" class="btn" style="margin-top:12px;">Assign</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
