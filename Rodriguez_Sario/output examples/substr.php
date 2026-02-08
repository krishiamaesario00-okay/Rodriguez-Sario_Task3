<?php include 'db.php'; ?>
<h2>SUBSTR Function Output</h2>
<?php
$sql = "SELECT CustomerName, SUBSTR(CustomerName,2,3) AS SubName FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>SUBSTR(2,3)</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['SubName']}</td></tr>";
}
echo "</table>";
?>
