<?php
include("db.php");
$msg = "";

if(isset($_POST['submit'])){

    $name     = $_POST['name'];
    $blood    = $_POST['blood_group'];
    $units    = $_POST['units'];
    $hospital = $_POST['hospital'];
    $address  = $_POST['address'];
    $contact  = $_POST['contact'];
    $email    = $_POST['email'];

    $folder = "proofs/";

    if(!is_dir($folder)){
        mkdir($folder,0777,true);
    }

    $fileName = $_FILES['proof']['name'];
    $fileTmp  = $_FILES['proof']['tmp_name'];
    $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    $allowed = ['pdf','jpg','jpeg','png'];

    if(in_array($fileExt,$allowed)){

        $newFile = time()."_".$fileName;
        $path = $folder.$newFile;

        if(move_uploaded_file($fileTmp,$path)){

            $sql = "INSERT INTO emergency_requests
            (patient_name,blood_group,units,hospital,address,contact,email,proof_file)
            VALUES
            ('$name','$blood','$units','$hospital','$address','$contact','$email','$newFile')";

            if(mysqli_query($conn,$sql)){
                $msg = "✅ Emergency request submitted successfully";
            }else{
                $msg = "❌ Database error";
            }

        }else{
            $msg = "❌ File upload failed";
        }

    }else{
        $msg = "❌ Only PDF / JPG / PNG allowed";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Emergency Blood Request</title>

<style>
body{
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', sans-serif;
    background: url("blood_3.jpg") no-repeat center center fixed;
    background-size: cover;
}
.navbar{
    background:linear-gradient(90deg,#8b0000,#ff4d4d);
    padding:15px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.logo{color:white;font-size:24px;font-weight:bold}
.navbar a{
    color:white;
    text-decoration:none;
    margin-left:15px;
    background:rgba(255,255,255,0.2);
    padding:8px 18px;
    border-radius:20px;
}
.container{
    width:420px;
    margin:60px auto;
    background:white;
    padding:30px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}
h2{text-align:center;color:#b30000}
input,select{
    width:95%;
    padding:12px;
    margin:10px 0;
    border-radius:10px;
    border:1px solid #ccc;
}
button{
    width:100%;
    padding:12px;
    background:#b30000;
    color:white;
    border:none;
    border-radius:25px;
    font-size:16px;
    font-weight:bold;
}
.msg{text-align:center;color:green;font-weight:bold}
</style>
</head>

<body>

<div class="navbar">
    <div class="logo">🩸 Blood Bank Emergency</div>
    <div>
        <a href="availability.php">Availability</a>
        <a href="home.php">Logout</a>
    </div>
</div>

<div class="container">
<h2>Emergency Blood Request</h2>

<?php if($msg!=""){ echo "<div class='msg'>$msg</div>"; } ?>

<form method="post" enctype="multipart/form-data">

Patient Name:
<input type="text" name="name" required>

Select Blood Group:
<select name="blood_group" required>
<option value="">Select Blood Group</option>
<option>A+</option><option>A-</option>
<option>B+</option><option>B-</option>
<option>O+</option><option>O-</option>
<option>AB+</option><option>AB-</option>
</select>

Units Required:
<input type="number" name="units" min="1" required>

Hospital Name:
<input type="text" name="hospital" required>

Hospital / Patient Address:
<input type="text" name="address" required>

Mobile Number:
<input type="text" name="contact" required>

Email Address:
<input type="email" name="email" required>

Choose file as Proof:
<input type="file" name="proof" accept=".pdf,.jpg,.jpeg,.png" required>

<button type="submit" name="submit">Submit Emergency Request</button>

</form>
</div>

</body>
</html>
