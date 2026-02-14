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

<h2>Identity Verification</h2>
<p class="subtitle">Complete verification to submit your request securely</p>

<div class="step-bar">
<div class="step active">1</div>
<div class="line"></div>
<div class="step">2</div>
<div class="line"></div>
<div class="step">3</div>
</div>

<form method="POST" enctype="multipart/form-data">

<!-- STEP 1 -->
<div class="form-step active" id="step1">
<label>Full Name</label>
<input type="text" name="name" required>

<label>Phone Number</label>
<input type="text" name="phone" required>

<label>City</label>
<input type="text" name="city" required>

<label>Area / Location</label>
<input type="text" name="location" required>

<button type="button" onclick="nextStep(2)">Continue</button>
</div>

<!-- STEP 2 -->
<div class="form-step" id="step2">
<label>CNIC Front</label>
<input type="file" name="cnic_front" accept="image/*" required>

<label>CNIC Back</label>
<input type="file" name="cnic_back" accept="image/*" required>

<button type="button" onclick="nextStep(3)">Continue</button>
</div>

<!-- STEP 3 -->
<div class="form-step" id="step3">

<h3 style="margin-bottom:5px;">Live Selfie Verification</h3>
<p style="font-size:14px;color:#64748b;margin-bottom:10px;">
For security, you must capture a real-time selfie.
</p>

<video id="video" autoplay style="width:100%;border-radius:10px;margin-bottom:10px;"></video>

<button type="button" onclick="captureSelfie()">Capture Selfie</button>

<canvas id="canvas" style="display:none;"></canvas>
<input type="hidden" name="selfie" id="selfieInput">

<img id="preview" style="width:120px;margin-top:10px;display:none;border-radius:8px;">

<button type="submit" name="register" onclick="return checkSelfie()">
Complete Registration
</button>

</div>

</form>
</div>
</div>

<script>
function nextStep(step){
document.querySelectorAll(".form-step").forEach(e=>e.style.display="none");
document.getElementById("step"+step).style.display="block";

let steps=document.querySelectorAll(".step");
steps.forEach(s=>s.classList.remove("active"));
steps[step-1].classList.add("active");
}

/* CAMERA START */
let video=document.getElementById("video");

if(video){
navigator.mediaDevices.getUserMedia({video:true})
.then(stream=>{
video.srcObject=stream;
})
.catch(()=>{
alert("Camera access is required for verification");
});
}

/* CAPTURE SELFIE */
function captureSelfie(){
let canvas=document.getElementById("canvas");
let ctx=canvas.getContext("2d");

canvas.width=video.videoWidth;
canvas.height=video.videoHeight;
ctx.drawImage(video,0,0);

let data=canvas.toDataURL("image/png");
document.getElementById("selfieInput").value=data;

document.getElementById("preview").src=data;
document.getElementById("preview").style.display="block";
}

/* FORCE SELFIE */
function checkSelfie(){
let selfie=document.getElementById("selfieInput").value;
if(selfie==""){
alert("Please capture your selfie before registration");
return false;
}
return true;
}
</script>

<?php
if(isset($_POST['register'])){

$name=$_POST['name'];
$phone=$_POST['phone'];
$city=$_POST['city'];
$location=$_POST['location'];

$cnic_front=$_FILES['cnic_front']['name'];
$cnic_back=$_FILES['cnic_back']['name'];

move_uploaded_file($_FILES['cnic_front']['tmp_name'],"uploads/".$cnic_front);
move_uploaded_file($_FILES['cnic_back']['tmp_name'],"uploads/".$cnic_back);

/* selfie save */
$selfie=$_POST['selfie'];
$selfie=str_replace('data:image/png;base64,','',$selfie);
$selfie=str_replace(' ','+',$selfie);
$selfieFile="selfie_".time().".png";
file_put_contents("uploads/".$selfieFile,base64_decode($selfie));

$conn->query("INSERT INTO users(name,phone,city,location,cnic_front,cnic_back,selfie)
VALUES('$name','$phone','$city','$location','$cnic_front','$cnic_back','$selfieFile')");

echo "<script>
alert('Verification completed successfully');
window.location='submit_issue.php';
</script>";
}
?>

<?php include "includes/footer.php"; ?>