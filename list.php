<?php
require_once 'session.php';
require_once 'account_name.php';
require 'config.php';
?>
<!DOCTYPE HTML>
<html lang="eng">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
<link rel="stylesheet" type="text/css" href="css/jquery.dataTables.css" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Registered Students | Scholarship Tracker System</title>
<style>
/* Logo Row */
.logo-row {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    margin: 20px auto;
    text-align: center;
}
.logo {
    max-height: 60px;
    width: auto;
    margin: 10px;
    animation: fadeIn 2s ease;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}
.logo:hover {
    transform: scale(1.1);
    box-shadow: 0 8px 15px rgba(0,0,0,0.3);
}

/* Heading */
h1 {
    font-family: 'Orbitron', sans-serif;
    font-size: 3em;
    color: #4f4aff;
    text-shadow: 0 0 8px rgba(79, 74, 255, 0.7);
    margin: 20px 0;
    text-align: center;
}

/* Table styling */
.table-responsive { overflow-x: auto; margin-bottom: 20px; }
.table img.table-img { width: 100px; height: 100px; object-fit: cover; border-radius: 5px; display: block; margin: auto; }
.table td, .table th { vertical-align: middle; text-align: center; white-space: nowrap; }

/* Row hover */
.studentRow { cursor: pointer; }
.studentRow:hover { background: #f0f8ff; }

/* Modal images */
.student-photo { width: 120px; height: 120px; object-fit: cover; border-radius: 5px; margin: 0 auto; }
.document-photo { width: 100%; max-width: 600px; height: auto; border-radius: 5px; display: block; margin-bottom: 10px; }
</style>
</head>
<body class="alert-warning">

<!-- Navbar -->
<nav class="navbar navbar-inverse">
  <div class="container-fluid">
    <div class="navbar-header">
      <a href="home.php" class="navbar-brand">SCHOLARSHIP TRACKER SYSTEM</a>
    </div>
    <ul class="nav navbar-nav navbar-right">
      <li><a><span class="glyphicon glyphicon-user"></span> <?php echo $acc_name?></a></li>
      <li class="dropdown">
        <a href="#" class="dropdown-toggle" data-toggle="dropdown">Settings <span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li><a href="logout.php">Logout</a></li>
        </ul>
      </li>
    </ul>
  </div>
</nav>

<!-- Logo Row -->
<div class="logo-row">
    <a href="https://www.facebook.com/CEC1915EASTERNIANS"><img src="CECLogo.png" alt="CEC Logo" class="logo"/></a>
    <a href="https://www.cebucity.gov.ph/"><img src="CEBUCitySeal.png" alt="Cebu City Seal" class="logo"/></a>
    <a href="https://www.deped.gov.ph/"><img src="DepEDLogo.png" alt="DepED Logo" class="logo"/></a>
    <a href="https://ched.gov.ph/"><img src="CHED.png" alt="CHED Logo" class="logo"/></a>
    <a href="https://www.bagongpilipinastayo.com/"><img src="BagongPilipinas.png" alt="Bagong Pilipinas Logo" class="logo"/></a>
</div>

<!-- Page Heading -->
<h1>Registered Students</h1>

<!-- Pills Navigation -->
<div class="container-fluid">
<ul class="nav nav-pills">
    <li><a href="home.php">Home</a></li>
    <li><a href="account.php">Account</a></li>
    <li class="active"><a href="list.php">Registered Students</a></li>
    <li><a href="member.php">Add Student</a></li>
    <li><a href="club.php">Scholarship</a></li>
</ul>
<br/>

<div class="col-md-12 well">  
<div class = "alert alert-info">
  <div class="table-responsive">
      <table id="table" class="table-bordered table table-striped">
          <thead>
              <tr>
                  <th>ID</th>
                  <th>ID Number</th>
                  <th>Student Photo</th>
                  <th>Firstname</th>
                  <th>Middlename</th>
                  <th>Lastname</th>
                  <th>Status</th>
                  <th>Email</th>
                  <th>Username</th>
                  <th>Year</th>
                  <th>GPA</th>
                  <th>Program</th>
                  <th>Profile Picture</th>
                  <th>Document</th>
                  <th>Created At</th>
                  <th>Action</th>
              </tr>
          </thead>
          <tbody>
          <?php
          $query = $conn->query("SELECT * FROM users") or die(mysqli_error($conn));
          while($user = $query->fetch_assoc()){
              $student_id_photo = !empty($user['student_id_photo']) ? 'uploads/'.$user['student_id_photo'] : 'uploads/default.png';
              $profile_pic = !empty($user['profile_pic']) ? 'uploads/'.$user['profile_pic'] : 'uploads/default.png';
              $document_file = !empty($user['document_file']) ? 'uploads/'.$user['document_file'] : null;
          ?>
              <tr class="studentRow" data-user='<?php echo json_encode($user); ?>'>
                  <td><?= $user['id'] ?></td>
                  <td><?= htmlspecialchars($user['id_number']) ?></td>
                  <td><img src="<?= $student_id_photo ?>" class="table-img"></td>
                  <td><?= htmlspecialchars($user['firstname']) ?></td>
                  <td><?= htmlspecialchars($user['middlename']) ?></td>
                  <td><?= htmlspecialchars($user['lastname']) ?></td>
                  <td><?= htmlspecialchars($user['status']) ?></td>
                  <td><?= htmlspecialchars($user['email']) ?></td>
                  <td><?= htmlspecialchars($user['username']) ?></td>
                  <td><?= htmlspecialchars($user['year']) ?></td>
                  <td><?= htmlspecialchars($user['gpa']) ?></td>
                  <td><?= htmlspecialchars($user['program']) ?></td>
                  <td><img src="<?= $profile_pic ?>" class="table-img"></td>
                  <td>
                      <?php
                      if($document_file){
                          $ext = pathinfo($document_file, PATHINFO_EXTENSION);
                          if(in_array(strtolower($ext), ['jpg','jpeg','png'])){
                              echo '<img src="'.$document_file.'" class="table-img">';
                          } else {
                              echo '<a href="'.$document_file.'" target="_blank" class="btn btn-primary btn-sm">View Doc</a>';
                          }
                      } else {
                          echo "<span>No Document</span>";
                      }
                      ?>
                  </td>
                  <td><?= htmlspecialchars($user['created_at']) ?></td>
                  <td>
                      <a href="list_edit.php?id=<?= $user['id'] ?>" class="btn btn-warning btn-sm">Update</a>
                      <a href="delete_user.php?id=<?= $user['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this user?');">Delete</a>
                  </td>
              </tr>
          <?php } ?>
          </tbody>
      </table>
  </div>
</div>

<!-- Student Info Modal -->
<div class="modal fade" id="studentModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header bg-primary text-white">
            <h4 class="modal-title"><i class="glyphicon glyphicon-education"></i> Student Information</h4>
            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
            <div class="row">
                
                <!-- Left Column: Student Details -->
                <div class="col-md-6">
                    <h5 class="text-primary"><i class="glyphicon glyphicon-user"></i> Personal Information</h5>
                    <table class="table table-sm table-borderless">
                        <tr><th>Firstname:</th><td id="m_firstname"></td></tr>
                        <tr><th>Middlename:</th><td id="m_middlename"></td></tr>
                        <tr><th>Lastname:</th><td id="m_lastname"></td></tr>
                        <tr><th>ID Number:</th><td id="m_id_number"></td></tr>
                        <tr><th>Status:</th><td id="m_status"></td></tr>
                        <tr><th>Email:</th><td id="m_email"></td></tr>
                        <tr><th>Username:</th><td id="m_username"></td></tr>
                    </table>

                    <h5 class="text-primary"><i class="glyphicon glyphicon-education"></i> Academic Information</h5>
                    <table class="table table-sm table-borderless">
                        <tr><th>Year:</th><td id="m_year"></td></tr>
                        <tr><th>GPA:</th><td id="m_gpa"></td></tr>
                        <tr><th>Program:</th><td id="m_program"></td></tr>
                    </table>
                </div>

                <!-- Right Column: Images -->
                <div class="col-md-6 text-center">
                    <div class="card p-2 mb-3">
                        <h5 class="text-secondary">Profile Picture</h5>
                        <img id="m_profile_pic" class="student-photo border shadow-sm" src="uploads/default.png">
                    </div>

                    <div class="card p-2 mb-3">
                        <h5 class="text-secondary">Student ID Photo</h5>
                        <img id="m_student_id_photo" class="student-photo border shadow-sm" src="uploads/default.png">
                    </div>

                    <div class="card p-2">
                        <h5 class="text-secondary">Document</h5>
                        <div id="m_document_file"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
    </div>
  </div>
</div>

<script src="js/jquery-3.1.1.js"></script>
<script src="js/bootstrap.js"></script>
<script src="js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function(){
    $('#table').DataTable();

    $("#table").on("click", ".studentRow", function(e){
        if($(e.target).closest("a, button").length) return;

        let user = $(this).data("user");

        let profile_pic = user.profile_pic ? 'uploads/' + user.profile_pic : 'uploads/default.png';
        let student_id_photo = user.student_id_photo ? 'uploads/' + user.student_id_photo : 'uploads/default.png';
        let document_file = user.document_file ? 'uploads/' + user.document_file : null;

        $("#m_firstname").text(user.firstname);
        $("#m_middlename").text(user.middlename);
        $("#m_lastname").text(user.lastname);
        $("#m_id_number").text(user.id_number);
        $("#m_status").text(user.status);
        $("#m_email").text(user.email);
        $("#m_username").text(user.username);
        $("#m_year").text(user.year);
        $("#m_gpa").text(user.gpa);
        $("#m_program").text(user.program);

        $("#m_profile_pic").attr("src", profile_pic);
        $("#m_student_id_photo").attr("src", student_id_photo);

        if(document_file){
            let ext = document_file.split('.').pop().toLowerCase();
            if(['jpg','jpeg','png'].includes(ext)){
                $("#m_document_file").html('<img src="'+document_file+'" class="document-photo">');
            } else {
                $("#m_document_file").html('<a href="'+document_file+'" target="_blank" class="btn btn-primary btn-lg">View Document</a>');
            }
        } else {
            $("#m_document_file").html("<span>No Document</span>");
        }

        $("#studentModal").modal("show");
    });
});
</script>
</body>
</html>
