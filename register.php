<?php
/* ================= DATABASE CONNECTION ================= */
$conn = new mysqli("localhost","root","","blood");
if($conn->connect_error){
    die("Database Connection Error");
}

/* ================= PHPMailer SETUP ================= */
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer-master/src/Exception.php';
require __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-master/src/SMTP.php';

$msg = "";

/* ================= REGISTRATION LOGIC ================= */
if(isset($_POST['register'])){

    $name    = trim($_POST['name']);
    $age     = (int)$_POST['age'];
    $gender  = $_POST['gender'];
    $blood   = $_POST['blood_group'];
    $mobile  = trim($_POST['mobile']);
    $email   = trim($_POST['email']);
    $address = trim($_POST['address']);

    /* ===== AGE VALIDATION ===== */
    if($age < 18){
        $msg = "❌ You must be at least 18 years old to register";
    }else{

        /* ===== DUPLICATE CHECK ===== */
        $check = $conn->prepare(
            "SELECT id FROM register WHERE email=? OR mobile=?"
        );
        $check->bind_param("ss", $email, $mobile);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0){
            $msg = "❌ Email or Mobile already registered";
        }else{

            /* ===== INSERT DATA (NO PASSWORD) ===== */
            $insert = $conn->prepare(
                "INSERT INTO register
                (name, age, gender, blood_group, mobile, email, address)
                VALUES (?,?,?,?,?,?,?)"
            );

            $insert->bind_param(
                "sisssss",
                $name,
                $age,
                $gender,
                $blood,
                $mobile,
                $email,
                $address
            );

            if($insert->execute()){

                /* ===== SEND EMAIL ===== */
                $mail = new PHPMailer(true);

                try{
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'gcoloab@gmail.com';
                    $mail->Password   = 'dnimfjezbecxcjjk'; // Gmail App Password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port       = 587;

                    $mail->setFrom('gcoloab@gmail.com','Blood Bank');
                    $mail->addAddress($email, $name);

                    $mail->isHTML(true);
                    $mail->Subject = "Donor Registration Successful";

                    $mail->Body = "
                        <h2>Thank you for registering as a donor</h2>
                        <p><b>Name:</b> $name</p>
                        <p><b>Blood Group:</b> $blood</p>
                        <p><b>Mobile:</b> $mobile</p>
                        <p><b>Email:</b> $email</p>
                        <hr>
                        <p style='color:green'><b>Your contribution can save lives!</b></p>
                    ";

                    $mail->send();
                    $msg = "✅ Registration successful. Confirmation email sent.";

                }catch(Exception $e){
                    $msg = "✅ Registered successfully, but email failed.";
                }

            }else{
                $msg = "❌ Registration failed. Try again.";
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
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:15px 40px;
  background:#7a0000;
}
.nav-logo{
  color:#fff;
  font-size:22px;
  font-weight:700;
}
.nav-links{
  list-style:none;
  display:flex;
  gap:25px;
  margin:0;
}
.nav-links li a{
  color:#fff;
  text-decoration:none;
}
.form-box{
  max-width:450px;
  margin:60px auto;
  background:#fff;
  padding:30px;
  border-radius:18px;
  box-shadow:0 20px 40px rgba(0,0,0,.25);
}
h2{
  text-align:center;
  color:#7a0000;
}
input,select,textarea{
  width:95%;
  padding:12px;
  margin:10px 0;
  border-radius:8px;
  border:1px solid #000;
}
button{
  width:100%;
  padding:12px;
  border:none;
  border-radius:25px;
  background:#7a0000;
  color:#fff;
  font-size:16px;
}
.msg{
  text-align:center;
  font-weight:600;
}
</style>
</head>

<body>

<div class="navbar">
  <div class="nav-logo">🩸 Blood Bank Management System</div>
  <ul class="nav-links">
    <li><a href="home.php">Home</a></li>
    <li><a href="register_live.php">Register as Live Donor</a></li>
    <li><a href="contact.php">Contact</a></li>
  </ul>
</div>

<div class="form-box">
<h2>🩸 Donor Registration</h2>

<div class="msg"><?php echo $msg; ?></div>

<form method="post">
<input type="text" name="name" placeholder="Full Name" required>
<input type="number" name="age" placeholder="Age" required>

<select name="gender" required>
 <option value="">Select Gender</option>
 <option>Male</option>
 <option>Female</option>
 <option>Other</option>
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

<button type="submit" name="register">Register</button>
</form>
</div>

</body>
</html>
