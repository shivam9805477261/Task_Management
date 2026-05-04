<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // ✅ Password match check
    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match');</script>";
    } else {

        // ✅ Check if email already exists
        $check = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $check);

        if (mysqli_num_rows($result) > 0) {
            echo "<script>alert('Email already registered');</script>";
        } else {

            // ✅ Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // ✅ Insert using prepared statement
            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $hashed_password);

            if ($stmt->execute()) {
                echo "<script>alert('Registration Successful'); window.location='login.php';</script>";
            } else {
                echo "Error: " . $stmt->error;
            }

            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

body {
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background: linear-gradient(135deg, #667eea, #764ba2);
}

.register-box {
  width: 370px;
  padding: 40px;
  border-radius: 15px;
  background: rgba(255,255,255,0.1);
  backdrop-filter: blur(10px);
  box-shadow: 0 8px 32px rgba(0,0,0,0.2);
  color: #fff;
  text-align: center;
}

.input-box {
  margin-bottom: 15px;
}

.input-box input {
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 8px;
  background: rgb(255, 255, 255);
  color: #fff;
}

.register-btn {
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 8px;
  background: #fff;
  cursor: pointer;
  font-weight: bold;
}

.extra {
  margin-top: 10px;
}
</style>
</head>

<body>

<div class="register-box">
  <h2>Create Account</h2>

  <form method="POST">

    <div class="input-box">
      <input type="text" name="name" placeholder="Full Name" required>
    </div>

    <div class="input-box">
      <input type="email" name="email" placeholder="Email" required>
    </div>

    <div class="input-box">
      <input type="password" name="password" placeholder="Password" required>
    </div>

    <div class="input-box">
      <input type="password" name="confirm_password" placeholder="Confirm Password" required>
    </div>

    <button class="register-btn" type="submit">Register</button>

    <div class="extra">
      <p>Already have an account? <a href="login.php" style="color:white;">Login</a></p>
    </div>

  </form>
</div>

</body>
</html>