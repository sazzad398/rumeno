<?php
include "config.php";

$msg = "";

if(isset($_POST['email'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Email validation
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $msg = "❌ Invalid Email!";
    }

    // Password validation
    elseif(!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*[\W]).{8,}$/', $password)){
        $msg = "❌ Password must be 8+ chars, include upper, lower & special char";
    }

    else {

        // 🔍 CHECK IF EMAIL ALREADY EXISTS (BEFORE INSERT)
        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $res = $check->get_result();

        if($res->num_rows > 0){
            $msg = "❌ Account already exists, please login!";
        } else {

            // ✅ HASH PASSWORD
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            // ✅ INSERT USER
            $sql = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
            $sql->bind_param("ss", $email, $hashed);

            if($sql->execute()){
                $msg = "✅ Registration successful 😎";
            } else {
                $msg = "❌ Something went wrong!";
            }
        }
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="box">
<h2>🏦 NovaBank - Register</h2>

<form method="POST">
<input type="text" name="email" placeholder="Email"><br>
<input type="password" name="password" placeholder="Password"><br>
<button>Register</button>
</form>

<p><?php echo $msg; ?></p>

<a href="login.php">Already have account? Login</a>
</div>