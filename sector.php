<?php include "includes/header.php"; ?>

<?php
$sector = $_GET['name'] ?? 'Support';
?>

<div class="hero" style="height:300px;background-image:url('images/<?php echo strtolower($sector); ?>.jpg');">
<div class="hero-overlay">
<h1><?php echo $sector; ?> Support</h1>
<p>Connect with verified humanitarian organizations for <?php echo $sector; ?> assistance</p>
</div>
</div>

<div class="container">

<div class="card">

<h2>About <?php echo $sector; ?> Assistance</h2>

<p>
This platform connects individuals and families with verified humanitarian organizations
providing <?php echo strtolower($sector); ?> support.  
All requests are reviewed based on need and eligibility.
</p>

<br>

<h3>Who can request help?</h3>
<ul>
<li>Low-income families</li>
<li>Women and children in need</li>
<li>Persons with disabilities</li>
<li>Emergency or crisis cases</li>
</ul>

<br>

<h3>Privacy & Safety</h3>
<p>
Your information is securely shared only with verified organizations to review your request.
We do not sell or misuse personal data.
</p>

<br><br>

<div style="text-align:center;">
<a href="auth.php?sector=<?php echo $sector; ?>">
<button style="padding:16px 40px;font-size:18px;">
I NEED HELP
</button>
</a>
</div>

</div>
</div>

<?php include "includes/footer.php"; ?>