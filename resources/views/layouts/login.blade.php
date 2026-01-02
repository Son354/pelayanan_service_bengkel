<?php
session_start();

if (isset($_COOKIE['login'])) {
  if ($_COOKIE['login'] == 'true') {
    $_COOKIE['login'] = true;
  }
}

if (isset($_SESSION["login"])) {
  header("location: index.php");
  exit;
}

include 'koneksi.php';

if (isset($_POST["login"])) {

  $username = $_POST["username"];
  $password = $_POST["password"];

  $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");

  if (mysqli_num_rows($result) === 1) {

    $row = mysqli_fetch_assoc($result);

    if (password_verify($password, $row['password'])) {
      $_SESSION["login"] = true;
      $_SESSION["username"] = $row['username']; // Tambahkan baris ini
  
      if (isset($_POST['remember'])) {
        setcookie('login', 'true', time() + 86400);
      }
  
      header("location: dashboard.php");
      exit;
    } else {
      $error = true;
    }
  } else {
    $error = true;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />
    <link rel="stylesheet" type="text/css" href="style/logreg.css">
    
    <style>
      body {
          background: linear-gradient(135deg,rgb(22, 133, 50),rgb(255, 117, 158));
          font-family: 'Arial', sans-serif;
          display: flex;
          justify-content: center;
          align-items: center;
          height: 100vh;
          margin: 0;
      }

      .container {
          background: white;
          border-radius: 15px;
          box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
          padding: 2rem;
          max-width: 400px;
          width: 100%;
          animation: fadeIn 1s ease-out;
      }

      .login-email {
          display: flex;
          flex-direction: column;
      }

      .login-text {
          text-align: center;
          color: #333;
      }

      .login-text:first-child {
          font-size: 2.5rem;
          font-weight: 700;
      }

      .login-text:last-child {
          font-size: 1.2rem;
          font-weight: 400;
          font-style: italic;
          color: #686868;
      }

      .input-group {
          margin-bottom: 20px;
      }

      .input-group input {
          width: 100%;
          padding: 12px;
          border: 1px solid #ddd;
          border-radius: 8px;
          font-size: 1rem;
          transition: all 0.3s ease;
      }

      .input-group input:focus {
          border-color: #5d69b0;
          outline: none;
          box-shadow: 0 0 5px rgba(93, 105, 176, 0.5);
      }

      .btn {
          background-color: #5d69b0;
          color: white;
          padding: 12px;
          border: none;
          border-radius: 8px;
          font-size: 1rem;
          cursor: pointer;
          transition: background-color 0.3s ease;
      }

      .btn:hover {
          background-color: #4b5a8b;
      }

      .login-register-text {
          text-align: center;
          margin-top: 20px;
      }

      .login-register-text a {
          color: #5d69b0;
          text-decoration: none;
      }

      /* Animation */
      @keyframes fadeIn {
          from {
              opacity: 0;
              transform: translateY(30px);
          }
          to {
              opacity: 1;
              transform: translateY(0);
          }
      }

      /* AOS Animations */
      [data-aos="fade-up"] {
          opacity: 0;
          transform: translateY(50px);
          transition: all 0.6s ease-out;
      }
      
      [data-aos="fade-up"].aos-animate {
          opacity: 1;
          transform: translateY(0);
      }

    </style>

</head>
<body>
    <div class="container" data-aos="fade-up">
        <form action="" method="POST" class="login-email">
            <p class="login-text">LOGIN</p>
            <p class="login-text">Bengkel Nusantara</p>

            <?php if (isset($error)) { echo "<p style='color:red;'>Invalid username or password</p>"; } ?>

            <div class="input-group">
                <input type="text" placeholder="Username" name="username" required>
            </div>
            <div class="input-group">
                <input type="password" placeholder="Password" name="password" required>
            </div>
            <div class="input-group">
                <button name="login" type="submit" class="btn">Login</button>
            </div>
            <p class="login-register-text">Anda belum punya akun? <a href="register.php">Register</a></p>
        </form>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
  AOS.init({
    easing: 'ease-out-back',
    duration: 1000
  });
</script>
</body>
</html>