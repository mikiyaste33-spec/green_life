<?php include('header.php'); 

// --- CREATE & UPDATE LOGIC ---
if (isset($_POST['save_patient'])) {
    $name = $_POST['patient_name'];
    $age = $_POST['age']; 
    $sex = $_POST['sex']; 
    $cond = $_POST['condition'];

    if (!empty($_POST['id_hidden'])) {
        $id = $_POST['id_hidden'];
        $sql = "UPDATE patient SET patient_name='$name', age=$age, sex='$sex', patient_condition='$cond' WHERE patient_id=$id";
    } else {
        $sql = "INSERT INTO patient (patient_name, age, sex, patient_condition) VALUES ('$name', $age, '$sex', '$cond')";
    }
    $conn->query($sql);
    header("Location: patient.php");
}

// --- DELETE LOGIC ---
if (isset($_GET['del'])) {
    $id = $_GET['del'];
    $conn->query("DELETE FROM patient WHERE patient_id = $id");
    header("Location: patient.php");
}

// --- FETCH FOR EDIT ---
$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit = $conn->query("SELECT * FROM patient WHERE patient_id = $id")->fetch_assoc();
}
?>

<h2>Patient Management</h2>
<form method="POST" class="container">
    <input type="hidden" name="id_hidden" value="<?php echo $edit['patient_id'] ?? ''; ?>">
    
    <label>Patient Name:</label>
    <input type="text" name="patient_name" placeholder="Full Name" value="<?php echo $edit['patient_name'] ?? ''; ?>" required>
    
    <label>Age:</label>
    <input type="number" name="age" placeholder="Age" value="<?php echo $edit['age'] ?? ''; ?>" required>
    
    <label>Sex:</label>
    <select name="sex">
        <option value="M" <?php if(($edit['sex']??'')=='M') echo 'selected'; ?>>Male</option>
        <option value="F" <?php if(($edit['sex']??'')=='F') echo 'selected'; ?>>Female</option>
    </select>
    
    <label>Condition:</label>
    <input type="text" name="condition" placeholder="Medical Condition" value="<?php echo $edit['patient_condition'] ?? ''; ?>" required>
    
    <button type="submit" name="save_patient"><?php echo $edit ? "Update Patient" : "Register Patient"; ?></button>
    <?php if($edit): ?> <a href="patient.php" style="margin-left:10px; color:gray;">Cancel</a> <?php endif; ?>
</form>

<table>
    <tr>
        <th>Clinic ID</th>
        <th>Name</th>
        <th>Age</th>
        <th>Sex</th>
        <th>Condition</th>
        <th>Actions</th>
    </tr>
    <?php
    $res = $conn->query("SELECT * FROM patient");
    while($row = $res->fetch_assoc()) {
        echo "<tr>
                <td style='font-weight:bold; color:green;'>{$row['formatted_patient_id']}</td>
                <td>{$row['patient_name']}</td>
                <td>{$row['age']}</td>
                <td>{$row['sex']}</td>
                <td>{$row['patient_condition']}</td>
                <td>
                    <a href='patient.php?edit={$row['patient_id']}' style='color:blue;'>Edit</a> | 
                    <a href='patient.php?del={$row['patient_id']}' style='color:red;' onclick='return confirm(\"Delete patient?\")'>Delete</a>
                </td>
              </tr>";
    }
    ?>
</table>

<?php include('footer.php'); ?>
