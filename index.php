<?php

    $db_server = 'localhost';
    $db_user = 'root';
    $db_pass = '';
    $db_name = 'ipt102';

    try{
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

    }
    catch(mysqli_sql_exepction){
        echo 'database not found';
    }
    
    // if($conn){
    //     echo 'database connected';
    // }
?>


<!DOCTYPE html>
<!-- Coding By CodingNepal - codingnepalweb.com -->
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Login & Registration Form</title>
  <!---Custom CSS File--->
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container"> 
    <input type="checkbox" id="check">
    <div class="login form">
      <header>Login</header>

      <form action="#" method="post">
        <input type="text" name="Email" placeholder="Enter your email" required>
        <input type="password" name="password" placeholder="Enter your password" required>
        <a href="#">Forgot password?</a>
        <input type="submit" class="button" value="Login" name="login">
      </form>

      <div class="signup">
        <span class="signup">Don't have an account?
         <label for="check">Signup</label>
        </span>
      </div>
    </div>

    <div class="registration form">
  <header>Signup</header>

  <form action="" method="post">
    <input type="text" name="Email" placeholder="Enter your email" required>
    <input type="password" name="password" placeholder="Create a password" required>
    <!-- <input type="password" name="Confirm_password" placeholder="Confirm your password"> -->
    <label class="signup">Account Type</label>
    <select name="Acc" required>
      <option value="User">User</option>
      <option value="Admin">Admin</option>
    </select>

    <input type="submit" class="button" value="Signup" name="sign">
  </form>

  <div class="signup">
    <span>Already have an account? <label for="check">Login</label></span>
  </div>
</div>

</body>
</html>
<?php

if (isset($_POST['sign'])) {

  $mail = filter_var(trim($_POST['Email']), FILTER_SANITIZE_EMAIL);
  $pass = $_POST['password'];
  $acc = filter_var(trim($_POST['Acc']), FILTER_SANITIZE_STRING);


  $check_stmt = $conn->prepare("SELECT * FROM `users` WHERE `Email` = ?");
  $check_stmt->bind_param("s", $mail);
  $check_stmt->execute();
  $check_result = $check_stmt->get_result();

  if ($check_result && $check_result->num_rows > 0) {

    echo "<script> alert('This email is already in use!')</script>";
  } else {
 
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
   
    $insert_stmt = $conn->prepare("INSERT INTO `users` (`Email`, `Password`, `Acc_type`) VALUES (?, ?, ?)");
    $insert_stmt->bind_param("sss", $mail, $hashed_pass, $acc);
    $result = $insert_stmt->execute();

    if ($result) {
      echo "<script> alert('Signup Successfully')</script>";
    } else {
      echo "<script> alert('Signup Failed')</script>";
    }
    $insert_stmt->close();
  }
  $check_stmt->close();
}


if (isset($_POST['login'])) {

  $mail = filter_var(trim($_POST['Email']), FILTER_SANITIZE_EMAIL);
  $pass = $_POST['password'];

 
  $stmt = $conn->prepare("SELECT * FROM `users` WHERE `Email` = ?");
  $stmt->bind_param("s", $mail);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
   
    if (password_verify($pass, $row['Password'])) {
     
      if (session_status() === PHP_SESSION_NONE) {
        session_start();
      }
      session_regenerate_id(true);
      $_SESSION['user_id'] = $row['id'];
      $_SESSION['email'] = $row['Email'];
      $_SESSION['acc_type'] = $row['Acc_type'];
      
      if ($row['Acc_type'] == "Admin") {
        header("Location: dash_admin.php");
        exit();
      } elseif ($row['Acc_type'] == "User") {
        header("Location: dash_user.php");
        exit();
      }
    } else {
      
      echo "<script> alert('Invalid Password!')</script>";
    }
  } else {
    
    echo "<script> alert('Invalid Email')</script>";
  }
  $stmt->close();
}
?>






