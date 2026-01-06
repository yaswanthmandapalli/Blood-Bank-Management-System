<?php
/* ================= DATABASE CONNECTION ================= */
$conn = new mysqli("localhost","root","","blood");
if($conn->connect_error){
    die("Database Connection Failed");
}

/* ================= PHPMailer SETUP ================= */
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require './PHPMailer-master/src/PHPMailer.php';
require './PHPMailer-master/src/SMTP.php';
require './PHPMailer-master/src/Exception.php';

$msg = "";

/* ================= FORM SUBMIT ================= */
if(isset($_POST['remove'])){

    $email      = $_POST['email'];
    $donor_code = $_POST['donor_code'];

    $check = $conn->prepare(
        "SELECT name, email, mobile, donor_code 
         FROM live_donor 
         WHERE email=? AND donor_code=?"
    );
    $check->bind_param("ss",$email,$donor_code);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows === 1){

        $row = $result->fetch_assoc();

        $insert = $conn->prepare(
            "INSERT INTO donated_live (name, email, mobile, donor_code)
             VALUES (?,?,?,?)"
        );
        $insert->bind_param(
            "ssss",
            $row['name'],
            $row['email'],
            $row['mobile'],
            $row['donor_code']
        );

        if($insert->execute()){

            $delete = $conn->prepare(
                "DELETE FROM live_donor WHERE email=? AND donor_code=?"
            );
            $delete->bind_param("ss",$email,$donor_code);

            if($delete->execute()){

                $mail = new PHPMailer(true);
                try{
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'gcoloab@gmail.com';
                    $mail->Password = 'dnimfjezbecxcjjk';
                    $mail->SMTPSecure = 'tls';
                    $mail->Port = 587;

                    $mail->setFrom('gcoloab@gmail.com','Blood Bank');
                    $mail->addAddress($email);

                    $mail->isHTML(true);
                    $mail->Subject = "Thank You for Donating Blood ❤️";
                    $mail->Body = "
                        <h2>Thank You {$row['name']}!</h2>
                        <p><b>You have successfully donated blood.</b></p>
                        <p>You saved a life ❤️</p>
                        <br>
                        <p><b>Blood Bank Team</b></p>
                    ";

                    $mail->send();
                    $msg = "✅ Donation recorded, donor removed, and email sent.";
                }catch(Exception $e){
                    $msg = "⚠️ Donation saved and donor removed, but email failed.";
                }

            }else{
                $msg = "❌ Failed to remove donor from live list.";
            }
        }else{
            $msg = "❌ Failed to store donor in donated_live table.";
        }
    }else{
        $msg = "❌ Invalid Email or Donor Code.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Remove Donor</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background:url("blood_4.jpg") no-repeat center center fixed;
    background-size:cover;
}


/* ===== NAVBAR ===== */
.navbar{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    background:#7a0000;
    box-shadow:0 5px 20px rgba(0,0,0,0.3);
    z-index:1000;
}

.navbar-inner{
    max-width:1600px;
    margin:auto;
    padding:15px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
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
    padding:0;
}

.nav-links li a{
    color:#fff;
    text-decoration:none;
    font-weight:500;
}

.nav-links li a:hover{
    text-decoration:underline;
}

/* ===== CARD ===== */
.card{
    max-width:400px;
    margin:140px auto;
    background:#fff;
    padding:30px;
    border-radius:18px;
    box-shadow:0 25px 45px rgba(0,0,0,0.25);
}
.card h2{
    text-align:center;
    color:#7a0000;
    margin-bottom:20px;
}
input{
    width:95%;
    padding:12px;
    margin:12px 0;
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
    cursor:pointer;
}
button:hover{
    background:#b30000;
}
.msg{
    text-align:center;
    font-weight:600;
    margin-bottom:10px;
}
</style>
</head>

<body>

<!-- ===== NAVBAR ===== -->
<!-- ===== NAVBAR ===== -->
<div class="navbar">
    <div class="navbar-inner">
        <div class="nav-logo">🩸 Blood Bank Management System</div>
        <ul class="nav-links">
            <li><a href="home.php">Home</a></li>
            <li><a href="location.php">Near Donor</a></li>
        </ul>
    </div>
</div>


<div class="card">
    <h2>🩸 Remove Donor</h2>

    <?php if($msg!=""){ ?>
        <div class="msg"><?php echo $msg; ?></div>
    <?php } ?>

    <form method="post">
        <input type="email" name="email" placeholder="Registered Email" required>
        <input type="text" name="donor_code" placeholder="Donor Code" required>
        <button type="submit" name="remove">Remove Donor</button>
    </form>
</div>

</body>
</html>
