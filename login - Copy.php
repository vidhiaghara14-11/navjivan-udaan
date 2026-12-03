<?php
session_start();

include("includes/db.php");
include("includes/header.php");

$message = "";

if(isset($_POST['submit']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE email='$email'
            AND password='$password'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)==1)
    {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['full_name'] = $row['full_name'];

        header("Location: profile.php");
        exit();
    }
    else
    {
        $message = "Invalid Email or Password.";
    }
}
?>

<div class="section">

<h1 align="center">User Login</h1>

<?php
if($message!="")
{
    echo "<p style='color:red;text-align:center;'>$message</p>";
}
?>

<form method="post" action="">

<label>Email Address</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" required>

<input type="submit" name="submit" value="Login">

</form>

<p align="center">
Don't have an account?
<a href="register.php">Register Here</a>
</p>

</div>

<?php
include("includes/footer.php");
?>