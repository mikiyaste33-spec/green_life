<?php include('header.php'); 

// --- CREATE & UPDATE LOGIC ---
if (isset($_POST['save_doctor'])) {
    $name = $_POST['doctor_name']; 
    $spec = $_POST['specialization'];
    
    if (!empty($_POST['id_hidden'])) {
        $id = $_POST['id_hidden'];
        $conn->query("UPDATE doctor SET doctor_name='$name', specialization='$spec' WHERE doctor_id=$id");
    } else {
        $conn->query("INSERT INTO doctor (doctor_name, specialization) VALUES ('$name', '$spec')");
    }
    header("Location: doctor.php");
}

// --- DELETE LOGIC ---
if (isset($_GET['del'])) {
    $id = $_GET['del'];
    $conn->query("DELETE FROM doctor WHERE doctor_id = $id");
    header("Location: doctor.php");
}

// --- FETCH FOR EDIT ---
$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit = $conn->query("SELECT * FROM doctor WHERE doctor_id = $id")->fetch_assoc();
}
?>

<h2>Doctor Directory</h2>
<form method="POST" class="container">
    <input type="hidden" name="id_hidden" value="<?php echo $edit['doctor_id'] ?? ''; ?>">
    
    <label>Doctor Name:</label>
    <input type="text" name="doctor_name" placeholder="Doctor Name" value="<?php echo $edit['doctor_name'] ?? ''; ?>" required>
    
    <label>Specialization:</label>
    <input type="text" name="specialization" placeholder="Area of Expertise" value="<?php echo $edit['specialization'] ?? ''; ?>" required>
    
    <button type="submit" name="save_doctor"><?php echo $edit ? "Update Doctor" : "Add New Doctor"; ?></button>
    <?php if($edit): ?> <a href="doctor.php" style="margin-left:10px; color:gray;">Cancel</a> <?php endif; ?>
</form>

<table>
    <tr>
        <th>Staff ID</th>
        <th>Doctor Name</th>
        <th>Specialization</th>
        <th>Actions</th>
    </tr>
    <?php
    $res = $conn->query("SELECT * FROM doctor");
    while($row = $res->fetch_assoc()) {
        echo "<tr>
                <td style='font-weight:bold; color:blue;'>{$row['formatted_doctor_id']}</td>
                <td>{$row['doctor_name']}</td>
                <td>{$row['specialization']}</td>
                <td>
                    <a href='doctor.php?edit={$row['doctor_id']}' style='color:blue;'>Edit</a> | 
                    <a href='doctor.php?del={$row['doctor_id']}' style='color:red;' onclick='return confirm(\"Remove doctor?\")'>Delete</a>
                </td>
              </tr>";
    }
    ?>
</table>

<?php include('footer.php'); ?>
