<?php include 'db.php'; ?>
<h2>LTRIM Function Output</h2>
<?php
$sql = "SELECT LTRIM(CONCAT('   ',CustomerName)) AS TrimmedName FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Trimmed Name</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['TrimmedName']}</td></tr>";
}
echo "</table>";
?>
