<?php
// about.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About | Cebu Eastern College</title>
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
    .logo {
      max-height: 60px;
      width: auto;
      margin-right: 20px;
      cursor: pointer;
      transition: transform 0.3s;
    }
    .logo:hover {
      transform: scale(1.1);
    }
    .hero {
      text-align: center;
      padding: 50px 20px;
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
      padding: 40px 20px;
      max-width: 1000px;
      margin: auto;
    }
    .card {
      background: #fff;
      border-radius: 12px;
      padding: 25px;
      margin: 20px 0;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      animation: fadeInUp 1.5s ease;
    }
    .card h2 {
      color: #004080;
      margin-bottom: 15px;
    }
    .card p {
      color: #333;
      line-height: 1.6;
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
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <a href="index.php">
      <img src="CECLogo.png" alt="CEC Logo" class="logo">
    </a>
    <nav>
      <a href="index.php">Home</a>
      <a href="admissions.php">Admissions</a>
      <a href="programs.php">Programs</a>
      <a href="student_life.php">Student Life</a>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <h1>About Cebu Eastern College</h1>
    <p>Shaping scholars and leaders through excellence and values</p>
  </section>

  <!-- Content -->
  <section class="content">
    <!-- Who We Are -->
    <div class="card">
      <h2>Who We Are</h2>
      <p>
        Cebu Eastern College (CEC), founded in 1915, is a Filipino-Chinese institution of learning 
        that has stood for more than a century as a bridge between cultures. Known for its 
        heritage of academic excellence and values-based education, CEC nurtures students 
        to become globally competitive professionals and responsible citizens rooted in 
        integrity, discipline, and service to the community.
      </p>
    </div>

    <!-- Philosophy -->
    <div class="card">
      <h2>Philosophy</h2>
      <p>
        The Cebu Eastern College believes that the best education is eclectic education 
        inscribed in a culture of excellence, freedom, and relevance.
      </p>
    </div>

    <!-- Vision -->
    <div class="card">
      <h2>Vision</h2>
      <p>
        The Cebu Eastern College is a non-stock and non-profit private institution 
        with quality graduates committed to serve the local, national, and global 
        communities along business, scientific and technological pursuits.
      </p>
    </div>

    <!-- Mission -->
    <div class="card">
      <h2>Mission</h2>
      <p>
        The Cebu Eastern College is a Filipino-Chinese school designed to deliver 
        integrated and quality education interfaced with Confucian teaching and 
        pragmatic concepts and processes to train and prepare the youth to be 
        active and useful participants and leaders in the world of work.
      </p>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Cebu Eastern College | Scholarship Tracker System</p>
  </footer>

</body>
</html>
