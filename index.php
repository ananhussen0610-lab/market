<?php
include "connect.php";
include "user.php";

session_start(); 

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $user = new User('', '', $email, $password, '');
if ($user->isAdmin($conn)) {
    $_SESSION['email'] = $email; 
    header("Location: admin.php");
    exit();
} elseif ($user->isValidUser($conn)) {
    $_SESSION['email'] = $email; 
    header("Location: homepage.php");
    exit();
} else {
    echo "<div class='alert alert-danger'>Invalid email or password</div>";
}
}

?>

<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="style2.css">
    <title>Sign in</title>

        <style> 
    
    body {
      background-image: url('b5.jpg'); 
      background-size: cover; 
      background-position: center; 
      background-repeat: no-repeat; 
      background-attachment: fixed; 
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #050827;
    }
  </style>
</head>

<body>
    <div class="container">
        <h2 class="title">Sign in</h2>
        <form action="" method="post" class="form">
            <div class="form-group">
                <span class="icon"><i class="fa-solid fa-envelope"></i></span>
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" required class="form-input">
            </div>
            <div class="form-group">
                 <span class="icon"><i class="fa-solid fa-lock"></i></span>
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" required class="form-input">
            </div>
            <button type="submit" name="submit" class="button primary-button">Sign in</button>
            <a href="signup.php" class="link secondary-link">Sign up</a>
        </form>
    </div>
</body>
</html>