<?php
include "config.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}
?>

<link rel="stylesheet" href="style.css">

<div class="box">
<h2>🏦 NovaBank</h2>

<p>Welcome <?php echo $_SESSION['user']; ?></p>

<h3>Balance: €10,450.00</h3>

<button>💸 Send Money</button>
<button>📊 Transactions</button>
<button>💳 Cards</button>

<br><br>
<a href="logout.php">Logout</a>
</div>