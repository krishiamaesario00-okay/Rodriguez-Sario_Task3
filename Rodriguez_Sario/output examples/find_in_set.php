<?php include 'db.php'; ?>
<h2>FIND_IN_SET Function Output</h2>
<?php
$sql = "SELECT CustomerName, FIND_IN_SET(City,'Manila,Cebu,Davao') AS CityIndex FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>City Index</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['CityIndex']}</td></tr>";
}
echo "</table>";
?>
