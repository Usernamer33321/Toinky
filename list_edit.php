<!DOCTYPE HTML>
<?php
require_once 'session.php';
require_once 'account_name.php';
require 'config.php';

// ---------- helpers ----------
function ensure_uploads_dir() {
    $dir = __DIR__ . "/uploads";
    if (!is_dir($dir)) { @mkdir($dir, 0775, true); }
}
function make_safe_filename($original) {
    // normalize filename (no spaces, keep extension)
    $ext = pathinfo($original, PATHINFO_EXTENSION);
    $base = pathinfo($original, PATHINFO_FILENAME);
    $base = preg_replace('/[^A-Za-z0-9_\-]/', '_', $base);
    return time() . '_' . uniqid() . '_' . $base . ($ext ? ('.' . strtolower($ext)) : '');
}
function display_image($filename){
    // $filename is what's stored in DB (e.g. "pic.jpg")
    $path = "uploads/" . $filename;
    return (!empty($filename) && file_exists($path)) ? $path : "uploads/default.png";
}
// ---------- /helpers ----------

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id         = intval($_POST['id']);
    $firstname  = mysqli_real_escape_string($conn, $_POST['firstname']);
    $middlename = mysqli_real_escape_string($conn, $_POST['middlename']);
    $lastname   = mysqli_real_escape_string($conn, $_POST['lastname']);
    $id_number  = mysqli_real_escape_string($conn, $_POST['id_number']);
    $status     = mysqli_real_escape_string($conn, $_POST['status']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $username   = mysqli_real_escape_string($conn, $_POST['username']);
    $year       = mysqli_real_escape_string($conn, $_POST['year']);
    $gpa        = mysqli_real_escape_string($conn, $_POST['gpa']);
    $program    = mysqli_real_escape_string($conn, $_POST['program']);

    ensure_uploads_dir();

    // Build optional SQL fragments only if new files are uploaded
    $profile_sql = "";
    if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK){
        $newName = make_safe_filename($_FILES['profile_pic']['name']);
        $dest = __DIR__ . "/uploads/" . $newName;
        if(move_uploaded_file($_FILES['profile_pic']['tmp_name'], $dest)){
            // store only filename in DB (NOT "uploads/...") to match your list.php
            $profile_sql = ", profile_pic='".mysqli_real_escape_string($conn, $newName)."'";
        }
    }

    $student_sql = "";
    if(isset($_FILES['student_id_photo']) && $_FILES['student_id_photo']['error'] === UPLOAD_ERR_OK){
        $newName = make_safe_filename($_FILES['student_id_photo']['name']);
        $dest = __DIR__ . "/uploads/" . $newName;
        if(move_uploaded_file($_FILES['student_id_photo']['tmp_name'], $dest)){
            $student_sql = ", student_id_photo='".mysqli_real_escape_string($conn, $newName)."'";
        }
    }

    $document_sql = "";
    if(isset($_FILES['document_file']) && $_FILES['document_file']['error'] === UPLOAD_ERR_OK){
        $newName = make_safe_filename($_FILES['document_file']['name']);
        $dest = __DIR__ . "/uploads/" . $newName;
        if(move_uploaded_file($_FILES['document_file']['tmp_name'], $dest)){
            $document_sql = ", document_file='".mysqli_real_escape_string($conn, $newName)."'";
        }
    }

    // Update query
    $sql = "UPDATE users SET 
                firstname='$firstname',
                middlename='$middlename',
                lastname='$lastname',
                id_number='$id_number',
                status='$status',
                email='$email',
                username='$username',
                year='$year',
                gpa='$gpa',
                program='$program'
                $profile_sql
                $student_sql
                $document_sql
            WHERE id='$id'";

    if($conn->query($sql)){
        echo "<script>
                alert('Student information updated successfully!');
                window.location.href='list.php';
              </script>";
        exit;
    } else {
        $error = "Error updating record: ".$conn->error;
    }
}

