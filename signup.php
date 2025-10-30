<?php
session_start(); 

include "connect.php"; 

$message = '';

if (isset($_POST['submit'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $message = "<div class='alert alert-danger'>The passwords do not match. Please try again.</div>";
    } else {

        // $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql_check_user = "SELECT * FROM users WHERE email = '$email'";
        $result_check_user = mysqli_query($conn, $sql_check_user);

        if (mysqli_num_rows($result_check_user) > 0) {
            $message = "<div class='alert alert-danger'>A user with this email already exists in the system.</div>";
        } else {
            $sql_insert_user = "INSERT INTO users (first_name, last_name, email, password)
                                VALUES ('$first_name', '$last_name', '$email', '$password')";

            if (mysqli_query($conn, $sql_insert_user)) {
                $_SESSION['success_message'] = "You have successfully registered! You can now log in.";
                header("Location: index.php"); 
                exit(); 
            } else {
                error_log("Error adding user: " . mysqli_error($conn));
                $message = "<div class='alert alert-danger'>Error adding user. Please try again later.</div>";
            }
        }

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
    <title>Add User</title>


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
        <h2 class="title">Sign Up</h2>

<?php
if (isset($_SESSION['success_message'])) {
    echo "<div class='alert success-alert'>" . $_SESSION['success_message'] . "</div>";
    unset($_SESSION['success_message']);
}

if (!empty($message)) {
    echo "<div class='alert error-alert'>" . $message . "</div>";
}
?>


        <form action="signup.php" method="post" class="form">
            <div class="form-group">
                 <span class="icon"><i class="fa-solid fa-user"></i></span>
                <label for="first_name" class="form-label">First name</label>
                <input type="text" name="first_name" required class="form-input">
            </div>
            <div class="form-group">
                    <span class="icon"><i class="fa-solid fa-user"></i></span>
                <label for="last_name" class="form-label">Last name</label>
                <input type="text" name="last_name" required class="form-input">
            </div>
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
            <div class="form-group">
                <span class="icon"><i class="fa-solid fa-lock"></i></span>
                <label for="confirm_password" class="form-label">Confirm password</label>
                <input type="password" name="confirm_password" required class="form-input">
            </div>
            <button type="submit" name="submit" class="button primary-button">Sign up</button>
            <a href="index.php" class="link secondary-link">Already signed up?</a>
        </form>
    </div>
</body>
</html>