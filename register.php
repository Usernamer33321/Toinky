<?php
require 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_number = mysqli_real_escape_string($conn, $_POST['id_number']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);
    $year = mysqli_real_escape_string($conn, $_POST['year']);
    $gpa = mysqli_real_escape_string($conn, $_POST['gpa']);
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $middlename = mysqli_real_escape_string($conn, $_POST['middlename']);
    $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
    $program = mysqli_real_escape_string($conn, $_POST['program']);

    // ✅ Check if passwords match
    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
        exit;
    }

    // ✅ Check for duplicates (username, email, id_number)
    $check = mysqli_query($conn, "SELECT * FROM users 
                                  WHERE username='$username' 
                                  OR email='$email' 
                                  OR id_number='$id_number'") or die(mysqli_error($conn));
    if (mysqli_num_rows($check) > 0) {
        $row = mysqli_fetch_assoc($check);

        if ($row['username'] == $username) {
            echo "<script>alert('Username already exists!'); window.history.back();</script>";
            exit;
        }
        if ($row['email'] == $email) {
            echo "<script>alert('Email already exists!'); window.history.back();</script>";
            exit;
        }
        if ($row['id_number'] == $id_number) {
            echo "<script>alert('ID Number already exists!'); window.history.back();</script>";
            exit;
        }
    }

    // ✅ Check for duplicate password (optional, but you requested it)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $checkPass = mysqli_query($conn, "SELECT * FROM users") or die(mysqli_error($conn));
    while ($row = mysqli_fetch_assoc($checkPass)) {
        if (password_verify($password, $row['password'])) {
            echo "<script>alert('Password is already used by another account! Please choose a different one.'); window.history.back();</script>";
            exit;
        }
    }

    // ✅ File uploads
    $student_id_photo = $_FILES['student_id_photo']['name'];
    $profile_pic = $_FILES['profile_pic']['name'];
    $document_file = $_FILES['document_file']['name'];

    move_uploaded_file($_FILES['student_id_photo']['tmp_name'], "uploads/".$student_id_photo);
    move_uploaded_file($_FILES['profile_pic']['tmp_name'], "uploads/".$profile_pic);
    move_uploaded_file($_FILES['document_file']['tmp_name'], "uploads/".$document_file);

    // ✅ Insert into DB
    $sql = "INSERT INTO users 
        (id_number, student_id_photo, status, email, username, password, year, gpa, firstname, middlename, lastname, program, profile_pic, document_file, created_at) 
        VALUES 
        ('$id_number', '$student_id_photo', '$status', '$email', '$username', '$hashed_password', '$year', '$gpa', '$firstname', '$middlename', '$lastname', '$program', '$profile_pic', '$document_file', NOW())";

if (mysqli_query($conn, $sql)) {
    $message = "Registration successful!";
    // auto-refresh after 3 seconds
    echo "<script>
            setTimeout(function() {
              window.location.href = 'register.php';
            }, 3000);
          </script>";
} else {
    $message = "Error: " . mysqli_error($conn);
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register | Cebu Eastern College</title>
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
    header nav a:hover { color: #ffd700; }
    .container {
      max-width: 800px;
      margin: 40px auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #004080;
      margin-bottom: 20px;
    }
    .form-group {
      margin-bottom: 18px;
      position: relative;
    }
    label { font-weight: bold; display: block; margin-bottom: 6px; }

    /* ✅ Make ALL inputs, selects, and file uploads same size */
    input, select, textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      box-sizing: border-box;
    }

    input[type="file"] {
      padding: 10px;
      background: #fafafa;
    }

    .password-wrapper {
      position: relative;
    }
    .password-wrapper input {
      padding-right: 40px;
    }
    .toggle-password {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      font-size: 16px;
      color: #555;
    }
    button {
      background: #004080;
      color: #fff;
      padding: 12px;
      border: none;
      width: 100%;
      font-size: 16px;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s;
    }
    button:hover { background: #0066cc; }
    footer {
      background: #222;
      color: #fff;
      padding: 20px 40px;
      text-align: center;
      margin-top: 40px;
    }
    .message {
      text-align: center;
      margin-bottom: 15px;
      color: green;
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header>
    <a href="index.php" class="logo-link">
      <img src="CECLogo.png" alt="CEC Logo" class="logo" style="max-height:60px;">
    </a>
    <nav>
      <a href="index.php">Home</a>
      <a href="about.php">About</a>
      <a href="programs.php">Programs</a>
      <a href="student_life.php">Student Life</a>
    </nav>
  </header>

  <div class="container">
    <h2>Student Registration</h2>
    <?php if ($message): ?>
      <p class="message"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="form-group"><label>ID Number</label><input type="text" name="id_number" required></div>
      <div class="form-group"><label>First Name</label><input type="text" name="firstname" required></div>
      <div class="form-group"><label>Middle Name</label><input type="text" name="middlename"></div>
      <div class="form-group"><label>Last Name</label><input type="text" name="lastname" required></div>
      <div class="form-group">
        <label>Status</label>
        <select name="status" required>
          <option value="">-- Select Status --</option>
          <option value="Active">Active</option>
          <option value="Inactive">Inactive</option>
          <option value="Pending">Pending</option>
        </select>
      </div>

      <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
      <div class="form-group"><label>Username</label><input type="text" name="username" required></div>

      <!-- Password with Eye -->
      <div class="form-group password-wrapper">
        <label>Password</label>
        <input type="password" id="password" name="password" required>
        <span class="toggle-password" onclick="togglePassword('password', this)">👁️</span>
      </div>
      <div class="form-group password-wrapper">
        <label>Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" required>
        <span class="toggle-password" onclick="togglePassword('confirm_password', this)">👁️</span>
      </div>

      <div class="form-group">
        <label>Program</label>
        <select name="program" required>
          <option value="">-- Select Program --</option>
          <option value="BSIT">BSIT</option>
          <option value="BSED">BSED</option>
          <option value="BEED">BEED</option>
          <option value="BSHM">BSHM</option>
          <option value="BSTM">BSTM</option>
          <option value="BSCRIM">BSCRIM</option>
        </select>
      </div>
      <div class="form-group">
        <label>Year</label>
        <select name="year" required>
          <option value="1st Year">1st Year</option>
          <option value="2nd Year">2nd Year</option>
          <option value="3rd Year">3rd Year</option>
          <option value="4th Year">4th Year</option>
        </select>
      </div>
      <div class="form-group"><label>GPA</label><input type="text" name="gpa"></div>
      <div class="form-group"><label>Choose Student ID Photo</label><input type="file" name="student_id_photo" accept="image/*"></div>
      <div class="form-group"><label>Upload 2x2 Profile Picture</label><input type="file" name="profile_pic" accept="image/*"></div>
      <div class="form-group"><label>Upload Documents (Certificates, etc.)</label><input type="file" name="document_file" multiple></div>
      <button type="submit">Register</button>
    </form>
  </div>

  <footer>
    <p>&copy; 2025 Cebu Eastern College | Scholarship Tracker System</p>
  </footer>

  <script>
    function togglePassword(id, el) {
      const input = document.getElementById(id);
      if (input.type === "password") {
        input.type = "text";
        el.textContent = "🙈";
      } else {
        input.type = "password";
        el.textContent = "👁️";
      }
    }
  </script>
</body>
</html>
