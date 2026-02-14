<?php
session_start();
include "includes/db.php";
include "includes/header.php";

if(!isset($_SESSION['user'])){
header("Location: login.php");
exit();
}

$user_id = $_SESSION['user'];
$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();
?>

<div class="container">

<div class="card">
<h2>Welcome, <?php echo $user['name']; ?> 👋</h2>
<p>Your humanitarian support dashboard</p>
</div>

<div class="card">
<h3>Your Profile</h3>
<p><b>Phone:</b> <?php echo $user['phone']; ?></p>
<p><b>City:</b> <?php echo $user['city']; ?></p>
<p><b>Location:</b> <?php echo $user['location']; ?></p>
</div>

<div class="card">
<h3>Actions</h3>

<a href="submit_issue.php">
<button>Report New Issue</button>
</a>

<a href="logout.php">
<button style="background:red;">Logout</button>
</a>

</div>

</div>

<?php include "includes/footer.php"; ?>