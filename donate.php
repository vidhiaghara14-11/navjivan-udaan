<?php
include("includes/db.php");
include("includes/header.php");

$message = "";

if(isset($_POST['submit']))
{
    $donor_name = $_POST['donor_name'];
    $email = $_POST['email'];
    $amount = $_POST['amount'];

    $sql = "INSERT INTO donations(donor_name,email,amount)
            VALUES('$donor_name','$email','$amount')";

    if(mysqli_query($conn,$sql))
    {
        $message = "Thank You! Your donation has been recorded successfully.";
    }
    else
    {
        $message = "Donation Failed.";
    }
}
?>

<div class="section">

<h1 align="center">Donate to Navjivan Udaan</h1>

<p align="center">
Your contribution helps us organize blood donation camps,
medical camps, education programs, food distribution,
and other social welfare activities.
</p>

<?php
if($message != "")
{
    echo "<p style='color:green;text-align:center;'>$message</p>";
}
?>

<form method="post" action="">

<label>Donor Name</label>
<input type="text" name="donor_name" required>

<label>Email Address</label>
<input type="email" name="email" required>

<label>Donation Amount (₹)</label>
<input type="number" name="amount" required>

<input type="submit" name="submit" value="Donate">

</form>

</div>

<div class="section">

<h2>Bank Details</h2>

<table>

<tr>
<th>Bank Name</th>
<td>State Bank of India</td>
</tr>

<tr>
<th>Account Name</th>
<td>Navjivan Udaan NGO</td>
</tr>

<tr>
<th>Account Number</th>
<td>123456789012</td>
</tr>

<tr>
<th>IFSC Code</th>
<td>SBIN0001234</td>
</tr>

<tr>
<th>Branch</th>
<td>Gandhinagar</td>
</tr>

</table>

</div>

<?php
include("includes/footer.php");
?>