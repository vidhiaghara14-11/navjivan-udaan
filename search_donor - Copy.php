<?php
include("includes/db.php");
include("includes/header.php");
?>

<div class="section">

<h1 align="center">Search Blood Donor</h1>

<form method="post">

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

<label>City</label>

<input type="text" name="city" required>

<input type="submit" name="search" value="Search">

</form>

<br>

<?php

if(isset($_POST['search']))
{
    $blood_group = $_POST['blood_group'];
    $city = $_POST['city'];

    $sql = "SELECT * FROM blood_donors
            WHERE blood_group='$blood_group'
            AND city='$city'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)>0)
    {
?>

<table>

<tr>

<th>Name</th>
<th>Age</th>
<th>Gender</th>
<th>Blood Group</th>
<th>Phone</th>
<th>Email</th>
<th>City</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['full_name']; ?></td>

<td><?php echo $row['age']; ?></td>

<td><?php echo $row['gender']; ?></td>

<td><?php echo $row['blood_group']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['city']; ?></td>

</tr>

<?php

}

?>

</table>

<?php

    }
    else
    {
        echo "<p align='center' style='color:red;'>No donor found.</p>";
    }
}

?>

</div>

<?php
include("includes/footer.php");
?>