<?php
include 'config.php';

// Handle form submission
if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $query = "INSERT INTO ask_us (name, email, message) VALUES ('$name', '$email', '$message')";
    if (mysqli_query($conn, $query)) {
        $success = "Your message has been sent successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Ask Us | Cebu Eastern College</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body { margin:0; font-family:Arial,sans-serif; background:#f9fafb; }
    header { background:#004080; color:#fff; padding:12px 40px; display:flex; justify-content:space-between; align-items:center; }
    header nav a { margin:0 12px; text-decoration:none; color:#fff; font-weight:bold; transition:color 0.3s; }
    header nav a:hover { color:#ffd700; }
    .logo { max-height:60px; cursor:pointer; transition:transform 0.3s; }
    .logo:hover { transform:scale(1.1); }
    .hero { text-align:center; padding:50px 20px; background:linear-gradient(to right,#004080,#0073e6); color:#fff; animation:fadeIn 2s ease; }
    .hero h1 { font-size:42px; margin-bottom:10px; }
    .content { padding:40px 20px; max-width:1000px; margin:auto; display:grid; grid-template-columns:1fr 1fr; gap:30px; }
    .form-container,.info-container { background:#fff; border-radius:12px; padding:25px; box-shadow:0 4px 12px rgba(0,0,0,0.1); animation:fadeInUp 1.5s ease; }
    .form-container h2,.info-container h2 { color:#004080; margin-bottom:15px; }
    form input,form textarea { width:100%; padding:12px; margin:10px 0; border:1px solid #ccc; border-radius:8px; font-size:15px; }
    form button { background:#004080; color:#fff; padding:12px 20px; border:none; border-radius:8px; cursor:pointer; font-size:16px; transition:background 0.3s; }
    form button:hover { background:#ffd700; color:#000; }
    .msg { padding:10px; margin:10px 0; border-radius:8px; opacity:1; transition:opacity 1s ease; }
    .success { background:#d4edda; color:#155724; }
    .error { background:#f8d7da; color:#721c24; }
    iframe { width:100%; height:250px; border-radius:12px; margin-top:15px; border:none; }
    footer { background:#222; color:#fff; padding:30px 40px; text-align:center; margin-top:40px; }
    @keyframes fadeIn { from{opacity:0;} to{opacity:1;} }
    @keyframes fadeInUp { from{opacity:0; transform:translateY(20px);} to{opacity:1; transform:translateY(0);} }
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
      <a href="about.php">About</a>
      <a href="admissions.php">Admissions</a>
      <a href="programs.php">Programs</a>
      <a href="student_life.php">Student Life</a>
    </nav>
  </header>

  <!-- Hero -->
  <section class="hero">
    <h1>Ask Us</h1>
    <p>We’d love to hear from you. Reach out anytime!</p>
  </section>

  <!-- Content -->
  <section class="content">
    <!-- Form -->
    <div class="form-container">
      <h2>Send us a Message</h2>
      <?php if(isset($success)) echo "<div class='msg success' id='alertMsg'>$success</div>"; ?>
      <?php if(isset($error)) echo "<div class='msg error' id='alertMsg'>$error</div>"; ?>
      <form method="POST">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
        <button type="submit" name="submit">Submit</button>
      </form>
    </div>

    <!-- Contact Info -->
    <div class="info-container">
      <h2>Contact Information</h2>
      <p><strong>Address:</strong> Leon Kilat Street, Cebu City, Philippines</p>
      <p><strong>Email:</strong> STS@cebu-eastern.edu.ph</p>
      <p><strong>Phone:</strong> 09942812153</p>
      <h2>Find Us</h2>
      <iframe src="https://www.google.com/maps?q=Cebu+Eastern+College+Cebu+City&output=embed"></iframe>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Cebu Eastern College | Scholarship Tracker System</p>
  </footer>

  <!-- Auto hide messages after 5 sec -->
  <script>
    setTimeout(() => {
      let msg = document.getElementById("alertMsg");
      if(msg){
        msg.style.opacity = "0";
        setTimeout(() => { msg.remove(); }, 1000); // Remove after fadeout
      }
    }, 5000);
  </script>

</body>
</html>
