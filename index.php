<?php
// main_page.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Scholarship Tracker System - Cebu Eastern College</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    /* Global Styles */
    body {
      margin: 0;
      font-family: "Segoe UI", Arial, sans-serif;
      background: linear-gradient(135deg, #f0f4ff, #ffffff);
      color: #333;
    }

    /* Header */
    header {
      background: #003366;
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    header nav a {
      margin: 0 12px;
      text-decoration: none;
      color: #f0f0f0;
      font-weight: 500;
      transition: color 0.3s;
    }
    header nav a:hover {
      color: #ffcc00;
    }
    .btn-red {
      background: #cc0000;
      color: #fff;
      padding: 8px 16px;
      border-radius: 5px;
      text-decoration: none;
      margin-left: 10px;
      transition: background 0.3s;
    }
    .btn-red:hover {
      background: #a80000;
    }
    .btn-blue {
      background: #ffcc00;
      color: #003366;
      padding: 8px 16px;
      border-radius: 5px;
      text-decoration: none;
      margin-left: 10px;
      font-weight: bold;
      transition: background 0.3s;
    }
    .btn-blue:hover {
      background: #e6b800;
    }

    /* Hero Section */
    .hero {
      text-align: center;
      padding: 50px 20px;
      background: linear-gradient(rgba(0, 51, 102, 0.7), rgba(0, 51, 102, 0.7)), url('graduation.jpg') center/cover no-repeat;
      color: white;
    }
    .hero h1 {
      font-size: 2.5rem;
      margin-top: 20px;
    }

    /* Content Section */
    .content {
      padding: 50px 20px;
      max-width: 1000px;
      margin: auto;
    }
    .content h2 {
      color: #003366;
      margin-top: 40px;
      border-left: 5px solid #ffcc00;
      padding-left: 10px;
    }
    .content p {
      line-height: 1.6;
    }
    ul {
      background: #f8faff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    ul li {
      margin-bottom: 10px;
    }

    /* Map */
    section iframe {
      width: 100%;
      height: 350px;
      border: 0;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    /* Footer */
    footer {
      background: #002244;
      color: #ddd;
      padding: 40px;
    }
    footer .footer-flex {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
    }
    footer p, footer a {
      color: #ccc;
      font-size: 14px;
      margin: 5px 0;
      text-decoration: none;
    }
    footer a:hover {
      color: #ffcc00;
    }
    .social a {
      margin-right: 12px;
      font-size: 16px;
    }
    footer p:last-child {
      text-align: center;
      margin-top: 20px;
      width: 100%;
      color: #fff;
    }
	/* Content Background & Colors */
.content {
  background: linear-gradient(135deg, #f0f4ff, #e6f7ff);
  border-radius: 12px;
  padding: 40px;
  margin: 40px auto;
  box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
}

.content h1 {
  color: #004080;
  text-align: center;
  font-size: 32px;
}

.content h2 {
  color: #006699;
  margin-top: 30px;
}

.content ul li {
  background: #ffffffcc;
  padding: 10px;
  margin: 8px 0;
  border-radius: 8px;
  transition: transform 0.3s ease, background 0.3s ease;
}

.content ul li:hover {
  background: #cceeff;
  transform: translateX(5px);
}

/* Animations */
.fade-in {
  opacity: 0;
  animation: fadeIn 1.5s ease-in forwards;
}

.slide-in {
  opacity: 0;
  transform: translateY(20px);
  animation: slideIn 1.5s ease-out forwards;
}

@keyframes fadeIn {
  to { opacity: 1; }
}

@keyframes slideIn {
  to { opacity: 1; transform: translateY(0); }
}
	.logo-row {
  display: inline-block; /* let content size itself */
  text-align: center;    /* center images inside */
  margin: 20px auto;     /* center the whole div horizontally */
}

.logo {
  max-height: 60px;
  width: auto;
  margin: 10px;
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
<body>

  <!-- Header -->
  <header>
    <nav>
      <a href="about.php">About</a>
      <a href="admissions.php">Admissions</a>
      <a href="programs.php">Programs</a>
      <a href="student_life.php">Student Life</a>
	  <a href="register.php">Register</a>
    </nav>
    <div>
      <a href="ask_us.php" class="btn-red">Ask Us</a>
      <a href="admin_page.php" class="btn-blue">Admin 🔒</a>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero">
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


  </div>
    <h1>Scholarship Tracker System</h1>
    <p>Efficient. Modern. Accessible.</p>
  </section>

 <!-- Content -->
<section class="content">
  <h1 class="fade-in">Scholarship Tracker System</h1>

  <p class="slide-in">
    The <b>Scholarship Tracker System</b> is a web-based platform developed for 
    <b>Cebu Eastern College</b> to streamline and improve the management of scholarship 
    applications and scholar monitoring. The system addresses the limitations of 
    manual processes by centralizing records, reducing errors, and ensuring that only 
    qualified students are granted scholarship privileges.
  </p>

  <h2 class="fade-in">About the System</h2>
  <p class="slide-in">
    Many institutions still rely on manual tracking of scholars, which leads to 
    inconsistencies, delays, and difficulty in maintaining accurate records. 
    The Scholarship Tracker System was designed to solve these problems by 
    providing a secure, user-friendly, and efficient way of handling the entire 
    scholarship process — from application, evaluation, and approval, up to 
    monitoring active scholars.
  </p>

  <h2 class="fade-in">Core Features</h2>
  <ul class="slide-in">
    <li><b>Applicant Registration:</b> Staff can encode and update student information easily.</li>
    <li><b>Application Approval:</b> Administrators can review, approve, or reject applicants 
        and instantly update their scholar status.</li>
    <li><b>Scholar Dashboard:</b> Approved (official) scholars gain access to the dashboard 
        showing the complete list of active scholars.</li>
    <li><b>Printable Reports:</b> The system generates scholar lists for official documentation.</li>
    <li><b>Real-Time Updates:</b> Records are synchronized across users for accuracy and transparency.</li>
  </ul>

  <h2 class="fade-in">System Users</h2>
  <ul class="slide-in">
    <li><b>Administrators:</b> Approve or reject applicants, oversee scholar status, and manage reports.</li>
    <li><b>Staff:</b> Input and update applicant and scholar records.</li>
    <li><b>Scholars:</b> Students registered in the scholarship program.</li>
    <li><b>Official Scholars:</b> Approved scholars who can access and print official scholar records.</li>
  </ul>

  <h2 class="fade-in">Scope of the System</h2>
  <p class="slide-in">
    The Scholarship Tracker System is designed for internal use within Cebu Eastern College. 
    It covers applicant registration, approval workflows, scholar monitoring, and report generation. 
    However, it does not include external online applications or direct financial disbursement 
    features. The system is optimized for medium-sized institutions, focusing on accuracy, 
    efficiency, and ease of use.
  </p>

  <h2 class="fade-in">Significance</h2>
  <p class="slide-in">
    This system benefits administrators by reducing the time and effort needed to process 
    applications, staff by simplifying record management, and scholars by ensuring a transparent 
    process. It also serves as a foundation for future researchers and developers who wish to 
    enhance scholarship management systems for other institutions.
  </p>
</section>


  <!-- Map -->
  <section>
    <iframe
      src="https://www.google.com/maps?q=Cebu+Eastern+College+Cebu+City&output=embed"
      allowfullscreen=""
      loading="lazy"
      referrerpolicy="no-referrer-when-downgrade">
    </iframe>
  </section>

  <!-- Footer -->
  <footer>
    <div class="footer-flex">
      <div>
        <p>Leon Kilat Street, Cebu City, 6000 Philippines</p>
        <p>Email: admissions@mcm.edu.ph | helpdesk@mcm.edu.ph</p>
        <p>Contact: 09942812153 | 09958434942 | 09687078755 | 09267519517 | 09662485829 | 09623021268</p>
      </div>
      <div class="social">
        <a href="#">Facebook</a>
        <a href="#">TikTok</a>
        <a href="#">YouTube</a>
        <a href="#">Instagram</a>
      </div>
    </div>
    <p>&copy; 2025 CEBU EASTERN COLLEGE</p>
  </footer>

</body>
</html>
