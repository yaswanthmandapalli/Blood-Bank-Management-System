<?php
/* ================= DATABASE CONNECTION ================= */
$conn = new mysqli("localhost","root","","blood");
if($conn->connect_error){
    die("Database Connection Failed");
}

/* ================= AJAX REQUEST FOR DONORS (ALL BLOOD GROUPS, 1 KM) ================= */
if (isset($_GET['ajax']) && $_GET['ajax'] === "donors") {

    $userLat = $_GET['lat'];
    $userLon = $_GET['lon'];

    $stmt = $conn->prepare("
        SELECT name, mobile, email, blood_group,
        (
            6371 * ACOS(
                COS(RADIANS(?)) *
                COS(RADIANS(latitude)) *
                COS(RADIANS(longitude) - RADIANS(?)) +
                SIN(RADIANS(?)) *
                SIN(RADIANS(latitude))
            )
        ) AS distance
        FROM live_donor
        HAVING distance <= 10
        ORDER BY distance
    ");

    $stmt->bind_param("ddd", $userLat, $userLon, $userLat);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 0) {
        echo "<p style='color:red;text-align:center;font-weight:600'>
              No donors found within <b>1 KM</b>
              </p>";
        exit;
    }

    echo "<table>
        <tr>
            <th>Name</th>
            <th>Blood Group</th>
            <th>Mobile</th>
            <th>Email</th>
            <th>Distance (KM)</th>
        </tr>";

    while ($d = $res->fetch_assoc()) {
        echo "<tr>
            <td>{$d['name']}</td>
            <td>{$d['blood_group']}</td>
            <td>{$d['mobile']}</td>
            <td>{$d['email']}</td>
            <td>".round($d['distance'], 3)."</td>
        </tr>";
    }

    echo "</table>";
    exit;
}

/* ================= BLOOD STOCK ================= */
$result = $conn->query("SELECT blood_group, units FROM stock");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Blood Stock Cards</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background:url("blood_5.jpg") no-repeat center center fixed;
    background-size:cover;
}
.navbar{
    position:sticky;
    top:0;
    z-index:1000;
    background:#7a0000;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:14px 35px;
}
.nav-logo{color:#fff;font-size:22px;font-weight:700}
.nav-links{list-style:none;display:flex;gap:25px}
.nav-links a{
    color:#fff;text-decoration:none;
    font-weight:600;padding:8px 18px;
    border-radius:20px;
}
.nav-links a:hover{background:#b30000}

.page{padding:30px}
h2{text-align:center;color:#7a0000}

.card-container{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:25px;
}
.card{
    background:#fff;border-radius:16px;
    padding:25px;text-align:center;
}
.blood{font-size:28px;font-weight:700;color:#c0392b}
.units{font-size:18px;margin:10px 0}
.status{padding:8px 16px;border-radius:20px;color:#fff}
.available{background:#2ecc71}
.low{background:#f39c12}
.empty{background:#e74c3c}

.btn{
    margin-top:15px;padding:10px 20px;
    border:none;border-radius:25px;
    background:#ff416c;color:#fff;
    font-weight:600;cursor:pointer;
}

/* MODAL */
.modal{
    display:none;position:fixed;
    inset:0;background:rgba(0,0,0,.6);
}
.modal-content{
    background:#fff;width:60%;
    margin:8% auto;padding:25px;
    border-radius:14px;
}
.close{float:right;font-size:22px;cursor:pointer}

table{width:100%;border-collapse:collapse;margin-top:15px}
th,td{padding:10px;border-bottom:1px solid #ddd;text-align:center}
</style>
</head>

<body>

<nav class="navbar">
    <div class="nav-logo">🩸 Blood Bank Management System</div>
    <ul class="nav-links">
        <li><a href="home.php">Home</a></li>
        <li><a href="register.php">Register Donor</a></li>
        <li><a href="register_live.php">Live Donor Register</a></li>
        <li><a href="conform.php">Confirm Donor</a></li>
    </ul>
</nav>

<div class="page">
<h2>🩸 Blood Stock Availability</h2>

<div class="card-container">
<?php while($row = $result->fetch_assoc()):
    $units = $row['units'];
    if($units > 10){ $status="Available"; $class="available"; }
    elseif($units > 0){ $status="Low Stock"; $class="low"; }
    else{ $status="Out of Stock"; $class="empty"; }
?>
<div class="card">
    <div class="blood"><?= $row['blood_group'] ?></div>
    <div class="units">Units: <?= $units ?></div>
    <div class="status <?= $class ?>"><?= $status ?></div>

    <!-- 🔴 BUTTON NO LONGER SENDS BLOOD GROUP -->
    <button class="btn" onclick="getLocation()">
        View Live Donors (1 KM)
    </button>
</div>
<?php endwhile; ?>
</div>
</div>

<!-- MODAL -->
<div class="modal" id="donorModal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">✖</span>
        <h3>All Live Donors Within 1 KM</h3>
        <div id="donorData">Fetching location...</div>
    </div>
</div>

<script>
function getLocation(){
    if(navigator.geolocation){
        navigator.geolocation.getCurrentPosition(
            pos => loadDonors(pos.coords.latitude, pos.coords.longitude),
            () => alert("Location access denied")
        );
    }
}

function loadDonors(lat, lon){
    document.getElementById("donorModal").style.display="block";
    fetch(`?ajax=donors&lat=${lat}&lon=${lon}`)
        .then(res => res.text())
        .then(data => {
            document.getElementById("donorData").innerHTML = data;
        });
}

function closeModal(){
    document.getElementById("donorModal").style.display="none";
}
</script>

</body>
</html>
