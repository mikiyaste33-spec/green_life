<?php include('header.php'); 

// --- 1. CREATE & UPDATE LOGIC ---
if (isset($_POST['save_apt'])) {
    $pid = $_POST['pid'];
    $did = $_POST['did'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    if (!empty($_POST['id_hidden'])) {
        // UPDATE existing appointment
        $id = $_POST['id_hidden'];
        $sql = "UPDATE appointment SET patient_id=$pid, doctor_id=$did, appointment_date='$date', appointment_time='$time' WHERE appointment_id=$id";
    } else {
        // INSERT new appointment (Auto-ID handles the number)
        $sql = "INSERT INTO appointment (patient_id, doctor_id, appointment_date, appointment_time) VALUES ($pid, $did, '$date', '$time')";
    }
    $conn->query($sql);
    header("Location: appointment.php");
}

// --- 2. DELETE LOGIC ---
if (isset($_GET['del'])) {
    $id = $_GET['del'];
    $conn->query("DELETE FROM appointment WHERE appointment_id = $id");
    header("Location: appointment.php");
}

// --- 3. FETCH FOR EDIT ---
$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit = $conn->query("SELECT * FROM appointment WHERE appointment_id = $id")->fetch_assoc();
}
?>

<h2>Appointment Management</h2>

<form method="POST" class="container">
    <input type="hidden" name="id_hidden" value="<?php echo $edit['appointment_id'] ?? ''; ?>">
    
    <label>Select Patient:</label>
    <select name="pid" required>
        <option value="">-- Choose Patient --</option>
        <?php 
        $pts = $conn->query("SELECT * FROM patient"); 
        while($p = $pts->fetch_assoc()) {
            $sel = ($edit['patient_id'] ?? '') == $p['patient_id'] ? 'selected' : '';
            // Show GLP ID in the dropdown for better tracking
            echo "<option value='{$p['patient_id']}' $sel>{$p['formatted_patient_id']} - {$p['patient_name']}</option>";
        }
        ?>
    </select>

    <label>Select Doctor:</label>
    <select name="did" required>
        <option value="">-- Choose Doctor --</option>
        <?php 
        $docs = $conn->query("SELECT * FROM doctor"); 
        while($d = $docs->fetch_assoc()) {
            $sel = ($edit['doctor_id'] ?? '') == $d['doctor_id'] ? 'selected' : '';
            // Show GLD ID in the dropdown
            echo "<option value='{$d['doctor_id']}' $sel>{$d['formatted_doctor_id']} - {$d['doctor_name']}</option>";
        }
        ?>
    </select>

    <label>Date:</label>
    <input type="date" name="date" value="<?php echo $edit['appointment_date'] ?? ''; ?>" required>

    <label>Time:</label>
    <input type="time" name="time" value="<?php echo $edit['appointment_time'] ?? ''; ?>" required>

    <button type="submit" name="save_apt"><?php echo $edit ? "Update Schedule" : "Book New Appointment"; ?></button>
    <?php if($edit): ?> <a href="appointment.php" style="margin-left:10px; color:gray;">Cancel</a> <?php endif; ?>
</form>

<table>
    <thead>
        <tr>
            <th>Appt ID</th>
            <th>Patient (ID)</th>
            <th>Doctor (ID)</th>
            <th>Date</th>
            <th>Time</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // JOIN query to pull formatted IDs from all three tables
        $res = $conn->query("SELECT a.appointment_id, a.formatted_appt_id, 
                             p.patient_name, p.formatted_patient_id, 
                             d.doctor_name, d.formatted_doctor_id, 
                             a.appointment_date, a.appointment_time 
                             FROM appointment a 
                             JOIN patient p ON a.patient_id = p.patient_id 
                             JOIN doctor d ON a.doctor_id = d.doctor_id");
        
        while($row = $res->fetch_assoc()) {
            echo "<tr>
                    <td style='font-weight:bold;'>{$row['formatted_appt_id']}</td>
                    <td>{$row['patient_name']} <small>({$row['formatted_patient_id']})</small></td>
                    <td>{$row['doctor_name']} <small>({$row['formatted_doctor_id']})</small></td>
                    <td>{$row['appointment_date']}</td>
                    <td>{$row['appointment_time']}</td>
                    <td>
                        <a href='appointment.php?edit={$row['appointment_id']}' style='color:blue;'>Edit</a> | 
                        <a href='appointment.php?del={$row['appointment_id']}' style='color:red;' onclick='return confirm(\"Cancel appointment?\")'>Delete</a>
                    </td>
                  </tr>";
        }
        ?>
    </tbody>
</table>

<?php include('footer.php'); ?>
