<?php include 'db.php'; ?>
<h2>CONCAT Function Output</h2>
<?php
$sql = "SELECT CONCAT(CustomerName, ' - ', City) AS FullInfo FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Full Info</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['FullInfo']}</td></tr>";
}
echo "</table>";
?>
