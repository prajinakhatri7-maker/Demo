<?php
session_start();
require_once"header.php";
require_once "connect.php";
if(!empty($_POST)){
    $email=$_POST['email'];
    $password=md5($_POST['password']);
    $sql="SELECT *FROM users WHERE email='$email' AND password='$password'";
    $result=mysqli_query($conn,$sql);
    $finduser=mysqli_num_rows($result);
    if($finduser>0){
        echo "login successful";}
        else{
            $_SESSION['error']="Invalid Email or Password";
            header("location:login.php");
            exit();

        }
    }
?>
<h1>Login page</h1>
<?php if(isset($_SESSION['error'])):?>
    <h1><?php echo $_SESSION['error'];
    unset($_SESSION['error']);?>
    </h1>
    <?php endif;?>
    <form action="" method="post">
        Email: <input type="text" name="email" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <button>login</button>
    </form>
<?php
require_once"footer.php";
