<?php
include "config.php";

$msg = "";

if(isset($_POST['email'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = $conn->prepare("SELECT * FROM users WHERE email=?");
    $sql->bind_param("s", $email);
    $sql->execute();
    $result = $sql->get_result();

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){
            $_SESSION['user'] = $email;
            header("Location: dashboard.php");
        } else {
            $msg = "❌ Wrong password";
        }
    } else {
        $msg = "❌ No account found";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="box">
<h2>🏦 NovaBank - Login</h2>

<form method="POST">
<input type="text" name="email" placeholder="Email"><br>
<input type="password" name="password" placeholder="Password"><br>
<button>Login</button>
</form>

<p><?php echo $msg; ?></p>

<a href="register.php">Create account</a>
</div>