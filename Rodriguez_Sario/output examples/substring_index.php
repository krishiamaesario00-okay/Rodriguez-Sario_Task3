<?php include 'db.php'; ?>
<h2>SUBSTRING_INDEX Function Output</h2>
<?php
$sql = "SELECT Email, SUBSTRING_INDEX(Email,'@',1) AS NamePart FROM Customers";
$result = $conn->query($sql);

echo "<table border='1'><tr><th>Email</th><th>Before '@'</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr><td>{$row['Email']}</td><td>{$row['NamePart']}</td></tr>";
}
echo "</table>";
?>
