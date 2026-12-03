<?php
include("includes/db.php");
include("includes/header.php");

$message = "";

if(isset($_POST['submit']))
{
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $msg = $_POST['message'];

    $sql = "INSERT INTO contacts(full_name,email,subject,message)
            VALUES('$full_name','$email','$subject','$msg')";

    if(mysqli_query($conn,$sql))
    {
        $message = "Your message has been sent successfully.";
    }
    else
    {
        $message = "Unable to send your message.";
    }
}
?>

<div class="section">

<h1 align="center">Contact Us</h1>

<p align="center">
If you have any questions, suggestions, or need emergency blood support,
please contact us using the form below.
</p>

<?php
if($message != "")
{
    echo "<p style='color:green;text-align:center;'>$message</p>";
}
?>

<form method="post" action="">

<label>Full Name</label>
<input type="text" name="full_name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Subject</label>
<input type="text" name="subject" required>

<label>Message</label>
<textarea name="message" rows="6" required></textarea>

<input type="submit" name="submit" value="Send Message">

</form>

</div>

<div class="section">

<h2>NGO Contact Information</h2>

<table>

<tr>
<th>Organization</th>
<td>Navjivan Udaan NGO</td>
</tr>

<tr>
<th>Address</th>
<td>Sector 21, Gandhinagar, Gujarat - 382021</td>
</tr>

<tr>
<th>Phone</th>
<td>+91 9876543210</td>
</tr>

<tr>
<th>Email</th>
<td>info@navjivanudaan.org</td>
</tr>

<tr>
<th>Working Hours</th>
<td>Monday - Saturday (9:00 AM to 6:00 PM)</td>
</tr>

</table>

</div>

<?php
include("includes/footer.php");
?>