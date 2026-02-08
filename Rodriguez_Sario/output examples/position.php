<?php include 'db.php'; ?>
<h2>POSITION Function Output</h2>
<?php
$sql = "SELECT CustomerName, POSITION('a' IN CustomerName) AS PosA FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>Position of 'a'</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['PosA']}</td></tr>";
}
echo "</table>";
?>
