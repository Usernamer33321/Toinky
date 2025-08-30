<!DOCTYPE HTML>
<?php
	require_once 'session.php';
	require_once 'account_name.php';
	    // Handle member form submission
    if(isset($_POST['save_member'])) {

        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];
        $id_number = $_POST['id_number'];
        $status = $_POST['status'];
        $program = $_POST['program'];
        $year = $_POST['year'];
        $gpa = $_POST['gpa'];

        $photo_name = '';
        if(isset($_FILES['student_id_photo']) && $_FILES['student_id_photo']['error'] == 0){
            $photo_name = time().'_'.$_FILES['student_id_photo']['name'];
            move_uploaded_file($_FILES['student_id_photo']['tmp_name'], 'uploads/'.$photo_name);
        }

        $conn->query("INSERT INTO member (firstname, lastname, id_number, status, program, year, gpa, student_id_photo) VALUES ('$firstname', '$lastname', '$id_number', '$status', '$program', '$year', '$gpa', '$photo_name')") or die(mysqli_error($conn));

        echo "<script>window.location='member.php';</script>";
    }
	
	// Inside PHP at the top before HTML
if(isset($_POST['save_member'])) {

    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $id_number = $_POST['id_number'];
    $status = $_POST['status'];
    $program = $_POST['program'];
    $year = $_POST['year'];
    $gpa = $_POST['gpa'];
    $scholarship_type = $_POST['scholarship_type'];

    $photo_name = '';
    if(isset($_FILES['student_id_photo']) && $_FILES['student_id_photo']['error'] == 0){
        $photo_name = time().'_'.$_FILES['student_id_photo']['name'];
        move_uploaded_file($_FILES['student_id_photo']['tmp_name'], 'uploads/'.$photo_name);
    }

    $start_date = date('Y-m-d'); // Today's date

    // Calculate expiry date based on scholarship type
    if($scholarship_type == 'Baccalaureate') {
        $expiry_date = date('Y-m-d', strtotime('+4 years'));
    } elseif($scholarship_type == 'Ladderized') {
        $expiry_date = date('Y-m-d', strtotime('+5 years'));
    } else { // Non-Ladderized
        $expiry_date = date('Y-m-d', strtotime('+2 years'));
    }

    $conn->query("INSERT INTO member (firstname, lastname, id_number, status, program, year, gpa, student_id_photo, scholarship_type, start_date, expiry_date) 
    VALUES ('$firstname', '$lastname', '$id_number', '$status', '$program', '$year', '$gpa', '$photo_name', '$scholarship_type', '$start_date', '$expiry_date')") or die(mysqli_error($conn));

    echo "<script>window.location='member.php';</script>";
}

?>
<html lang = "eng">
	<head>
		<meta charset =  "UTF-8">
		<link rel = "stylesheet" type = "text/css" href = "css/bootstrap.css" />
		<link rel = "stylesheet" type = "text/css" href = "css/jquery.dataTables.css" />
		<meta name = "viewport" content = "width=device-width, initial-scale=1" />
		<title>Scholarship Tracker System</title>
	<style>
.logo-row {
    display: flex;
    justify-content: center; /* center horizontally */
    align-items: center;     /* center vertically if needed */
    flex-wrap: wrap;         /* makes it responsive on smaller screens */
    gap: 20px;               /* space between logos */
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
  box-shadow: 0 8px 15px rgba(0, 0, 0, 0.3);
}
h1 {
    font-family: 'Orbitron', sans-serif;
    font-size: 3em;
    color: #4f4aff;
    text-shadow: 0 0 8px rgba(79, 74, 255, 0.7);
    margin: 20px 0;      /* adds spacing above and below */
    text-align: center;   /* centers the text */
}
</style>
	</head>
<body class = "alert-warning">
	<nav class  = "navbar navbar-inverse">
		<div class = "container-fluid">
			<div class = "navbar-header">
				<a href="home.php" class="navbar-brand">SCHOLARSHIP TRACKER SYSTEM</a>
			</div>
				<ul class="nav navbar-nav navbar-right">
					<li><a><span class = "glyphicon glyphicon-user"></span> <?php echo $acc_name?></a></li>
					<li class="dropdown">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Settings <span class="caret"></span></a>
						<ul class="dropdown-menu">
						<li><a href="logout.php">Logout</a></li>
						</ul>
					</li>
				</ul>
		</div>
	</nav>

	<div class="logo-row">
  <!-- CEC Logo links to home.php -->
  <a href="https://www.facebook.com/CEC1915EASTERNIANS">
    <img src="CECLogo.png" alt="CEC Logo" class="logo zoom-in" />
  </a>

  <!-- Cebu City Seal links to students.php -->
  <a href="https://www.cebucity.gov.ph/">
    <img src="CEBUCitySeal.png" alt="Cebu City Seal" class="logo zoom-in" />
  </a>

  <!-- DepED Logo links to applicants.php -->
  <a href="https://www.deped.gov.ph/">
    <img src="DepEDLogo.png" alt="DepED Logo" class="logo zoom-in" />
  </a>

  <!-- CHED Logo links to scholars.php -->
  <a href="https://ched.gov.ph/">
    <img src="CHED.png" alt="CHED Logo" class="logo zoom-in" />
  </a>

  <!-- Bagong Pilipinas Logo links to reports.php -->
  <a href="https://www.bagongpilipinastayo.com/">
    <img src="BagongPilipinas.png" alt="Bagong Pilipinas Logo" class="logo zoom-in" />
  </a>
</div>
	<h1>Scholarship Page</h1>
	<div class = "container-fluid">
		<ul class="nav nav-pills">
			<li><a href="home.php">Home</a></li>
			<li><a href="account.php">Account</a></li>
			<li><a href="list.php">Registered Students</a></li>
			<li><a href="member.php">Add Student</a></li>
			<li class="active"><a href="club.php">Scholarship</a></li>
		</ul>
		<br />
		<div class = "col-md-12 well">
			<button type = "button" class = "btn btn-success"  data-toggle="modal" data-target="#myModal"><span class = "glyphicon glyphicon-plus"></span> Add new Scholarship Type</button>
			<br/>
			<br/>
			<div class = "alert alert-info">
				<table id = "table" class = "table-bordered">
					<thead>
						<tr>
							<th>Scholarship Type</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						<?php
							$query = $conn->query("SELECT * FROM `club`") or die(mysqli_error());
							while($f_query = $query->fetch_array()){
						?>
						<tr>
							<td><?php echo $f_query['club_name']?></td>
							<td><center><a href = "group.php?club_id=<?php echo $f_query['club_id']?>" class = "btn btn-info"><span class = "glyphicon glyphicon-eye-open"></span>  Member List</a> | <a href = "club_edit.php?club_id=<?php echo $f_query['club_id']?>" class = "btn btn-warning"><span class = "glyphicon glyphicon-edit"></span>  Update</a> | <a  href = "delete_club.php?club_id=<?php echo $f_query['club_id']?>" class = "btn btn-danger"><span class = "glyphicon glyphicon-trash"></span> Delete</a></center></td>
						</tr>
						<?php
							}
						?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
	<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title" id="myModalLabel">Scholarship Registration</h4>
			</div>
			<div class="modal-body">
				<form method = "POST" enctype = "multipart/form-data">
					<div class = "form-group">
						<label>Scholarship Type</label>
						<input type = "text" class = "form-control" id = "club"/>
					</div>
					<div id = "loading">
						
					</div>
			</div>
			<div class="modal-footer">
				<button type="button" id= "save_club" class="btn btn-primary"><span class = "glyphicon glyphicon-save"></span> Save</button>
			</div>
				</form>
		</div>
	</div>
	</div>
	<footer class = "navbar navbar-fixed-bottom navbar-inverse">
	</footer>
</body>	
<script src = "js/jquery-3.1.1.js"></script>
<script src = "js/bootstrap.js"></script>
<script src = "js/script.js"></script>
<script src = "js/jquery.dataTables.min.js"></script>
<script type = "text/javascript">
	$(document).ready(function(){
		$('#table').DataTable();
	})
</script>
</html>