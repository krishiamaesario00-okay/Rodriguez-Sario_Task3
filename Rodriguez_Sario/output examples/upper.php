<?php include 'db.php'; ?>
<h2>UPPER Function Output</h2>
<?php
$sql = "SELECT CustomerName, UPPER(CustomerName) AS UpperName FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>Uppercase</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['UpperName']}</td></tr>";
}
echo "</table>";
?>
