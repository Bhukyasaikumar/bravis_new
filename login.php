<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $password = $_POST['password'];

  if ($username === "sai" && $password === "bravis123") {
    $_SESSION['admin_logged_in'] = true;
    header("Location: dashboard.php");
    exit();
  } else {
    $error = "Invalid credentials!";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Login</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="welcome-container">
    <div class="welcome-card">
      <h2>Admin Login</h2>
      <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit" class="enter-button">Login</button>
        <div class="back-link">
           <a href="movies.php">Back to movies</a>
       </div>
      </form>
      <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    </div>
  </div>
</body>
</html>

 <style>
     input[type="text"],
     input[type="password"] {
      padding: 10px;
      width: 80%;
      border-radius: 6px;
      border: none;
      margin-bottom: 10px;
    }
     .back-link {
      display: block;
      margin-top: 20px;
      text-align: center;
    }

    .back-link a {
      color: #00c3ff;
      text-decoration: underline;
    }

  </style>

