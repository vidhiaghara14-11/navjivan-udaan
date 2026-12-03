<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

include("includes/header.php");
?>

<div class="section">

<h1 align="center">Welcome to Navjivan Udaan</h1>

<h2 align="center">
Hello,
<?php echo $_SESSION['full_name']; ?>
</h2>

<p align="center">
Thank you for being a part of Navjivan Udaan NGO.
Choose any service below.
</p>

<table>

<tr>
<th>Available Services</th>
<th>Open</th>
</tr>

<tr>
<td>Blood Donor Registration</td>
<td><a href="blood_donor.php">Register</a></td>
</tr>

<tr>
<td>Blood Request</td>
<td><a href="blood_request.php">Request Blood</a></td>
</tr>

<tr>
<td>Volunteer Registration</td>
<td><a href="volunteer.php">Join</a></td>
</tr>

<tr>
<td>Donate</td>
<td><a href="donate.php">Donate</a></td>
</tr>

<tr>
<td>Upcoming Events</td>
<td><a href="events.php">View</a></td>
</tr>

<tr>
<td>Gallery</td>
<td><a href="gallery.php">View</a></td>
</tr>

<tr>
<td>Contact Us</td>
<td><a href="contact.php">Contact</a></td>
</tr>

</table>

<br>

<p align="center">

<a href="logout.php">
<input type="button" value="Logout">
</a>

</p>

</div>

<?php
include("includes/footer.php");
?>