// Get student data if id is set
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $res = $conn->query("SELECT * FROM users WHERE id='$id'");
    if($res && $res->num_rows > 0){
        $user = $res->fetch_assoc();
    } else {
        die("User not found");
    }
} else {
    die("No user ID specified");
}
?>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Student | Scholarship Tracker</title>
<link rel="stylesheet" href="css/bootstrap.css">
<style>
body { background-color: #fff3cd; font-family: 'Arial', sans-serif; }
h1 {
    font-family: 'Orbitron', sans-serif;
    font-size: 3em;
    color: #4f4aff;
    text-align: center;
    text-shadow: 0 0 8px rgba(79, 74, 255, 0.7);
    margin: 20px 0;
}
/* Logo Row */
.logo-row {
    display: flex; justify-content: center; align-items: center;
    flex-wrap: wrap; gap: 15px; margin-bottom: 20px; text-align: center;
}
.logo { max-height: 60px; width: auto; transition: transform .3s, box-shadow .3s; cursor: pointer; }
.logo:hover { transform: scale(1.1); box-shadow: 0 8px 15px rgba(0,0,0,0.3); }
/* Card */
.card {
    max-width: 950px; margin: auto; background-color: white; padding: 25px;
    border-radius: 12px; box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}
/* Section Titles */
.section-title {
    font-size: 1.3em; font-weight: bold; color: #4f4aff;
    border-bottom: 2px solid #d0d0ff; padding-bottom: 5px; margin-top: 20px;
}
/* Form Images */
.form-img {
    width: 140px; height: 140px; object-fit: cover; border-radius: 8px;
    border: 2px solid #d0d0ff; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin-bottom: 10px;
}
/* Labels */
.form-label { font-weight: bold; color: #4f4aff; }
/* Buttons */
.btn-success, .btn-secondary { border-radius: 25px; transition: all 0.3s ease; }
.btn-success:hover { background-color: #3c3aff; border-color: #3c3aff; }
.btn-secondary:hover { background-color: #6c6cff; border-color: #6c6cff; color: white; }
</style>
</head>
<body>

<!-- Logos -->
<div class="logo-row">
    <a href="https://www.facebook.com/CEC1915EASTERNIANS"><img src="CECLogo.png" alt="CEC Logo" class="logo"/></a>
    <a href="https://www.cebucity.gov.ph/"><img src="CEBUCitySeal.png" alt="Cebu City Seal" class="logo"/></a>
    <a href="https://www.deped.gov.ph/"><img src="DepEDLogo.png" alt="DepED Logo" class="logo"/></a>
    <a href="https://ched.gov.ph/"><img src="CHED.png" alt="CHED Logo" class="logo"/></a>
    <a href="https://www.bagongpilipinastayo.com/"><img src="BagongPilipinas.png" alt="Bagong Pilipinas Logo" class="logo"/></a>
</div>

<h1>Edit Student</h1>
<div class="card">
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">

        <div class="section-title">Personal Information</div>
        <div class="row">
            <div class="col-md-6 form-group">
                <label class="form-label">Firstname</label>
                <input type="text" name="firstname" class="form-control" value="<?php echo htmlspecialchars($user['firstname']); ?>" required>
            </div>
            <div class="col-md-6 form-group">
                <label class="form-label">Middlename</label>
                <input type="text" name="middlename" class="form-control" value="<?php echo htmlspecialchars($user['middlename']); ?>">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 form-group">
                <label class="form-label">Lastname</label>
                <input type="text" name="lastname" class="form-control" value="<?php echo htmlspecialchars($user['lastname']); ?>" required>
            </div>
            <div class="col-md-6 form-group">
                <label class="form-label">ID Number</label>
                <input type="text" name="id_number" class="form-control" value="<?php echo htmlspecialchars($user['id_number']); ?>" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 form-group">
                <label class="form-label">Status</label>
                <input type="text" name="status" class="form-control" value="<?php echo htmlspecialchars($user['status']); ?>" required>
            </div>
            <div class="col-md-6 form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            </div>
            <div class="col-md-6 form-group">
                <label class="form-label">Year</label>
                <input type="text" name="year" class="form-control" value="<?php echo htmlspecialchars($user['year']); ?>" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 form-group">
                <label class="form-label">GPA</label>
                <input type="text" name="gpa" class="form-control" value="<?php echo htmlspecialchars($user['gpa']); ?>">
            </div>
            <div class="col-md-6 form-group">
                <label class="form-label">Program</label>
                <input type="text" name="program" class="form-control" value="<?php echo htmlspecialchars($user['program']); ?>" required>
            </div>
        </div>

        <div class="section-title">Profile & Documents</div>
        <div class="row text-center">
            <div class="col-md-4">
                <label class="form-label">Profile Picture</label><br>
                <img src="<?php echo display_image($user['profile_pic']); ?>" class="form-img"><br>
                <input type="file" name="profile_pic" accept="image/*">
            </div>

            <div class="col-md-4">
                <label class="form-label">Student ID Photo</label><br>
                <img src="<?php echo display_image($user['student_id_photo']); ?>" class="form-img"><br>
                <input type="file" name="student_id_photo" accept="image/*">
            </div>

            <div class="col-md-4">
                <label class="form-label">Document</label><br>
                <?php
                if(!empty($user['document_file'])){
                    $ext = strtolower(pathinfo($user['document_file'], PATHINFO_EXTENSION));
                    if(in_array($ext, ['jpg','jpeg','png'])){
                        echo '<img src="'.display_image($user['document_file']).'" class="form-img">';
                    } else {
                        echo '<a href="uploads/'.htmlspecialchars($user['document_file']).'" target="_blank" class="btn btn-primary btn-lg mb-2">View Document</a>';
                    }
                } else {
                    echo '<img src="uploads/default.png" class="form-img">';
                }
                ?>
                <br>
                <input type="file" name="document_file" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
            </div>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-success btn-lg">Update Student</button>
            <a href="list.php" class="btn btn-secondary btn-lg">Cancel</a>
        </div>
    </form>
</div>

</body>
</html>
