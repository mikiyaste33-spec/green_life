<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
include('db_connect.php');
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="compact-top-bar">
        <div class="brand-group">
            <!-- Container to hold the logo at the top -->
<img src="logo.png" alt="Logo" 
     style="position: fixed; top: 10px; left: 10px; 
            height: 50px; width: 50px; 
            border-radius: 50%; 
            object-fit: cover; 
            border: 2px solid #ccc; /* Optional: adds a border around the circle */
            z-index: 1000;">

        <div class="text-group">
                <h1>Green Life Clinic</h1>
                <p>Logged in: <b><?php echo $_SESSION['user']; ?></b></p>
            </div>
        </div>
    </div>
</header>

<ul>
    <li><a href="index.php">Home</a></li>
    <li><a href="patient.php">Patients</a></li>
    <li><a href="doctor.php">Doctors</a></li>
    <li><a href="appointment.php">Appointments</a></li>
    <li><a href="search.php">Search</a></li>
    <?php if($_SESSION['user'] == 'admin') echo '<li><a href="report.php">Reports</a></li>'; ?>
    <li style="float:right"><a href="logout.php" style="background:#d9534f;">Logout</a></li>
</ul>

<div class="container">
