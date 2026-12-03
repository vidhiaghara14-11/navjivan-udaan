<?php
include("includes/db.php");
include("includes/header.php");

$message = "";

if(isset($_POST['submit']))
{
    $full_name = $_POST['full_name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $blood_group = $_POST['blood_group'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];

    $sql = "INSERT INTO blood_donors
    (full_name, age, gender, blood_group, phone, email, address, city, state)
    VALUES
    ('$full_name','$age','$gender','$blood_group','$phone','$email','$address','$city','$state')";

    if(mysqli_query($conn,$sql))
    {
        $message = "Blood Donor Registered Successfully.";
    }
    else
    {
        $message = "Registration Failed.";
    }
}
?>

<div class="section">

<h1 align="center">Blood Donor Registration</h1>

<?php
if($message!="")
{
    echo "<p style='color:green;text-align:center;'>$message</p>";
}
?>

<form method="post" action="">

<label>Full Name</label>
<input type="text" name="full_name" required>

<label>Age</label>
<input type="number" name="age" required>

<label>Gender</label>

<select name="gender" required>

<option value="">Select Gender</option>
<option value="Male">Male</option>
<option value="Female">Female</option>
<option value="Other">Other</option>

</select>

<label>Blood Group</label>

<select name="blood_group" required>

<option value="">Select Blood Group</option>

<option>A+</option>
<option>A-</option>
<option>B+</option>
<option>B-</option>
<option>AB+</option>
<option>AB-</option>
<option>O+</option>
<option>O-</option>

</select>

<label>Phone Number</label>
<input type="text" name="phone" required>

<label>Email</label>
<input type="email" name="email">

<label>Address</label>
<textarea name="address" rows="4"></textarea>

<label>City</label>
<input type="text" name="city">

<label>State</label>
<input type="text" name="state">

<input type="submit" name="submit" value="Register">

</form>

</div>

<?php
include("includes/footer.php");
?>