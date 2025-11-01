<?php
include 'db_connect.php';
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit;
}
$res = mysqli_query($conn,"SELECT * FROM doctors");
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Doctors</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Doctors List</h2>
<a href="admin_dashboard.php" class="back-link">&larr; Back to Dashboard</a>
<?php if(mysqli_num_rows($res) > 0){ ?>
<table>
<tr>
<th>Serial</th>
<th>Name</th>
<th>Specialty</th>
</tr>
<?php $i=1; while($row = mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?= $i++ ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['specialty'] ?></td>
</tr>
<?php } ?>
</table>
<?php } else { echo "<p>No Doctors Found</p>"; } ?>
</div>
</body>
</html>
