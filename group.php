<!DOCTYPE HTML>
<?php
require_once 'session.php';
require_once 'account_name.php';
require 'config.php';

// Handle member form submission
if (isset($_POST['save_member'])) {
    $mem_id = $_POST['member_id'];
    $club_id = $_POST['club_id'];
    $scholarship_type = $_POST['scholarship_type'];
    $start_date = $_POST['start_date'];

    // Calculate expiry date
    if ($scholarship_type === "Non-Ladderized" || $scholarship_type === "Baccalaureate") {
        $expiry_date = date('Y-m-d', strtotime($start_date . ' + 4 years'));
    } elseif ($scholarship_type === "Ladderized") {
        $expiry_date = date('Y-m-d', strtotime($start_date . ' + 5 years'));
    } else {
        $expiry_date = $start_date;
    }

    // Prevent duplicate in same club
    $check = $conn->query("SELECT 1 FROM `group` WHERE mem_id='$mem_id' AND club_id='$club_id'") or die(mysqli_error($conn));
    if ($check->num_rows == 0) {
        $insert = $conn->query("INSERT INTO `group` (mem_id, club_id, scholarship_type, start_date, expiry_date)
                                VALUES ('$mem_id','$club_id','$scholarship_type','$start_date','$expiry_date')") or die(mysqli_error($conn));
        header("Location: group.php?club_id=$club_id");
        exit();
    } else {
        echo "<script>alert('Member already added to this club.');</script>";
    }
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
.logo-row{display:flex;justify-content:center;align-items:center;flex-wrap:wrap;gap:20px;margin:20px auto;text-align:center}
.logo{max-height:60px;width:auto;margin:10px;animation:fadeIn 2s ease;transition:transform .3s ease,box-shadow .3s ease;cursor:pointer}
.logo:hover{transform:scale(1.1);box-shadow:0 8px 15px rgba(0,0,0,.3)}
h1{font-family:'Orbitron',sans-serif;font-size:3em;color:#4f4aff;text-shadow:0 0 8px rgba(79,74,255,.7);margin:20px 0;text-align:center}
#table td{vertical-align:middle;text-align:center;padding:10px 5px}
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
        <a href="#" class="dropdown-toggle" data-toggle="dropdown">Settings <span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li><a href="logout.php">Logout</a></li>
        </ul>
      </li>
    </ul>
  </div>
</nav>

<div class="logo-row">
  <a href="https://www.facebook.com/CEC1915EASTERNIANS"><img src="CECLogo.png" alt="CEC Logo" class="logo zoom-in" /></a>
  <a href="https://www.cebucity.gov.ph/"><img src="CEBUCitySeal.png" alt="Cebu City Seal" class="logo zoom-in" /></a>
  <a href="https://www.deped.gov.ph/"><img src="DepEDLogo.png" alt="DepED Logo" class="logo zoom-in" /></a>
  <a href="https://ched.gov.ph/"><img src="CHED.png" alt="CHED Logo" class="logo zoom-in" /></a>
  <a href="https://www.bagongpilipinastayo.com/"><img src="BagongPilipinas.png" alt="Bagong Pilipinas Logo" class="logo zoom-in" /></a>
</div>

<h1>Scholarship Page</h1>

<div class="container-fluid">
<ul class="nav nav-pills">
  <li><a href="home.php">Home</a></li>
  <li><a href="account.php">Account</a></li>
  <li><a href="list.php">Registered Students</a></li>
  <li><a href="member.php">Add Student</a></li>
  <li class="active"><a href="club.php">Scholarship</a></li>
</ul>
<br/>

<div class="col-md-12 well">
  <button type="button" class="btn btn-success" data-toggle="modal" data-target="#myModal">
    <span class="glyphicon glyphicon-plus"></span> Add new Student
  </button>
  <a class="btn btn-success" href="club.php"><span class="glyphicon glyphicon-hand-right"></span> Back</a>
  <br/><br/>

  <div class="alert alert-info">
    <?php
      $c_query = $conn->query("SELECT * FROM club WHERE club_id = '$_REQUEST[club_id]'") or die(mysqli_error($conn));
      $c_fetch = $c_query->fetch_assoc();
      $club = $c_fetch['club_id'];
    ?>
    <div class="alert alert-success"><?php echo $c_fetch['club_name']?> / MEMBER LIST</div>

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
          <th>Start Date</th>
          <th>Expiry Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php
      // Join to BOTH member and users, prefer member.* if present else users.*
      $query = $conn->query("
        SELECT
          g.group_id,
          g.club_id,
          g.mem_id,
          g.scholarship_type,
          g.start_date  AS g_start_date,
          g.expiry_date AS g_expiry_date,

          COALESCE(m.firstname, u.firstname)   AS firstname,
          COALESCE(m.middlename, u.middlename) AS middlename,
          COALESCE(m.lastname,  u.lastname)    AS lastname,
          COALESCE(m.id_number, u.id_number)   AS id_number,
          COALESCE(m.status,    u.status)      AS status,
          COALESCE(m.program,   u.program)     AS program,
          COALESCE(m.year,      u.year)        AS year,
          COALESCE(m.gpa,       u.gpa)         AS gpa,

          m.student_id_photo AS m_photo,       -- BLOB from member
          u.student_id_photo AS u_id_photo,    -- filename/path from users
          u.profile_pic      AS u_profile_pic  -- fallback path from users
        FROM `group` g
        LEFT JOIN member m ON g.mem_id = m.mem_id
        LEFT JOIN users  u ON g.mem_id = u.id
        WHERE g.club_id = '$club'
        ORDER BY g.group_id DESC
      ") or die(mysqli_error($conn));

      while ($row = $query->fetch_assoc()) {
          // Resolve photo display
          $imgHtml = '<img src="uploads/default.png" style="height:80px;width:80px;object-fit:cover;border-radius:5px;">';

          if (!empty($row['m_photo'])) {
              // member: BLOB
              $img_base64 = base64_encode($row['m_photo']);
              $imgHtml = '<img src="data:image/jpeg;base64,'.$img_base64.'" style="height:80px;width:80px;object-fit:cover;border-radius:5px;">';
          } else {
              // users: try student_id_photo, then profile_pic
              $path = '';
              if (!empty($row['u_id_photo'])) {
                  $path = $row['u_id_photo'];
              } elseif (!empty($row['u_profile_pic'])) {
                  $path = $row['u_profile_pic'];
              }

              if (!empty($path)) {
                  // If it's just a filename, prefix uploads/
                  if (!preg_match('#^(https?://|/|uploads/)#i', $path)) {
                      $path = 'uploads/' . $path;
                  }
                  $imgHtml = '<img src="'.$path.'" style="height:80px;width:80px;object-fit:cover;border-radius:5px;">';
              }
          }
      ?>
        <tr>
          <td><?php echo $imgHtml; ?></td>
          <td><?php echo htmlspecialchars($row['id_number']); ?></td>
          <td><?php echo htmlspecialchars($row['firstname']); ?></td>
          <td><?php echo htmlspecialchars($row['middlename']); ?></td>
          <td><?php echo htmlspecialchars($row['lastname']); ?></td>
          <td><?php echo htmlspecialchars($row['status']); ?></td>
          <td><?php echo htmlspecialchars($row['program']); ?></td>
          <td><?php echo htmlspecialchars($row['year']); ?></td>
          <td><?php echo htmlspecialchars($row['gpa']); ?></td>
          <td><?php echo htmlspecialchars($row['g_start_date']); ?></td>
          <td><?php echo htmlspecialchars($row['g_expiry_date']); ?></td>
          <td>
            <center>
              <a href="delete_group.php?group_id=<?php echo $row['group_id'] ?>&club_id=<?php echo $row['club_id'] ?>" class="btn btn-danger">
                <span class="glyphicon glyphicon-trash"></span> Remove
              </a>
            </center>
          </td>
        </tr>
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
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title" id="myModalLabel">Add Students</h4>
      </div>
      <div class="modal-body">
        <form method="POST">
          <div class="form-group">
            <label>Students</label>
            <select class="form-control" name="member_id" required>
              <option value="">Select a student</option>
              <?php
              // Show names from BOTH tables
              $g_query = $conn->query("
                SELECT mem_id AS id, firstname, middlename, lastname FROM member
                UNION
                SELECT id     AS id, firstname, middlename, lastname FROM users
                ORDER BY 2,3,4
              ") or die(mysqli_error($conn));

              while ($g_fetch = $g_query->fetch_assoc()) {
                  $full_name = $g_fetch['firstname'].' '.$g_fetch['middlename'].' '.$g_fetch['lastname'];
                  echo '<option value="'.$g_fetch['id'].'">'.htmlspecialchars($full_name).'</option>';
              }
              ?>
            </select>
            <input type="hidden" name="club_id" value="<?php echo $club; ?>">
          </div>

          <div class="form-group">
            <label>Scholarship Type</label>
            <select class="form-control" name="scholarship_type" required>
              <option value="">Select Type</option>
              <option value="Non-Ladderized">Non-Ladderized</option>
              <option value="Ladderized">Ladderized</option>
              <option value="Baccalaureate">Baccalaureate</option>
            </select>
          </div>

          <div class="form-group">
            <label>Start Date</label>
            <input type="date" class="form-control" name="start_date" required>
          </div>

          <div class="form-group">
            <label>Expiry Date</label>
            <input type="date" class="form-control" name="expiry_date" readonly>
          </div>

          <div class="modal-footer">
            <button type="submit" name="save_member" class="btn btn-primary"><span class="glyphicon glyphicon-save"></span> Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<footer class="navbar navbar-fixed-bottom navbar-inverse"></footer>

<script src="js/jquery-3.1.1.js"></script>
<script src="js/bootstrap.js"></script>
<script src="js/jquery.dataTables.min.js"></script>
<script>
$(function(){
  $('#table').DataTable();

  // Auto-calc expiry in modal
  $('#myModal').on('show.bs.modal', function(){
    const scholarshipSelect = $(this).find('select[name="scholarship_type"]');
    const startInput = $(this).find('input[name="start_date"]')[0];
    const expiryInput = $(this).find('input[name="expiry_date"]')[0];

    function calculateExpiryDate(){
      const type = scholarshipSelect.val();
      if(!startInput.value) return;
      let years = 0;
      if(type === "Non-Ladderized" || type === "Baccalaureate") years = 4;
      else if(type === "Ladderized") years = 5;
      const d = new Date(startInput.value);
      d.setFullYear(d.getFullYear() + years);
      expiryInput.value = d.toISOString().split('T')[0];
    }

    scholarshipSelect.on('change', calculateExpiryDate);
    startInput.addEventListener('change', calculateExpiryDate);
  });
});
</script>
</body>
</html>
