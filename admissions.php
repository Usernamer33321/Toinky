<?php
// admissions.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admissions | Cebu Eastern College</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      color: #333;
    }
    header {
      background: #004080;
      color: #fff;
      padding: 12px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header nav a {
      margin: 0 12px;
      text-decoration: none;
      color: #fff;
      font-weight: bold;
      transition: color 0.3s;
    }
    header nav a:hover {
      color: #ffd700;
    }
    .hero {
      text-align: center;
      padding: 50px;
      background: linear-gradient(to right, #004080, #0073e6);
      color: #fff;
      animation: fadeIn 2s ease;
    }
    .hero h1 {
      font-size: 42px;
      margin-bottom: 10px;
    }
    .hero p {
      font-size: 18px;
    }
    .content {
      max-width: 1000px;
      margin: auto;
      padding: 40px;
    }
    .content h2 {
      color: #004080;
      margin-top: 40px;
      animation: slideIn 1.5s ease;
    }
    .content p {
      line-height: 1.7;
      font-size: 16px;
      animation: fadeInUp 1.5s ease;
    }
    .steps {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 30px;
    }
    .card {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform 0.3s;
      animation: fadeInUp 2s ease;
    }
    .card:hover {
      transform: scale(1.05);
    }
    .card img {
      width: 100%;
      height: 160px;
      border-radius: 10px;
      object-fit: cover;
      margin-bottom: 15px;
    }
    .card h3 {
      color: #004080;
      margin-bottom: 10px;
    }
    .requirements ul {
      list-style: none;
      padding-left: 0;
    }
    .requirements ul li {
      background: #eaf3ff;
      padding: 10px;
      margin: 6px 0;
      border-radius: 8px;
    }
    footer {
      background: #222;
      color: #fff;
      padding: 30px 40px;
      text-align: center;
      margin-top: 40px;
    }

    /* Animations */
    @keyframes fadeIn {
      from {opacity: 0;}
      to {opacity: 1;}
    }
    @keyframes fadeInUp {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }
    @keyframes slideIn {
      from {opacity: 0; transform: translateX(-40px);}
      to {opacity: 1; transform: translateX(0);}
    }
	header {
  background: #004080;
  color: #fff;
  padding: 12px 40px;
  display: flex;
  justify-content: space-between; /* logo on left, nav on right */
  align-items: center;
}

header .logo-link {
  display: flex;
  align-items: center;
}

.logo {
  max-height: 60px;
  width: auto;
  margin-right: 20px;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  cursor: pointer;
}

.logo:hover {
  transform: scale(1.1);
  box-shadow: 0 8px 15px rgba(0, 0, 0, 0.3);
}

header nav a {
  margin: 0 12px;
  text-decoration: none;
  color: #fff;
  font-weight: bold;
  transition: color 0.3s;
}

header nav a:hover {
  color: #ffd700;
}

  </style>
</head>
<body>

  <!-- Header -->
  <header>
   <!-- CEC Logo links to home.php -->
  <a href="index.php" class="logo-link">
    <img src="CECLogo.png" alt="CEC Logo" class="logo zoom-in" />
  </a>
    <nav>
      <a href="index.php">Home</a>
      <a href="about.php">About</a>
      <a href="programs.php">Programs</a>
      <a href="student_life.php">Student Life</a>
    </nav>
  </header>

  <!-- Hero -->
  <section class="hero">
    <h1>Admissions at Cebu Eastern College</h1>
    <p>Start your journey as a scholar and be part of our community of achievers</p>
  </section>

  <!-- Admission Process -->
  <section class="content">
    <h2>Admission Process</h2>
    <p>
      Cebu Eastern College welcomes aspiring scholars and students who wish to pursue
      quality education. With the integration of the <b>Scholarship Tracker System</b>,
      the admissions process ensures that every applicant has the opportunity to apply
      fairly, efficiently, and transparently.
    </p>

    <div class="steps">
      <div class="card">
        <img src="application.jpg" alt="Application Form">
        <h3>Step 1: Application</h3>
        <p>Submit your application form online or in-person at the admissions office.</p>
      </div>
      <div class="card">
        <img src="submit.jpg" alt="Requirements">
        <h3>Step 2: Submit Requirements</h3>
        <p>Prepare and submit required documents including report cards, certifications, and ID photos.</p>
      </div>
      <div class="card">
        <img src="enrollment.jpg" alt="Enrollment">
        <h3>Step 3: Enrollment</h3>
        <p>Once accepted, proceed with enrollment and gain access to the Scholarship Tracker System.</p>
      </div>
    </div>

    <!-- Requirements -->
    <div class="requirements">
      <h2>Admission Requirements</h2>
      <ul>
        <li>Completed Application Form</li>
        <li>High School Report Card (Form 137)</li>
        <li>Certificate of Good Moral Character</li>
        <li>2x2 ID Pictures (2 copies)</li>
        <li>Photocopy of Birth Certificate</li>
      </ul>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Cebu Eastern College | Scholarship Tracker System</p>
  </footer>

</body>
</html>
