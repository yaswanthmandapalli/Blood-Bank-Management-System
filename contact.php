        <!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Contact Management | BBMS</title>

<style>
body{
  margin:0;
  font-family:'Segoe UI', sans-serif;
  background:url("blood_2.jpg") no-repeat center center fixed;
  background-size:cover;
}

/* ===== NAVBAR ===== */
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

/* ===== CONTACT CARD ===== */
.contact-box{
  max-width:520px;
  margin:80px auto;
  background:#fff;
  padding:35px;
  border-radius:20px;
  box-shadow:0 20px 40px rgba(0,0,0,.25);
}

h2{
  text-align:center;
  color:#7a0000;
  margin-bottom:25px;
}

.contact-item{
  display:flex;
  align-items:center;
  gap:15px;
  margin:15px 0;
  font-size:16px;
}

.icon{
  font-size:22px;
  color:#7a0000;
}

.footer-note{
  margin-top:25px;
  text-align:center;
  font-size:14px;
  color:#444;
}
</style>
</head>

<body>

<!-- ===== NAVBAR ===== -->
<div class="navbar">
  <div class="nav-logo">🩸 Blood Bank Management System</div>
  <ul class="nav-links">
    <li><a href="home.php">Home</a></li>
    <li><a href="register_live.php">Register as Live Donor</a></li>
    <li><a href="contact.php">Contact</a></li>
  </ul>
</div>

<!-- ===== CONTACT DETAILS ===== -->
<div class="contact-box">
  <h2>📞 Contact BBMS Management</h2>

  <div class="contact-item">
    <div class="icon">👤</div>
    <div><b>Manager:</b> Blood Bank Administrator</div>
  </div>

  <div class="contact-item">
    <div class="icon">📍</div>
    <div><b>Address:</b> Government Blood Bank, Main Road, City, State – 531033</div>
  </div>

  <div class="contact-item">
    <div class="icon">📞</div>
    <div><b>Phone:</b> +91 99999 99999</div>
  </div>

  <div class="contact-item">
    <div class="icon">☎️</div>
    <div><b>Landline:</b> 040-23456789</div>
  </div>

  <div class="contact-item">
    <div class="icon">📧</div>
    <div><b>Email:</b> bloodbanksystem@ap.in</div>
  </div>

  <div class="contact-item">
    <div class="icon">⏰</div>
    <div><b>Working Hours:</b> 24 × 7 Emergency Service</div>
  </div>

  <div class="footer-note">
    For emergency blood requirements, please contact us immediately.
  </div>
</div>

</body>
</html>
