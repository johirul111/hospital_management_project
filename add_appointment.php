<?php
include 'db_connect.php';
if(isset($_POST['add'])){
    $p = $_POST['patient_name'];
    $d = $_POST['doctor_name'];
    $date = $_POST['appointment_date'];
    mysqli_query($conn,"INSERT INTO appointments(patient_name,doctor_name,appointment_date) VALUES('$p','$d','$date')");
    $msg = "✅ Appointment added successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Appointment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Add Appointment</h2>
<a href="admin_dashboard.php" class="back-link">&larr; Back to Dashboard</a>
<div class="box-form">
<form method="POST">
<input type="text" name="patient_name" placeholder="Patient Name" required>
<input type="text" name="doctor_name" placeholder="Doctor Name" required>
<input type="date" name="appointment_date" required>
<input type="submit" name="add" value="Add Appointment">
</form>
<?php if(isset($msg)) echo "<p style='color:green;'>$msg</p>"; ?>
</div>
</div>
</body>
</html>
