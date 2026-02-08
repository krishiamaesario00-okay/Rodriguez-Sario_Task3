<?php include 'db.php'; ?>
<h2>INSERT Function Output</h2>
<?php
$sql = "SELECT CustomerName, INSERT(CustomerName,2,3,'XYZ') AS NewName FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>New Name</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['NewName']}</td></tr>";
}
echo "</table>";
?>
