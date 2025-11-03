<?php
include 'db.php';

if(!isset($_GET['id'])) {
    header("Location: staff_list.php");
    exit;
}

$id = intval($_GET['id']);

$q = mysqli_query($conn, "SELECT * FROM staff WHERE staff_id = $id");
$data = mysqli_fetch_assoc($q);

if(!$data){
    exit("Staff not found");
}

$success = false;
$error = "";

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $name = mysqli_real_escape_string($conn, $_POST['staff_name']);
    $dept = mysqli_real_escape_string($conn, $_POST['department']);
    $photo = mysqli_real_escape_string($conn, $_POST['photo']);

    if($name == "" || $dept == ""){
        $error = "All fields required.";
    } else {
        mysqli_query($conn, "UPDATE staff SET staff_name='$name', department='$dept', photo='$photo' WHERE staff_id = $id");
        $success = true;
        
        $q = mysqli_query($conn, "SELECT * FROM staff WHERE staff_id = $id");
        $data = mysqli_fetch_assoc($q);
        echo "<script>alert('Staff updated successfully!'); window.location='staff_list.php';</script>";

    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Staff</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header"><h1>Edit Staff</h1></div>
<div class="container">
<a href="staff_list.php" class="back-btn">⬅ Back</a>

<form method="post">
<label>Staff Name</label>
<input type="text" name="staff_name" value="<?php echo $data['staff_name']; ?>">

<label>Department</label>
<input type="text" name="department" value="<?php echo $data['department']; ?>">

<label>Photo URL / Path</label>
<input type="text" name="photo" value="<?php echo $data['photo']; ?>">

<button class="btn" type="submit">Update</button>
</form>

</div>
</body>
</html>
