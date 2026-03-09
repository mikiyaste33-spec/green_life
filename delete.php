<?php
include('db_connect.php');
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Determine which table to delete from based on ID prefix
    if (strpos($id, 'P') === 0) {
        $conn->query("DELETE FROM patient WHERE patient_id = '$id'");
        header("Location: patient.php?msg=deleted");
    } else {
        $conn->query("DELETE FROM doctor WHERE doctor_id = '$id'");
        header("Location: doctor.php?msg=deleted");
    }
}
?>