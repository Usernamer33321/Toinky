<!DOCTYPE HTML>
<?php
    require_once 'session.php';
    require_once 'account_name.php';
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
            margin: 20px 0;
            text-align: center;
            animation: fadeIn 2s ease;
        }

        .well img {
            display: block;
            margin: 0 auto;
            max-width: 300px;
            animation: fadeInUp 1.5s ease;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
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
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        Settings <span class="caret"></span>
                    </a>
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

    <h1>Scholarship Tracker System</h1>

    <div class="container-fluid">
        <ul class="nav nav-pills">
            <li class="active"><a href="index.php">Main Page</a></li>
            <li><a href="account.php">Account</a></li>
			<li><a href="list.php">Registered Students</a></li> 
            <li><a href="member.php">Add Student</a></li>
            <li><a href="club.php">Scholarship</a></li>
        </ul>
        <br />
        <div class="col-md-12 well text-center">
            <img src="graduation.jpg" alt="System Logo"/>
        </div>
    </div>

    <footer class="navbar navbar-fixed-bottom navbar-inverse">
        </label>
    </footer>
</body>
<script src="js/jquery-3.1.1.js"></script>
<script src="js/bootstrap.js"></script>
<script src="js/script.js"></script>
</html>
