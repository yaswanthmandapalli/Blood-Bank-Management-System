<?php
include("db.php");

$blood = $_GET['blood'];
$lat = $_GET['lat'];
$lng = $_GET['lng'];

$sql = "SELECT name, blood_group, mobile,
(6371 * acos(
cos(radians($lat)) *
cos(radians(latitude)) *
cos(radians(longitude) - radians($lng)) +
sin(radians($lat)) *
sin(radians(latitude))
)) AS distance
FROM donor
WHERE blood_group='$blood'
HAVING distance <= 5
ORDER BY distance";

$res = mysqli_query($conn, $sql);

$data = [];
while($row = mysqli_fetch_assoc($res)){
    $data[] = $row;
}

echo json_encode($data);
