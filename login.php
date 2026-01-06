<?php
session_start();

$msg = "";

// FIXED LOGIN DETAILS
$fixed_email = "bloodbanksystem@ap.in";
$fixed_pass  = "APBBMS@123";

/* ================= LOGIN ================= */
if (isset($_POST['login'])) {

    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($email === $fixed_email && $password === $fixed_pass) {

        // Store session
        $_SESSION['admin'] = $email;

        // Redirect to admin.php
        header("Location: admin.php");
        exit();

    } else {
        $msg = "❌ Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blood Bank Admin Login</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            height:100vh;
            background:url('blood_4.jpg') no-repeat center center fixed;
            background-size:cover;
        }

        /* ================= NAVBAR ================= */
        .navbar{
            width:100%;
            height:60px;
            background:rgba(211,47,47,0.95);
            color:white;
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:0 40px;
            position:fixed;
            top:0;
            left:0;
            z-index:1000;
            box-shadow:0 2px 8px rgba(0,0,0,0.3);
        }

        .navbar h1{
            font-size:20px;
            letter-spacing:1px;
        }

        .navbar ul{
            list-style:none;
            display:flex;
            gap:20px;
        }

        .navbar ul li{
            cursor:pointer;
            font-size:14px;
        }

        .navbar ul li:hover{
            text-decoration:underline;
        }

        /* ================= LOGIN BOX ================= */
        .container{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding-top:60px;
        }

        .box{
            width:330px;
            padding:25px;
            background:white;
            border-radius:8px;
            box-shadow:0 0 15px rgba(0,0,0,0.3);
            text-align:center;
        }

        .box h2{
            margin-bottom:15px;
            color:#d32f2f;
        }

        input,button{
            width:90%;
            padding:10px;
            margin:10px 0;
            border-radius:30px;
            border:1px solid black;
            outline:none;
        }

        button{
            background:#d32f2f;
            color:white;
            border:none;
            cursor:pointer;
            font-weight:bold;
            transition:0.3s;
        }

        button:hover{
            background:#b71c1c;
        }

        .msg{
            margin-top:10px;
            color:red;
            font-weight:bold;
        }
    </style>
</head>

<body>

<!-- ================= NAV BAR ================= -->
<div class="navbar">
    <h1>AP Blood Bank System</h1>
    <ul>
        <li><a href="home.php"></a>Home</li>
        <li><a href="location.php"></a>Live Donors</li>
        <li><a href="availability.php"></a>Availability</li>
    </ul>
</div>

<!-- ================= LOGIN FORM ================= -->
<div class="container">
    <div class="box">
        <h2>Admin Login</h2>
        <form method="post">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="login">Login</button>
        </form>
        <div class="msg"><?php echo $msg; ?></div>
    </div>
</div>

</body>
</html>
