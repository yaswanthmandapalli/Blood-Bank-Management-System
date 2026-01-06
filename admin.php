<?php
include("db.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* ================= PHPMailer PATH ================= */
require __DIR__ . '/PHPMailer-master/src/Exception.php';
require __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-master/src/SMTP.php';
/* ================================================ */

$msg = "";

/* ===== Generate Unique Donation Number ===== */
function generateUniqueNumber($blood){
    return "BB-" . $blood . "-" . rand(100000,999999);
}

if(isset($_POST['submit'])){

    $donor_name = $_POST['donor_name'];
    $blood      = $_POST['blood_group'];
    $units      = (int)$_POST['units'];
    $mobile     = $_POST['mobile'];
    $email      = $_POST['email'];

    $unique_number = generateUniqueNumber($blood);

    /* ================= UPDATE STOCK TABLE ================= */
    $check = $conn->prepare(
        "SELECT sno FROM stock WHERE blood_group=?"
    );
    $check->bind_param("s", $blood);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){
        /* Blood group exists → ADD units */
        $update = $conn->prepare(
            "UPDATE stock SET units = units + ? WHERE blood_group=?"
        );
        $update->bind_param("is", $units, $blood);
        $update->execute();
    }else{
        /* New blood group → INSERT */
        $insert = $conn->prepare(
            "INSERT INTO stock (blood_group, units) VALUES (?,?)"
        );
        $insert->bind_param("si", $blood, $units);
        $insert->execute();
    }
    /* ====================================================== */

    /* ================= SAVE DONATION ================= */
    $donate = $conn->prepare(
        "INSERT INTO donated (unique_number, donor_name, blood_group, units)
         VALUES (?,?,?,?)"
    );
    $donate->bind_param("sssi", $unique_number, $donor_name, $blood, $units);
    $donate->execute();
    /* ================================================= */

    /* ================= SEND EMAIL ================= */
    $mail = new PHPMailer(true);
    try{
        $mail->isSMTP();
        $mail->Host       = "smtp.gmail.com";
        $mail->SMTPAuth   = true;
        $mail->Username   = "gcoloab@gmail.com";
        $mail->Password   = "YOUR_GMAIL_APP_PASSWORD";
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom("gcoloab@gmail.com","Blood Bank");
        $mail->addAddress($email,$donor_name);

        $mail->isHTML(true);
        $mail->Subject = "Blood Donation Confirmation";

        $mail->Body = "
        <h2 style='color:#b30000'>🩸 Blood Donation Successful</h2>
        <p>Dear <b>$donor_name</b>,</p>
        <p><b>Blood Group:</b> $blood</p>
        <p><b>Units Donated:</b> $units</p>
        <p><b>Donation Number:</b></p>
        <h3 style='color:#b30000'>$unique_number</h3>
        <p>Thank you for saving a life ❤️</p>
        ";

        $mail->send();
        $msg = "success|Donation saved & stock updated successfully.";

    }catch(Exception $e){
        $msg = "warning|Donation saved & stock updated, but email failed.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel | Blood Bank</title>

<style>
*{box-sizing:border-box;font-family:Segoe UI,Arial}
body{
    margin:0;
    background:linear-gradient(135deg,#ffcccc,#ffe6e6);
    padding-top:70px;
}

/* ===== NAVBAR ===== */
.navbar{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:60px;
    background:linear-gradient(135deg,#b30000,#ff3333);
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 30px;
    color:#fff;
    z-index:1000;
}
.navbar .logo{
    font-size:20px;
    font-weight:bold;
}
.navbar ul{
    list-style:none;
    display:flex;
    gap:20px;
    margin:0;
    padding:0;
}
.navbar ul li a{
    color:#fff;
    text-decoration:none;
    font-weight:500;
}
.navbar ul li a:hover{
    text-decoration:underline;
}

/* ===== FORM CARD ===== */
.container{
    width:420px;
    margin:70px auto;
    background:#fff;
    padding:30px;
    border-radius:18px;
    box-shadow:0 12px 30px rgba(0,0,0,0.15);
}
h2{
    text-align:center;
    color:#b30000;
    margin-bottom:20px;
}
input,select{
    width:100%;
    padding:12px 15px;
    margin:10px 0;
    border-radius:30px;
    border:1px solid #ccc;
}
button{
    width:100%;
    padding:12px;
    margin-top:15px;
    background:linear-gradient(135deg,#b30000,#ff3333);
    color:#fff;
    border:none;
    border-radius:30px;
    font-size:16px;
    cursor:pointer;
}
button:hover{transform:scale(1.04)}

.msg{
    text-align:center;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    font-weight:bold;
}
.msg.success{background:#e6ffe6;color:#006600}
.msg.warning{background:#fff3cd;color:#856404}
</style>
</head>

<body>

<!-- ===== NAVBAR ===== -->
<div class="navbar">
    <div class="logo">🩸 Blood Bank Admin</div>
    <ul>
        <li><a href="availability.php">Stock</a></li>
        <li><a href="home.php">Logout</a></li>
    </ul>
</div>

<div class="container">
<h2>🩸 Insert Blood Donation</h2>

<?php
if($msg!=""){
    list($type,$text)=explode("|",$msg);
    echo "<div class='msg $type'>$text</div>";
}
?>

<form method="post">
    <input type="text" name="donor_name" placeholder="Donor Name" required>
    <input type="email" name="email" placeholder="Donor Email" required>
    <input type="text" name="mobile" placeholder="Mobile Number" required>

    <select name="blood_group" required>
        <option value="">Select Blood Group</option>
        <option>A+</option><option>A-</option>
        <option>B+</option><option>B-</option>
        <option>O+</option><option>O-</option>
        <option>AB+</option><option>AB-</option>
    </select>

    <input type="number" name="units" min="1" placeholder="Units Donated" required>

    <button name="submit">Save Donation</button>
</form>
</div>

</body>
</html>

