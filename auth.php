<?php include "includes/header.php"; ?>

<?php
$sector = $_GET['sector'] ?? 'Support';
?>

<div class="hero" style="height:260px;background-image:url('images/<?php echo strtolower($sector); ?>.jpg');">
<div class="hero-overlay">
<h1><?php echo $sector; ?> Assistance</h1>
<p>Please login or create account to submit your request</p>
</div>
</div>

<div class="container">

<div class="card" style="text-align:center;max-width:750px;margin:auto;">

<h2>Secure Request Submission</h2>

<p style="font-size:17px;color:#555;margin-top:10px;">
To connect you with verified humanitarian organizations,  
we require a verified account for security and authenticity.
</p>

<br>

<div class="auth-buttons">

<a href="login.php?sector=<?php echo $sector; ?>" class="btn-login">Login</a>
<a href="signup.php?sector=<?php echo $sector; ?>" class="btn-signup">Create Account</a>

</div>
<br><br>

<p style="font-size:14px;color:#777;">
Your information is protected and only shared with verified NGOs.
</p>

</div>

</div>

<?php include "includes/footer.php"; ?>