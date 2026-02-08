<?php include 'db.php'; ?>
<h2>LEFT Function Output</h2>
<?php
$sql = "SELECT CustomerName, LEFT(CustomerName,3) AS Left3 FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>Left 3 chars</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['Left3']}</td></tr>";
}
echo "</table>";
?>
