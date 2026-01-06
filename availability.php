<?php
$conn = new mysqli("localhost","root","","blood");
if($conn->connect_error){
    die("Database Connection Failed");
}

$result = $conn->query("SELECT blood_group, units FROM stock");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Blood Stock Table</title>

<style>
body{
    margin:0;
    padding:30px;
    font-family:'Segoe UI', sans-serif;
    background:
        linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
        url("blood_5.jpg") no-repeat center center fixed;
    background-size:cover;
}
        /* ===== NAVBAR (FIXED & CLEAN) ===== */
.navbar{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:60px;
    background:#d32f2f;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 40px;
    box-sizing:border-box;
    z-index:1000;
    box-shadow:0 2px 8px rgba(0,0,0,0.3);
}

.nav-logo{
    color:#fff;
    font-size:20px;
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
    font-size:15px;
    font-weight:500;
}

.nav-links li a:hover,
.nav-links li a.active{
    text-decoration:underline;
}

/* PUSH CONTENT BELOW FIXED NAVBAR */
body{
    padding-top:90px;
}



h2{
    text-align:center;
    color:#fff;
    margin-bottom:30px;
}

/* ===== TABLE STYLES ===== */
.table-container{
    max-width:800px;
    margin:auto;
    background:rgba(255,255,255,0.95);
    border-radius:15px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#c0392b;
    color:#fff;
    padding:14px;
    font-size:16px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
    font-size:15px;
}

.available{color:#27ae60;font-weight:bold;}
.low{color:#f39c12;font-weight:bold;}
.empty{color:#e74c3c;font-weight:bold;}
</style>
</head>

<body>
<div class="navbar">
    <div class="nav-logo">🩸 AP Blood Bank System</div>
    <ul class="nav-links">
        <li><a href="home.php" class="active">Home</a></li>
        <li><a href="location.php">Live Donors List</a></li>
    </ul>
</div>


<h2>🩸 Blood Stock Availability</h2>

<div class="table-container">
<table>
<tr>
    <th>Blood Group</th>
    <th>Units</th>
    <th>Status</th>
</tr>

<?php while($row = $result->fetch_assoc()):
    $units = $row['units'];
    if($units > 10){
        $status = "Available";
        $class = "available";
    }elseif($units > 0){
        $status = "Low Stock";
        $class = "low";
    }else{
        $status = "Out of Stock";
        $class = "empty";
    }
?>
<tr>
    <td><?= htmlspecialchars($row['blood_group']) ?></td>
    <td><?= $units ?></td>
    <td class="<?= $class ?>"><?= $status ?></td>
</tr>
<?php endwhile; ?>

</table>
</div>

</body>
</html>
