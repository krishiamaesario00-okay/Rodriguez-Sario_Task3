<?php include 'db.php'; ?>
<h2>RPAD Function Output</h2>
<?php
$sql = "SELECT CustomerName, RPAD(CustomerName,10,'*') AS PaddedName FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>Right Padded</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['PaddedName']}</td></tr>";
}
echo "</table>";
?>
