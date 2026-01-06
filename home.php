<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Blood Bank Management System</title>

<style>
body{
    margin:0;
    font-family: 'Segoe UI', Arial, sans-serif;
    background: url("blood_2.jpg") no-repeat center center fixed;
    background-size: cover;
}
.navbar{
    background: linear-gradient(90deg, #8b0000, #ff4d4d);
    padding: 15px 50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 10px rgba(0,0,0,0.3);
}
.logo{
    color:white;
    font-size:28px;
    font-weight:700;
    letter-spacing:1px;
}
.nav-links a{
    text-decoration:none;
    color:white;
    margin-left:15px;
    background: rgba(255,255,255,0.2);
    padding:9px 20px;
    border-radius:25px;
    font-weight:600;
    transition:0.3s;
}
.nav-links a:hover{
    background:white;
    color:#b30000;
}
.hero{
    text-align:center;
    padding:90px 20px 70px;
}
.hero h1{
    color:#b30000;
    font-size:44px;
    margin-bottom:15px;
}
.hero p{
    font-size:18px;
    color:#333;
    max-width:750px;
    margin:0 auto 30px;
    line-height:1.6;
}
.hero .btn{
    display:inline-block;
    margin:10px;
    padding:14px 35px;
    background:#b30000;
    color:white;
    border-radius:30px;
    text-decoration:none;
    font-size:17px;
    font-weight:600;
    transition:0.3s;
}
.hero .btn:hover{
    background:#800000;
    transform:scale(1.05);
}
.section-title{
    text-align:center;
    color:#8b0000;
    font-size:32px;
    margin-top:40px;
}
.cards{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    padding:50px 20px;
}
.card{
    background:white;
    width:300px;
    margin:18px;
    padding:30px 22px;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,0.25);
    text-align:center;
    transition:0.3s;
}
.card:hover{
    transform:translateY(-8px);
}
.card h3{
    color:#b30000;
    margin-bottom:10px;
}
.card p{
    color:#333;
    font-size:15.5px;
    line-height:1.5;
}
.card a{
    display:inline-block;
    margin-top:18px;
    text-decoration:none;
    color:white;
    background:#b30000;
    padding:10px 25px;
    border-radius:25px;
    font-weight:600;
}
.card a:hover{
    background:#800000;
}
footer{
    background:#8b0000;
    color:white;
    text-align:center;
    padding:18px;
    font-size:14px;
    letter-spacing:0.5px;
}
@media(max-width:768px){
    .hero h1{
        font-size:32px;
    }
    .navbar{
        flex-direction:column;
        gap:10px;
    }
}
</style>
</head>

<body>

<div class="navbar">
    <div class="logo">🩸 Blood Bank Management System</div>
    <div class="nav-links">
        <a href="register_live.php">Register as Live Donar</a>
        <a href="register.php">Register as Donor</a>
        <a href="contact.php">Contact</a>
        <a href="login.php">Admin Login</a>
    </div>
</div>

<div class="hero">
    <h1>Donate Blood, Save Lives ❤️</h1>
    <p>
        The Blood Bank Management System connects donors, hospitals,
        and patients through a centralized digital platform.
        One donation can save up to three lives.
    </p>
    <a href="register_live.php" class="btn">Become Live Donor</a>
    <a href="availability.php" class="btn">Check Availability</a>
</div>

<h2 class="section-title">How the System Works</h2>

<div class="cards">
    <div class="card">
        <h3>Blood Availability</h3>
        <p>
            Hospitals and users can check real-time blood stock
            with low-stock alerts and search options.
        </p>
        <a href="availability.php">View Stock</a>
    </div>

    <div class="card">
        <h3>Emergency Support</h3>
        <p>
            During emergencies, the system helps quickly identify
            available blood groups and units.
        </p>
        <a href="emergency.php">Help Now</a>
    </div>

    <div class="card">
        <h3>Nearby Donors (5 KM)</h3>
        <p>
            Find available blood donors within a 5 KM radius
            using real-time location-based search.
        </p>
        <a href="location.php">Find Donors</a>
    </div>
</div>

<footer>
    🩸2025 Blood Bank Management System By Yaswanth | Designed for Mini Project | Save Lives 🩸 
</footer>

</body>
</html>
