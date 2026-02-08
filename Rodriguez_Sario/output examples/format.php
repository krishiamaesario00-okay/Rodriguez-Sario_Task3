<?php include 'db.php'; ?>
<h2>FORMAT Function Output</h2>
<?php
$sql = "SELECT CustomerName, FORMAT(Balance,2) AS FormattedBalance FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>Balance</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['FormattedBalance']}</td></tr>";
}
echo "</table>";
?>
