<?php include 'db.php'; ?>
<h2>ASCII Function Output</h2>
<?php
$sql = "SELECT CustomerName, ASCII(CustomerName) AS NumCodeOfFirstChar FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>ASCII</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['NumCodeOfFirstChar']}</td></tr>";
}
echo "</table>";
?>
