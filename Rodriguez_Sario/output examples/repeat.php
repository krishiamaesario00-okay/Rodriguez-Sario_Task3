<?php include 'db.php'; ?>
<h2>REPEAT Function Output</h2>
<?php
$sql = "SELECT CustomerName, REPEAT(CustomerName,2) AS RepeatedName FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>Repeated</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['RepeatedName']}</td></tr>";
}
echo "</table>";
?>
