<!DOCTYPE HTML>
<?php  
    require_once 'session.php';  
    require_once 'account_name.php';  

    // Handle member form submission
    if(isset($_POST['save_member'])) {

        $firstname = $_POST['firstname'];
        $middlename = $_POST['middlename'];
        $lastname = $_POST['lastname'];
        $id_number = $_POST['id_number'];
        $status = $_POST['status'];
        $program = $_POST['program'];
        $year = $_POST['year'];
        $gpa = $_POST['gpa'];

        $photo_data = null;
        if(isset($_FILES['student_id_photo']) && $_FILES['student_id_photo']['error'] == 0){
            $photo_data = file_get_contents($_FILES['student_id_photo']['tmp_name']);
        }

        $stmt = $conn->prepare("INSERT INTO member 
            (firstname, middlename, lastname, id_number, status, program, year, gpa, student_id_photo) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("ssssssids", 
            $firstname, 
            $middlename, 
            $lastname, 
            $id_number, 
            $status, 
            $program, 
            $year, 
            $gpa, 
            $photo_data
        );
        $stmt->execute();

        echo "<script>window.location='member.php';</script>";
    }  
?>  

<html lang="eng">  
<head>  
    <meta charset="UTF-8">  
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />  
    <link rel="stylesheet" type="text/css" href="css/jquery.dataTables.css" />  
    <meta name="viewport" content="width=device-width, initial-scale=1" />  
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

        #table td { vertical-align: middle; text-align: center; padding: 10px 5px; }  
    </style>  
</head>  
<body class="alert-warning">  

<nav class="navbar navbar-inverse">  
    <div class="container-fluid">  
        <div class="navbar-header">  
            <a href="home.php" class="navbar-brand">SCHOLARSHIP TRACKER SYSTEM</a>  
        </div>  
        <ul class="nav navbar-nav navbar-right">  
            <li><a><span class="glyphicon glyphicon-user"></span> <?php echo $acc_name?></a></li>  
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
	<h1>Add Student Page</h1>

<div class="container-fluid">  
<ul class="nav nav-pills">  
    <li><a href="home.php">Home</a></li>  
    <li><a href="account.php">Account</a></li>
    <li><a href="list.php">Registered Students</a></li> 			
    <li class="active"><a href="member.php">Add Student</a></li>	
    <li><a href="club.php">Scholarship</a></li>  
</ul>  
 
    <br />  

    <div class="col-md-12 well">  
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#myModal">  
            <span class="glyphicon glyphicon-plus"></span> Add new Student  
        </button>  
        <br/><br/>  

        <div class="alert alert-info">  
            <table id="table" class="table-bordered table table-striped">  
                <thead>  
                    <tr>  
                        <th>Photo</th>  
                        <th>ID Number</th>  
                        <th>Firstname</th>  
                        <th>Middlename</th>  
                        <th>Lastname</th>  
                        <th>Status</th>  
                        <th>Program</th>  
                        <th>Year</th>  
                        <th>GPA</th>  
                        <th>Action</th>  
                    </tr>  
                </thead>  
                <tbody>  
                <?php  
                $query = $conn->query("SELECT * FROM member") or die(mysqli_error($conn));  
                while($f_query = $query->fetch_assoc()){  
                ?>  
                <tr style="cursor:pointer;" data-toggle="modal" data-target="#studentModal<?php echo $f_query['mem_id']; ?>">  
                    <td>  
                        <?php  
                        if(!empty($f_query['student_id_photo'])) {  
                            $img_base64 = base64_encode($f_query['student_id_photo']);  
                            echo '<img src="data:image/jpeg;base64,'.$img_base64.'" style="height:120px; width:120px; object-fit:cover; border-radius:5px; box-shadow:0 2px 5px rgba(0,0,0,0.3);">';  
                        } else {  
                            echo '<img src="uploads/default.png" style="height:120px; width:120px; object-fit:cover; border-radius:5px;">';  
                        }  
                        ?>  
                    </td>  
                    <td><?php echo $f_query['id_number']?></td>  
                    <td><?php echo $f_query['firstname']?></td>  
                    <td><?php echo $f_query['middlename']?></td>  
                    <td><?php echo $f_query['lastname']?></td>  
                    <td><?php echo $f_query['status']?></td>  
                    <td><?php echo $f_query['program']?></td>  
                    <td><?php echo $f_query['year']?></td>  
                    <td><?php echo $f_query['gpa']?></td>  
                    <td>  
                        <center>  
                            <a href="member_edit.php?mem_id=<?php echo $f_query['mem_id']?>" class="btn btn-warning"><span class="glyphicon glyphicon-edit"></span> Update</a> |   
                            <a href="delete_member.php?mem_id=<?php echo $f_query['mem_id']?>" class="btn btn-danger"><span class="glyphicon glyphicon-trash"></span> Delete</a>  
                        </center>  
                    </td>  
                </tr>  

                <!-- Student Info Modal -->  
                <div class="modal fade" id="studentModal<?php echo $f_query['mem_id']; ?>" tabindex="-1" role="dialog" aria-labelledby="studentModalLabel<?php echo $f_query['mem_id']; ?>">  
                    <div class="modal-dialog modal-dialog-centered" role="document">  
                        <div class="modal-content">  
                            <div class="modal-header">  
                                <h4 class="modal-title" id="studentModalLabel<?php echo $f_query['mem_id']; ?>">  
                                    <?php echo $f_query['firstname'].' '.$f_query['middlename'].' '.$f_query['lastname']; ?>'s Profile  
                                </h4>  
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">  
                                    <span aria-hidden="true">&times;</span>  
                                </button>  
                            </div>  
                            <div class="modal-body text-center">  
                                <?php  
                                if(!empty($f_query['student_id_photo'])) {  
                                    $img_base64 = base64_encode($f_query['student_id_photo']);  
                                    echo '<img src="data:image/jpeg;base64,'.$img_base64.'" style="max-width:150px; height:auto; border-radius:5px; margin-bottom:15px;">';  
                                } else {  
                                    echo '<p>No Photo</p>';  
                                }  
                                ?>  
                                <p><strong>ID Number:</strong> <?php echo $f_query['id_number']; ?></p>  
                                <p><strong>Status:</strong> <?php echo $f_query['status']; ?></p>  
                                <p><strong>Program:</strong> <?php echo $f_query['program']; ?></p>  
                                <p><strong>Year:</strong> <?php echo $f_query['year']; ?></p>  
                                <p><strong>GPA:</strong> <?php echo $f_query['gpa']; ?></p>  
                            </div>  
                            <div class="modal-footer">  
                                <a href="member_edit.php?mem_id=<?php echo $f_query['mem_id']?>" class="btn btn-warning"><span class="glyphicon glyphicon-edit"></span> Update</a>  
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>  
                            </div>  
                        </div>  
                    </div>  
                </div>  
                <?php } ?>  
                </tbody>  
            </table>  
        </div>  
    </div>  
</div>  

<!-- Add Member Modal -->  
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">  
    <div class="modal-dialog" role="document">  
        <div class="modal-content">  
            <div class="modal-header">  
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">  
                    <span aria-hidden="true">&times;</span>  
                </button>  
                <h4 class="modal-title" id="myModalLabel">Registration</h4>  
            </div>  
            <div class="modal-body">  
                <form method="POST" enctype="multipart/form-data">  
                    <div class="form-group">  
                        <label>Firstname</label>  
                        <input type="text" class="form-control" name="firstname" required/>  
                    </div>  
                    <div class="form-group">  
                        <label>Middlename</label>  
                        <input type="text" class="form-control" name="middlename" required/>  
                    </div>  
                    <div class="form-group">  
                        <label>Lastname</label>  
                        <input type="text" class="form-control" name="lastname" required/>  
                    </div>  
                    <div class="form-group">  
                        <label>ID Number</label>  
                        <input type="text" class="form-control" name="id_number" required/>  
                    </div>  
                    <div class="form-group">  
                        <label>Status</label>  
                        <select class="form-control" name="status" required>  
                            <option value="">Select status</option>  
                            <option value="Active">Active</option>  
                            <option value="Inactive">Pending</option>  
                        </select>  
                    </div>  
                    <div class="form-group">  
                        <label>Program</label>  
                        <select class="form-control" name="program" required>  
                            <option value="BSIT">BS Information Technology (BSIT)</option>  
                            <option value="BEED">Bachelor of Elementary Education (BEED)</option>  
                            <option value="BSED">Bachelor of Secondary Education (BSED)</option>  
                            <option value="BSHM">BS Hospitality Management (BSHM)</option>  
                            <option value="BSTM">BS Tourism Management (BSTM)</option>  
                            <option value="BSCRIM">BS Criminology (BSCRIM)</option>  
                        </select>  
                    </div>  
                    <div class="form-group">  
                        <label>Year Level</label>  
                        <select class="form-control" name="year" required>  
                            <option value="">Select Year Level</option>  
                            <option value="1">1st Year</option>  
                            <option value="2">2nd Year</option>  
                            <option value="3">3rd Year</option>  
                            <option value="4">4th Year</option>  
                        </select>  
                    </div>  
                    <div class="form-group">  
                        <label>GPA</label>  
                        <input type="text" class="form-control" name="gpa" required/>  
                    </div>  
                    <div class="form-group">  
                        <label>Student ID Photo</label>  
                        <input type="file" class="form-control" name="student_id_photo" accept="image/*"/>  
                    </div>  
                    <div class="modal-footer">  
                        <button type="submit" name="save_member" class="btn btn-primary">  
                            <span class="glyphicon glyphicon-save"></span> Save  
                        </button>  
                    </div>  
                </form>  
            </div>  
        </div>  
    </div>  
</div>  

<footer class="navbar navbar-fixed-bottom navbar-inverse"> </footer>  

<script src="js/jquery-3.1.1.js"></script>  
<script src="js/bootstrap.js"></script>  
<script src="js/jquery.dataTables.min.js"></script>  
<script type="text/javascript">  
    $(document).ready(function(){  
        $('#table').DataTable();  
    })  
</script>  

</body>  
</html>
