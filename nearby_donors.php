<?php
$conn = mysqli_connect("localhost","root","","blood");

$bg  = $_GET['bg'];
$lat = $_GET['lat'];
$lon = $_GET['lon'];

$data = [];

$sql = "
SELECT name,mobile,
(
 6371 * ACOS(
  COS(RADIANS($lat)) *
  COS(RADIANS(latitude)) *
  COS(RADIANS(longitude) - RADIANS($lon)) +
  SIN(RADIANS($lat)) *
  SIN(RADIANS(latitude))
 )
) AS distance
FROM donor
WHERE blood_group='$bg'
HAVING distance<=5
ORDER BY distance
";

$res = mysqli_query($conn,$sql);
while($r=mysqli_fetch_assoc($res)){
    $data[]=$r;
}
echo json_encode($data);
