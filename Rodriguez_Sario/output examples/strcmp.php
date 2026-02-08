<?php include 'db.php'; ?>
<h2>STRCMP Function Output</h2>
<?php
$sql = "SELECT CustomerName, STRCMP(CustomerName,'Alice') AS CompareAlice FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>Compared to 'Alice'</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['CompareAlice']}</td></tr>";
}
echo "</table>";
?>
