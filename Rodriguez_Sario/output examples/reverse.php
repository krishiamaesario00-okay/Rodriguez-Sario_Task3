<?php include 'db.php'; ?>
<h2>REVERSE Function Output</h2>
<?php
$sql = "SELECT CustomerName, REVERSE(CustomerName) AS ReversedName FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>Reversed</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['ReversedName']}</td></tr>";
}
echo "</table>";
?>
