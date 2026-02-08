<?php include 'db.php'; ?>
<h2>MID Function Output</h2>
<?php
$sql = "SELECT CustomerName, MID(CustomerName,2,3) AS MidName FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>MID(2,3)</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['MidName']}</td></tr>";
}
echo "</table>";
?>
