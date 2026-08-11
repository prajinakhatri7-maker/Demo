<?php
session_start();
require_once'header.php';
?>
<h2>Create New Account</h2>
<?php if(isset($_SESSION['success'])):?>
    <h1><?php echo $_SESSION['success'];
    unset($_SESSION['success']);?></h1>
    <?php endif;?>
    <?php if(isset($_SESSION['error'])):?>
    <h1><?php echo $_SESSION['error'];
    unset($_SESSION['success']);?></h1>
    <?php endif;?>

<form action="adduser.php" method="post">
    Name:    <input type="text" name="name" required><br> <br>
    Email:   <input type="text" name="email" required><br><br>
   Password: <input type="text" name="password" required><br><br>
   Gender: <input type="radio" name="gender" value="male" required>Male    
    <input type="radio" name="gender" value="female" required>Female 
    <br><br>
    <button>Add record</button>
</form>
<?php
require_once"footer.php";
?>