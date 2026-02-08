<?php include 'db.php'; ?>
<h2>LCASE Function Output</h2>
<?php
$sql = "SELECT CustomerName, LCASE(CustomerName) AS LowerName FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>Lowercase</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['LowerName']}</td></tr>";
}
echo "</table>";
?>
