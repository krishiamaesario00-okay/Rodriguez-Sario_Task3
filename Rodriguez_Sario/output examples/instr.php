<?php include 'db.php'; ?>
<h2>INSTR Function Output</h2>
<?php
$sql = "SELECT CustomerName, INSTR(CustomerName,'a') AS PositionA FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>Position of 'a'</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['PositionA']}</td></tr>";
}
echo "</table>";
?>
