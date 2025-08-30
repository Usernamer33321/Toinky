<!DOCTYPE HTML>

<?php
	require 'conn.php';
?>
<html lang="eng">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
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
</style>
</head>
<body class="alert-warning">
	<nav class="navbar navbar-inverse">
		<div class="container-fluid">
			<div class="navbar-header">
				<a class="navbar-brand" href="index.php">SCHOLARSHIP TRACKER SYSTEM</a>

			</div>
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
	
	<h1>Welcome To Admin Page</h1>
	
	<div class="row">	
		<div class="col-md-4"></div>
		<div class="col-md-4 alert alert-info">
			<h4>Administrator Login</h4>
			<hr style="clear:both;"/>
			<form enctype="multipart/form-data" method="POST">
				<div class="form-group">
					<label>Username</label>
					<input type="text" id="username" class="form-control" />
				</div>
				<div class="form-group">
					<label>Password</label>
					<input type="password" id="password" class="form-control" />
				</div>
				<div id="loading"></div>
				<br />
				<div class="form-group">
					<button type="button" class="form-control btn btn-primary" id="login">
						<span class="glyphicon glyphicon-log-in"></span> Login
					</button>
				</div>
				<div class="form-group">
					<!-- Back Button -->
					</button>
				</div>
			</form>
		</div>
		<div class="col-md-4"></div>
	</div>	
	
	<footer class="navbar navbar-fixed-bottom navbar-inverse"></footer>
</body>	
<script src="js/jquery-3.1.1.js"></script>
<script src="js/bootstrap.js"></script>
<script src="js/script.js"></script>
</html>
