<?php include 'db.php'; ?>
<h2>CHARACTER_LENGTH Function Output</h2>
<?php
$sql = "SELECT CustomerName, CHARACTER_LENGTH(CustomerName) AS NameLength FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>Length</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['NameLength']}</td></tr>";
}
echo "</table>";
?>
