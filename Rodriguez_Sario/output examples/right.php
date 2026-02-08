<?php include 'db.php'; ?>
<h2>RIGHT Function Output</h2>
<?php
$sql = "SELECT CustomerName, RIGHT(CustomerName,3) AS Right3 FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Customer Name</th><th>Right 3 chars</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['CustomerName']}</td><td>{$row['Right3']}</td></tr>";
}
echo "</table>";
?>
