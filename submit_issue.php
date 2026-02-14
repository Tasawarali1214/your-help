<?php
session_start();
include "includes/header.php";
include "includes/db.php";
include "includes/mail.php";

if(!isset($_SESSION['user'])){
header("Location: login.php");
exit();
}

$user_id = $_SESSION['user'];
?>

<div class="container">
<div class="card">
<h2>Submit Your Issue</h2>

<form method="POST" enctype="multipart/form-data">

<label>Select Sector</label>
<select name="sector" required>
<option>Health</option>
<option>Food</option>
<option>Women Empowerment</option>
<option>Disability Support</option>
<option>Shelter</option>
<option>Child Protection</option>
<option>Emergency</option>
<option>Education</option>
<option>WASH</option>
</select>

<label>Describe Your Problem</label>
<textarea name="issue" required></textarea>

<label>Upload Proof (optional)</label>
<input type="file" name="proof">

<button type="submit" name="send">Submit Issue</button>

</form>
</div>
</div>

<?php

if(isset($_POST['send'])){

$sector = mysqli_real_escape_string($conn, $_POST['sector']);
$issue = mysqli_real_escape_string($conn, $_POST['issue']);

$proof = $_FILES['proof']['name'];
move_uploaded_file($_FILES['proof']['tmp_name'],"uploads/".$proof);

// save submission
$conn->query("INSERT INTO submissions(user_id,sector,issue,attachment)
VALUES('$user_id','$sector','$issue','$proof')");


// GET USER INFO
$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();

$name = $user['name'];
$phone = $user['phone'];
$city = $user['city'];
$location = $user['location'];

// GET NGO EMAILS BASED ON SECTOR
$ngos = $conn->query("SELECT * FROM ngos WHERE sector='$sector'");

while($ngo = $ngos->fetch_assoc()){

$to = $ngo['email'];
$subject = "New Assistance Request - $sector";

$message = "
New user issue received:

Name: $name
Phone: $phone
City: $city
Location: $location

Sector: $sector
Issue: $issue
";

$headers = "From: system@localhost";

sendNGOEmail($to,$subject,$message);
}

echo "<script>
alert('Your request sent to NGO successfully');
window.location='index.php';
</script>";

}

include "includes/footer.php";
?>