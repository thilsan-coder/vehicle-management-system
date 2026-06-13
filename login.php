<?php
session_start();
include "config/db.php";

$error = "";  // Initialize here to avoid undefined variable warning

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) == 1){
        $_SESSION['user'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid Username or Password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login - Vehicle Management System</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<style>
/* Full screen background div with blur */
.bg-blur {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background-image: url("assets/bg.jpg");
    background-size: cover;
    background-position: center;
    filter: blur(2px);
    z-index: -1; /* behind everything */
}

/* Container for the login box */
.login-box{
    width: 400px;
    margin: 100px auto;
    background: rgba(255, 255, 255, 0.9); /* slightly transparent white */
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px black;
    position: relative;
    z-index: 1; /* in front of blurred bg */
}
</style>
</head>

<body>

<div class="bg-blur"></div> <!-- blurred background -->

<div class="login-box">
    <h3 class="text-center mb-3">Vehicle Management System</h3>

    <form method="post">
        <div class="mb-3">
            <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>

        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>

        <?php if($error!=""){ ?>
            <div class="alert alert-danger mt-3">
                <?php echo $error; ?>
            </div>
        <?php } ?>
    </form>
</div>

</body>
</html>
