<?php
/* ================= DATABASE CONNECTION ================= */
$conn = mysqli_connect("localhost","root","","blood");
if(!$conn){
    die("Database Connection Error");
}

/* ================= PHPMailer SETUP ================= */
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer-master/src/Exception.php';
require __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-master/src/SMTP.php';

$msg = "";

/* ================= GENERATE UNIQUE DONOR CODE ================= */
function generateDonorCode($conn){
    do{
        $code = "DONOR".strtoupper(bin2hex(random_bytes(3)));
        $check = mysqli_query(
            $conn,
            "SELECT id FROM live_donor WHERE donor_code='$code'"
        );
    }while(mysqli_num_rows($check) > 0);
    return $code;
}

/* ================= REGISTRATION LOGIC ================= */
if(isset($_POST['register'])){

    $name    = $_POST['name'];
    $age     = $_POST['age'];
    $gender  = $_POST['gender'];
    $blood   = $_POST['blood_group'];
    $mobile  = $_POST['mobile'];
    $email   = $_POST['email'];
    $address = $_POST['address'];

    /* SAFE LOCATION FETCH */
    $latitude  = $_POST['latitude']  ?? null;
    $longitude = $_POST['longitude'] ?? null;

    if($latitude === null || $longitude === null){
        $msg = "❌ Please allow location access to register.";
    }else{

        /* CHECK DUPLICATE */
        $check = mysqli_query(
            $conn,
            "SELECT id FROM live_donor WHERE email='$email' OR mobile='$mobile'"
        );

        if(mysqli_num_rows($check) > 0){
            $msg = "❌ Email or Mobile already registered";
        }else{

            $donor_code = generateDonorCode($conn);

            $sql = "
            INSERT INTO live_donor
            (donor_code,name,age,gender,blood_group,mobile,email,address,latitude,longitude)
            VALUES
            ('$donor_code','$name','$age','$gender','$blood','$mobile','$email','$address','$latitude','$longitude')
            ";

            if(mysqli_query($conn,$sql)){

                /* SEND EMAIL */
                $mail = new PHPMailer(true);
                try{
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'gcoloab@gmail.com';
                    $mail->Password   = 'dnimfjezbecxcjjk';
                    $mail->SMTPSecure = 'tls';
                    $mail->Port       = 587;

                    $mail->setFrom('gcoloab@gmail.com','Blood Bank');
                    $mail->addAddress($email,$name);

                    $mail->isHTML(true);
                    $mail->Subject = "🩸 Donor Registration Successful";

                    $mail->Body = "
                        <div style='font-family:Segoe UI'>
                        <h2 style='color:#7a0000'>🩸 Donor Registration Successful</h2>
                        <p>Dear <b>$name</b>,</p>
                        <p>You are registered as a <b>Live Blood Donor</b>.</p>
                        <p><b>Donor Code:</b>
                        <span style='color:red;font-size:18px'>$donor_code</span></p>
                        <p>Thank you for saving lives 🙏</p>
                        </div>
                    ";

                    $mail->send();
                    $msg = "✅ Registration successful. Donor Code sent to $email";

                }catch(Exception $e){
                    $msg = "✅ Registered successfully, but email failed";
                }

            }else{
                $msg = "❌ Registration failed";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Donor Registration</title>

<style>
body{
  margin:0;
  font-family:'Segoe UI', sans-serif;
  background:url("blood_2.jpg") no-repeat center center fixed;
  background-size:cover;
}
.navbar{
    position:fixed;
    top:0;
    width:100%;
    background:linear-gradient(135deg,#7a0000,#b30000);
    z-index:1000;
}
.navbar-inner{
    max-width:1600px;
    margin:auto;
    padding:5px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.nav-logo{color:#fff;font-size:22px;font-weight:700}
.nav-links{list-style:none;display:flex;gap:30px}
.nav-links a{color:#fff;text-decoration:none}
.form-box{
  max-width:450px;
  margin:80px auto;
  background:#fff;
  padding:30px;
  border-radius:18px;
  box-shadow:0 20px 40px rgba(0,0,0,.25);
}
h2{text-align:center;color:#7a0000}
input,select,textarea{
  width:95%;padding:12px;margin:10px 0;border-radius:8px;border:1px solid #000;
}
button{
  width:100%;padding:12px;border:none;border-radius:25px;
  background:#7a0000;color:#fff;font-size:16px;
}
.msg{text-align:center;font-weight:600}
</style>
</head>

<body>

<div class="navbar">
  <div class="navbar-inner">
    <div class="nav-logo">🩸 Blood Bank Management System</div>
    <ul class="nav-links">
      <li><a href="home.php">Home</a></li>
      <li><a href="location.php">Near Donor</a></li>
    </ul>
  </div>
</div>
<div class="form-box">
<h2>🩸 Donor Registration</h2>
<div class="msg"><?php echo $msg; ?></div>

<form method="post" onsubmit="return checkLocation();">

<input type="text" name="name" placeholder="Full Name" required>
<input type="number" name="age" placeholder="Age" required>

<select name="gender" required>
<option value="">Select Gender</option>
<option>Male</option><option>Female</option><option>Other</option>
</select>

<select name="blood_group" required>
<option value="">Blood Group</option>
<option>A+</option><option>A-</option>
<option>B+</option><option>B-</option>
<option>AB+</option><option>AB-</option>
<option>O+</option><option>O-</option>
</select>

<input type="text" name="mobile" placeholder="Mobile Number" required>
<input type="email" name="email" placeholder="Email" required>
<textarea name="address" placeholder="Address" required></textarea>

<input type="hidden" name="latitude" id="latitude">
<input type="hidden" name="longitude" id="longitude">

<button type="submit" name="register">Register</button>
</form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function(){
    if(navigator.geolocation){
        navigator.geolocation.getCurrentPosition(
            function(pos){
                document.getElementById("latitude").value  = pos.coords.latitude;
                document.getElementById("longitude").value = pos.coords.longitude;
            },
            function(){
                alert("Please allow location access.");
            }
        );
    }
});

function checkLocation(){
    if(
        document.getElementById("latitude").value === "" ||
        document.getElementById("longitude").value === ""
    ){
        alert("Location not detected.");
        return false;
    }
    return true;
}
</script>

</body>
</html>
