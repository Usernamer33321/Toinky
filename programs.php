<?php
// programs.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Programs | Cebu Eastern College</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f9fafb;
    }
    header {
      background: #004080;
      color: #fff;
      padding: 12px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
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

    .hero {
      text-align: center;
      padding: 40px;
      background: linear-gradient(to right, #004080, #0073e6);
      color: #fff;
      animation: fadeIn 2s ease;
    }
    .hero h1 {
      font-size: 40px;
      margin-bottom: 10px;
    }
    .hero p {
      font-size: 18px;
    }

    .content {
      padding: 40px;
      max-width: 1000px;
      margin: auto;
    }
    .content h2 {
      color: #004080;
      margin-top: 40px;
      animation: slideIn 1.5s ease;
    }
    .content p {
      line-height: 1.6;
      color: #333;
      animation: fadeInUp 2s ease;
    }

    .programs {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 30px;
    }
    .card {
      background: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform 0.3s;
      animation: fadeInUp 2s ease;
    }
    .card:hover {
      transform: scale(1.05);
    }
    .card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }
    .card h3 {
      margin: 15px 15px 5px;
      color: #004080;
    }
    .card p {
      margin: 0 15px 20px;
      color: #444;
      font-size: 14px;
      line-height: 1.5;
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
      from {opacity: 0; transform: translateX(-50px);}
      to {opacity: 1; transform: translateX(0);}
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <a href="index.php" class="logo-link">
      <img src="CECLogo.png" alt="CEC Logo" class="logo zoom-in" />
    </a>
    <nav>
      <a href="index.php">Home</a>
      <a href="about.php">About</a>
      <a href="admissions.php">Admissions</a>
      <a href="student_life.php">Student Life</a>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <h1>Academic Programs</h1>
    <p>Discover the diverse fields of study offered at Cebu Eastern College</p>
  </section>

  <!-- Content -->
  <section class="content">
    <h2>Programs Offered</h2>
    <p>
      The <b>Scholarship Tracker System</b> is directly connected to the academic programs 
      of Cebu Eastern College, ensuring scholars are properly guided as they pursue 
      their chosen fields. Each program strengthens the foundation of quality education 
      and aligns with the values of academic excellence.
    </p>

    <div class="programs">
      <div class="card">
        <img src="BSIT.jpg" alt="BSIT">
        <h3>BSIT - Information Technology</h3>
        <p>Equips students with skills in programming, system development, and 
        digital innovation for the tech-driven world.</p>
      </div>
      <div class="card">
        <img src="BSED.jpg" alt="BSED">
        <h3>BSED - Secondary Education</h3>
        <p>Prepares future teachers to educate and inspire high school students 
        with modern teaching strategies.</p>
      </div>
      <div class="card">
        <img src="BEED.jpg" alt="BEED">
        <h3>BEED - Elementary Education</h3>
        <p>Trains students to teach at the elementary level with a focus on 
        foundational learning and holistic child development.</p>
      </div>
      <div class="card">
        <img src="BSHM.jpg" alt="BSHM">
        <h3>BSHM - Hospitality Management</h3>
        <p>Provides knowledge and practical skills in hotel, restaurant, and 
        service industry management.</p>
      </div>
      <div class="card">
        <img src="BSTM.jpg" alt="BSTM">
        <h3>BSTM - Tourism Management</h3>
        <p>Develops students to excel in travel, tours, and event management 
        within the global tourism industry.</p>
      </div>
      <div class="card">
        <img src="BSCRIM.jpg" alt="BSCRIM">
        <h3>BSCRIM - Criminology</h3>
        <p>Prepares students with knowledge in law enforcement, forensic science, 
        and criminal justice for public service.</p>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Cebu Eastern College | Scholarship Tracker System</p>
  </footer>

</body>
</html>
