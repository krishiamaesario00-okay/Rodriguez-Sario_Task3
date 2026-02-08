<?php include 'db.php'; ?>
<h2>FIELD Function Output</h2>
<?php
$sql = "SELECT CustomerName, FIELD(City,'Manila','Cebu','Davao') AS CityPosition FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>City Position</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['CityPosition']}</td></tr>";
}
echo "</table>";
?>
