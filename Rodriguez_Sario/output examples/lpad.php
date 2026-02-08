<?php include 'db.php'; ?>
<h2>LPAD Function Output</h2>
<?php
$sql = "SELECT CustomerName, LPAD(CustomerName,10,'*') AS PaddedName FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>Left Padded</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['PaddedName']}</td></tr>";
}
echo "</table>";
?>
