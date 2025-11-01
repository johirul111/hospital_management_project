<?php
include 'db_connect.php';
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit;
}
$res = mysqli_query($conn,"SELECT * FROM appointments");
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Appointments</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Appointments List</h2>
<a href="admin_dashboard.php" class="back-link">&larr; Back to Dashboard</a>
<?php if(mysqli_num_rows($res) > 0){ ?>
<table>
<tr>
<th>Serial</th>
<th>Patient Name</th>
<th>Doctor Name</th>
<th>Date</th>
</tr>
<?php $i=1; while($row = mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?= $i++ ?></td>
<td><?= $row['patient_name'] ?></td>
<td><?= $row['doctor_name'] ?></td>
<td><?= $row['appointment_date'] ?></td>
</tr>
<?php } ?>
</table>
<?php } else { echo "<p>No Appointments Found</p>"; } ?>
</div>
</body>
</html>
