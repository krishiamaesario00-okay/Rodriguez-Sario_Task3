<?php include 'db.php'; ?>
<h2>REPLACE Function Output</h2>
<?php
$sql = "SELECT CustomerName, REPLACE(CustomerName,'a','X') AS ReplacedName FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>Replaced 'a'</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['ReplacedName']}</td></tr>";
}
echo "</table>";
?>
