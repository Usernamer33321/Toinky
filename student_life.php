<?php
// student_life.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Life | Cebu Eastern College</title>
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
    .activities {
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
    <a href="admissions.php">Admissions</a>
    <a href="programs.php">Programs</a>
  </nav>
</header>

  <!-- Hero Section -->
  <section class="hero">
    <h1>Student Life at Cebu Eastern College</h1>
    <p>Balancing academics, scholarships, and vibrant campus activities</p>
  </section>

  <!-- Content -->
  <section class="content">
    <h2>Scholarship and Campus Life</h2>
    <p>
      At <b>Cebu Eastern College</b>, student life is enriched by opportunities provided 
      through the <b>Scholarship Tracker System</b>. Scholars are not only supported 
      academically but are also encouraged to engage in school activities, organizations, 
      and leadership roles. The system ensures that students can focus on both 
      their studies and personal growth without the burden of financial constraints.
    </p>

    <h2>Activities and Opportunities</h2>
    <div class="activities">
      <div class="card">
        <img src="academic_excellence.jpg" alt="Academic Excellence">
        <h3>Academic Excellence</h3>
        <p>Scholars are guided to maintain strong academic performance while 
        accessing the resources provided by the system.</p>
      </div>
      <div class="card">
        <img src="student_org.jpg" alt="Student Organizations">
        <h3>Student Organizations</h3>
        <p>Students join various clubs and organizations to build leadership skills 
        and foster community involvement.</p>
      </div>
      <div class="card">
        <img src="community_eng.jpg" alt="Community Engagement">
        <h3>Community Engagement</h3>
        <p>Scholars are encouraged to participate in outreach programs, 
        giving back to society while nurturing empathy and responsibility.</p>
      </div>
      <div class="card">
        <img src="personal_growth.jpg" alt="Personal Growth">
        <h3>Personal Growth</h3>
        <p>Through balancing academics and activities, students develop 
        discipline, time management, and a holistic lifestyle.</p>
      </div>
      <div class="card">
        <img src="sports.jpg" alt="Sports and Athletics">
        <h3>Sports and Athletics</h3>
        <p>Students showcase their talents and teamwork through various 
        athletic events and competitions that promote a healthy lifestyle.</p>
      </div>
      <div class="card">
        <img src="Arts.jpg" alt="Arts and Culture">
        <h3>Arts and Culture</h3>
        <p>CEC celebrates creativity with cultural festivals, performances, 
        and art exhibits that highlight Filipino and global heritage.</p>
      </div>
      <div class="card">
        <img src="innovation.jpg" alt="Innovation and Research">
        <h3>Innovation and Research</h3>
        <p>Students are encouraged to explore new ideas, conduct research, 
        and contribute solutions to modern-day challenges.</p>
	</div>
	<div class="card">
        <img src="leadership.jpg" alt="Leadership Development">
        <h3>Leadership Development</h3>
        <p>Programs and workshops help students build confidence, 
        decision-making, and leadership skills for future success.</p>
      </div>
	        <div class="card">
        <img src="volunteerism.jpg" alt="Volunteerism">
        <h3>Volunteerism</h3>
        <p>Students are encouraged to dedicate their time and skills to 
        helping others, creating a culture of compassion and service.</p>
      </div>
</div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Cebu Eastern College | Scholarship Tracker System</p>
  </footer>

</body>
</html>
