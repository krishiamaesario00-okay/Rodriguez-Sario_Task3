<?php include 'db.php'; ?>
<h2>SPACE Function Output</h2>
<?php
$sql = "SELECT CONCAT(CustomerName,SPACE(5),'End') AS WithSpaces FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>With Spaces</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['WithSpaces']}</td></tr>";
}
echo "</table>";
?>
