<?php include 'db.php'; ?>
<h2>TRIM Function Output</h2>
<?php
$sql = "SELECT TRIM(CONCAT('   ',CustomerName,'   ')) AS TrimmedName FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Trimmed Name</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['TrimmedName']}</td></tr>";
}
echo "</table>";
?>
