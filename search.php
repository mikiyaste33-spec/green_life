<?php include('header.php'); ?>

<div class="container">
    <h2>Search Clinic Database</h2>
    <p>Search by <b>Name</b> or <b>Clinic ID</b> (e.g., GLP001, GLD005)</p>
    
    <form method="GET" style="display: flex; gap: 10px; margin-bottom: 30px;">
        <input type="text" name="query" placeholder="Enter Name or ID..." 
               value="<?php echo $_GET['query'] ?? ''; ?>" required style="flex: 1;">
        <button type="submit" style="width: 150px;">Find Record</button>
    </form>

    <?php
    if (isset($_GET['query'])) {
        $q = $conn->real_escape_string($_GET['query']);
        
        // 1. SEARCH PATIENTS
        $p_sql = "SELECT * FROM patient WHERE patient_name LIKE '%$q%' OR formatted_patient_id = '$q'";
        $p_res = $conn->query($p_sql);

        // 2. SEARCH DOCTORS
        $d_sql = "SELECT * FROM doctor WHERE doctor_name LIKE '%$q%' OR formatted_doctor_id = '$q'";
        $d_res = $conn->query($d_sql);

        echo "<hr>";

        // --- DISPLAY PATIENT RESULTS ---
        if ($p_res->num_rows > 0) {
            echo "<h3>Patient Results</h3>";
            while($row = $p_res->fetch_assoc()) {
                echo "<div class='card' style='border-left: 5px solid green;'>
                        <span style='float:right; color:#777;'>ID: <b>{$row['formatted_patient_id']}</b></span>
                        <h4>Patient: {$row['patient_name']}</h4>
                        <p>Age: {$row['age']} | Sex: {$row['sex']}<br>
                        Condition: <b>{$row['patient_condition']}</b></p>
                        <a href='patient.php?edit={$row['patient_id']}' style='color:blue;'>Edit Profile</a>
                      </div>";
            }
        }

        // --- DISPLAY DOCTOR RESULTS ---
        if ($d_res->num_rows > 0) {
            echo "<h3>Doctor Results</h3>";
            while($row = $d_res->fetch_assoc()) {
                echo "<div class='card' style='border-left: 5px solid blue;'>
                        <span style='float:right; color:#777;'>ID: <b>{$row['formatted_doctor_id']}</b></span>
                        <h4>Dr. {$row['doctor_name']}</h4>
                        <p>Specialization: <b>{$row['specialization']}</b></p>
                        <a href='doctor.php?edit={$row['doctor_id']}' style='color:blue;'>Update Info</a>
                      </div>";
            }
        }

        // --- NO RESULTS FOUND ---
        if ($p_res->num_rows == 0 && $d_res->num_rows == 0) {
            echo "<div class='card' style='border-left: 5px solid red;'>
                    <h4>No records found.</h4>
                    <p>Double check the spelling or the ID number (make sure to include GLP or GLD).</p>
                  </div>";
        }
    }
    ?>
</div>

<?php include('footer.php'); ?>
