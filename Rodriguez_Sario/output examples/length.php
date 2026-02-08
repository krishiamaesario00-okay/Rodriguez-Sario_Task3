<?php include 'db.php'; ?>
<h2>LENGTH Function Output</h2>
<?php
$sql = "SELECT CustomerName, LENGTH(CustomerName) AS ByteLength FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>Length in bytes</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['ByteLength']}</td></tr>";
}
echo "</table>";
?>
