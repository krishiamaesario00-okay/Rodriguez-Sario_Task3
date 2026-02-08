<?php include 'db.php'; ?>
<h2>CONCAT_WS Function Output</h2>
<?php
$sql = "SELECT CONCAT_WS(', ', CustomerName, City, Email) AS FullInfo FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Full Info</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['FullInfo']}</td></tr>";
}
echo "</table>";
?>
