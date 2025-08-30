<?php
require_once 'session.php';
require_once 'config.php'; // your DB connection

if(isset($_POST['update_photo']) && isset($_FILES['student_id_photo'])){
    $mem_id = $_POST['mem_id'];

    if($_FILES['student_id_photo']['error'] == 0){
        $photo_name = time().'_'.$_FILES['student_id_photo']['name'];
        move_uploaded_file($_FILES['student_id_photo']['tmp_name'], 'uploads/'.$photo_name);

        // Update in database
        $conn->query("UPDATE member SET student_id_photo = '$photo_name' WHERE mem_id = '$mem_id'") or die(mysqli_error($conn));
    }

    echo "<script>window.location='member.php';</script>";
}
?>
