// This snippet is inside your patient.php
if (!empty($_POST['id_hidden'])) {
    $id = $_POST['id_hidden'];
    $sql = "UPDATE patient SET 
            patient_name='{$_POST['patient_name']}', 
            age={$_POST['age']}, 
            sex='{$_POST['sex']}', 
            patient_condition='{$_POST['condition']}' 
            WHERE patient_id=$id";
    $conn->query($sql);
}