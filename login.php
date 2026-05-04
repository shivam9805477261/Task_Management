<?php
session_start();
include 'db.php';

if(isset($_POST['email'])) {

    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        if(password_verify($pass, $row['password'])) {

            // ✅ Store session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name']    = $row['name'];
            $_SESSION['role']    = $row['role'];

            // ✅ Role-based redirect
            if($row['role'] === 'admin'){
                header("Location: admindashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();

        } else {
            echo "Wrong Password!";
        }

    } else {
        echo "User not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Modern Login Page</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Google Font -->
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

    .login-box {
      width: 350px;
      padding: 40px;
      border-radius: 15px;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 32px rgba(0,0,0,0.2);
      color: #fff;
      text-align: center;
    }

    .login-box h2 {
      margin-bottom: 25px;
    }

    .input-box {
      position: relative;
      margin-bottom: 25px;
    }

    .input-box input {
      width: 100%;
      padding: 12px;
      border: none;
      outline: none;
      border-radius: 8px;
      background: rgba(255,255,255,0.2);
      color: #fff;
      font-size: 14px;
    }

    .input-box input::placeholder {
      color: #ddd;
    }

    .login-btn {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: #fff;
      color: #333;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    .login-btn:hover {
      background: #f1f1f1;
      transform: scale(1.05);
    }

    .extra {
      margin-top: 15px;
      font-size: 13px;
    }

    .extra a {
      color: #fff;
      text-decoration: none;
      font-weight: 500;
    }

    .extra a:hover {
      text-decoration: underline;
    }

  </style>
</head>

<body>

  <div class="login-box">
    <h2>Login</h2>

    <form action="login.php" method="POST">
      
      <div class="input-box">
        <input type="email" name="email" placeholder="Enter Email" required>
      </div>

      <div class="input-box">
        <input type="password" name="password" placeholder="Enter Password" required>
      </div>

      <button class="login-btn" type="submit">Login</button>

      <div class="extra">
        <p>Don't have an account? <a href="index.php">Register</a></p>
      </div>

    </form>
  </div>

</body>
</html>