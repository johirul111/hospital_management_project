<?php
include 'db_connect.php';
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $specialty = $_POST['specialty'];
    mysqli_query($conn,"INSERT INTO doctors(name,specialty) VALUES('$name','$specialty')");
    $msg = "✅ Doctor added successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Doctor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Add Doctor</h2>
<a href="admin_dashboard.php" class="back-link">&larr; Back to Dashboard</a>
<div class="box-form">
<form method="POST">
<input type="text" name="name" placeholder="Doctor Name" required>
<input type="text" name="specialty" placeholder="Specialty" required>
<input type="submit" name="add" value="Add Doctor">
</form>
<?php if(isset($msg)) echo "<p style='color:green;'>$msg</p>"; ?>
</div>
</div>
</body>
</html>
