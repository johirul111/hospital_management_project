<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Admin Dashboard</h2>
<div class="dash-box">
    <a href="add_doctor.php">Add Doctor</a>
    <a href="view_doctors.php">View Doctors</a>
    <a href="add_appointment.php">Add Appointment</a>
    <a href="view_appointments.php">View Appointments</a>
    <a href="logout.php">Logout</a>
</div>
</div>
</body>
</html>
