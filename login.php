<?php include "includes/header.php"; ?>
<?php include "includes/db.php"; ?>

<?php
session_start();
if(isset($_GET['sector'])){
$_SESSION['sector'] = $_GET['sector'];
}
?>
<div class="auth-bg">

<div class="auth-card">

<h2>Welcome Back</h2>
<p class="subtitle">Login to connect with verified humanitarian organizations</p>

<form method="POST">

<label>Phone Number</label>
<input type="text" name="phone" placeholder="Enter registered phone" required>

<button type="submit" name="login">Secure Login</button>

</form>

<p class="bottom-text">
Don't have account?
<a href="signup.php">Create account</a>
</p>

</div>
</div>

<?php
if(isset($_POST['login'])){
$phone = $_POST['phone'];

$res = $conn->query("SELECT * FROM users WHERE phone='$phone'");
if($res->num_rows > 0){
$row = $res->fetch_assoc();
$_SESSION['user'] = $row['id'];

echo "<script>
alert('Login successful');
window.location='submit_issue.php';
</script>";
}else{
echo "<script>alert('User not found. Please signup first');</script>";
}
}
?>

<?php include "includes/footer.php"; ?>