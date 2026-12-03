<?php
include("includes/db.php");
include("includes/header.php");

$message = "";

if(isset($_POST['submit']))
{
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password != $confirm_password)
    {
        $message = "Passwords do not match.";
    }
    else
    {
        $check = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $check);

        if(mysqli_num_rows($result) > 0)
        {
            $message = "Email already registered.";
        }
        else
        {
            $sql = "INSERT INTO users(full_name,email,password,phone)
                    VALUES('$full_name','$email','$password','$phone')";

            if(mysqli_query($conn,$sql))
            {
                $message = "Registration Successful. Please Login.";
            }
            else
            {
                $message = "Registration Failed.";
            }
        }
    }
}
?>

<div class="section">

<h1 align="center">User Registration</h1>

<?php
if($message != "")
{
    echo "<p style='color:green;text-align:center;'>$message</p>";
}
?>

<form method="post" action="">

<label>Full Name</label>
<input type="text" name="full_name" required>

<label>Email Address</label>
<input type="email" name="email" required>

<label>Phone Number</label>
<input type="text" name="phone" required>

<label>Password</label>
<input type="password" name="password" required>

<label>Confirm Password</label>
<input type="password" name="confirm_password" required>

<input type="submit" name="submit" value="Register">

</form>

<p align="center">
Already have an account?
<a href="login.php">Login Here</a>
</p>

</div>

<?php
include("includes/footer.php");
?>