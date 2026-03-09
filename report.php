<?php 
include('header.php'); 

// SECURITY CHECK: Only 'admin' is allowed to see this page
if ($_SESSION['user'] !== 'admin') {
    echo "<div class='container' style='text-align:center; padding:50px;'>
            <h2 style='color:red;'>Access Denied!</h2>
            <p>You do not have permission to view clinical reports. Only Administrators can access this page.</p>
            <br>
            <a href='index.php' class='print-btn' style='background-color:gray; text-decoration:none;'>Return to Home</a>
          </div>";
    include('footer.php');
    exit(); // Stop the rest of the page from loading
}

// --- Data for the Report (Only loads if user is admin) ---
$p_total = $conn->query("SELECT COUNT(*) as total FROM patient")->fetch_assoc()['total'];
$d_total = $conn->query("SELECT COUNT(*) as total FROM doctor")->fetch_assoc()['total'];
$a_total = $conn->query("SELECT COUNT(*) as total FROM appointment")->fetch_assoc()['total'];
?>

<h2>Clinic Reports (Administrator Access)</h2>

<div class="dashboard-cards">
    <div class="card" style="border-left: 5px solid green;">
        <h3>Total Patients</h3>
        <p><?php echo $p_total; ?></p>
    </div>
    <div class="card" style="border-left: 5px solid blue;">
        <h3>Total Doctors</h3>
        <p><?php echo $d_total; ?></p>
    </div>
    <div class="card" style="border-left: 5px solid orange;">
        <h3>Total Appointments</h3>
        <p><?php echo $a_total; ?></p>
    </div>
</div>

<h3>Recent Appointments Summary</h3>
<table>
    <tr><th>Patient</th><th>Medical Condition</th><th>Assigned Doctor</th></tr>
    <?php
    $res = $conn->query("SELECT p.patient_name, p.patient_condition, d.doctor_name 
                         FROM appointment a 
                         JOIN patient p ON a.patient_id = p.patient_id 
                         JOIN doctor d ON a.doctor_id = d.doctor_id");
    while($row = $res->fetch_assoc()) {
        echo "<tr>
                <td>{$row['patient_name']}</td>
                <td>{$row['patient_condition']}</td>
                <td>{$row['doctor_name']}</td>
              </tr>";
    }
    ?>
</table>

<br>
<button onclick="window.print()" class="print-btn">Print Official Report</button>

<?php include('footer.php'); ?>