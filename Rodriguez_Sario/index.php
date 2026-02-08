<?php include 'db.php'; ?>

<h1>SQL Functions Demo</h1>

<table border="1" cellpadding="5" cellspacing="0">
<tr>
    <th>SQL Function</th>
    <th>Description</th>
    <th>Example Code</th>
    <th>Example Output</th>
</tr>

<?php
$functions = [
    ["ASCII", "Returns the ASCII value for the specific character", "SELECT ASCII(CustomerName) AS NumCodeOfFirstChar FROM Customers", "ascii.php"],
    ["CHAR_LENGTH", "Returns the length of a string (in characters)", "SELECT CHAR_LENGTH(CustomerName) AS NameLength FROM Customers", "char_length.php"],
    ["CHARACTER_LENGTH", "Returns the length of a string (in characters)", "SELECT CHARACTER_LENGTH(CustomerName) AS NameLength FROM Customers", "character_length.php"],
    ["CONCAT", "Adds two or more expressions together", "SELECT CONCAT(CustomerName, ' - ', City) AS FullInfo FROM Customers", "concat.php"],
    ["CONCAT_WS", "Adds two or more expressions together with separator", "SELECT CONCAT_WS(', ', CustomerName, City, Email) AS FullInfo FROM Customers", "concat_ws.php"],
    ["FIELD", "Returns the index position of a value in a list of values", "SELECT CustomerName, FIELD(City,'Manila','Cebu','Davao') AS CityPosition FROM Customers", "field.php"],
    ["FIND_IN_SET", "Returns the position of a string within a list of strings", "SELECT CustomerName, FIND_IN_SET(City,'Manila,Cebu,Davao') AS CityIndex FROM Customers", "find_in_set.php"],
    ["FORMAT", "Formats a number to a format like '#,###,###.##', rounded to a specified number of decimal places", "SELECT CustomerName, FORMAT(Balance,2) AS FormattedBalance FROM Customers", "format.php"],
    ["INSERT", "Inserts a string within a string at the specified position and for a certain number of characters", "SELECT INSERT(CustomerName,2,3,'XYZ') AS NewName FROM Customers", "insert.php"],
    ["INSTR", "Returns the position of the first occurrence of a string in another string", "SELECT CustomerName, INSTR(CustomerName,'a') AS PositionA FROM Customers", "instr.php"],
    ["LCASE", "Converts a string to lower-case", "SELECT CustomerName, LCASE(CustomerName) AS LowerName FROM Customers", "lcase.php"],
    ["LEFT", "Extracts a number of characters from a string (starting from left)", "SELECT CustomerName, LEFT(CustomerName,3) AS Left3 FROM Customers", "left.php"],
    ["LENGTH", "Returns the length of a string (in bytes)", "SELECT CustomerName, LENGTH(CustomerName) AS ByteLength FROM Customers", "length.php"],
    ["LOCATE", "Returns the position of the first occurrence of a substring in a string", "SELECT CustomerName, LOCATE('a',CustomerName) AS PosA FROM Customers", "locate.php"],
    ["LOWER", "Converts a string to lower-case", "SELECT CustomerName, LOWER(CustomerName) AS LowerName FROM Customers", "lower.php"],
    ["LPAD", "Left-pads a string with another string, to a certain length", "SELECT LPAD(CustomerName,10,'*') AS PaddedName FROM Customers", "lpad.php"],
    ["LTRIM", "Removes leading spaces from a string", "SELECT LTRIM('   ' + CustomerName) AS TrimmedName FROM Customers", "ltrim.php"],
    ["MID", "Extracts a substring from a string (starting at any position)", "SELECT MID(CustomerName,2,3) AS MidName FROM Customers", "mid.php"],
    ["POSITION", "Extracts a substring from a string (starting at any position)", "SELECT POSITION('a' IN CustomerName) AS PosA FROM Customers", "position.php"],
    ["REPEAT", "Repeats a string as many times as specified", "SELECT REPEAT(CustomerName,2) AS RepeatedName FROM Customers", "repeat.php"],
    ["REPLACE", "Replaces all occurrences of a substring within a string, with a new substring", "SELECT REPLACE(CustomerName,'a','X') AS ReplacedName FROM Customers", "replace.php"],
    ["REVERSE", "Reverses a string and returns the result", "SELECT CustomerName, REVERSE(CustomerName) AS ReversedName FROM Customers", "reverse.php"],
    ["RIGHT", "Extracts a number of characters from a string (starting from right)", "SELECT CustomerName, RIGHT(CustomerName,3) AS Right3 FROM Customers", "right.php"],
    ["RPAD", "Right-pads a string with another string, to a certain length", "SELECT RPAD(CustomerName,10,'*') AS PaddedName FROM Customers", "rpad.php"],
    ["RTRIM", "Removes trailing spaces from a string", "SELECT RTRIM(CustomerName) AS TrimmedName FROM Customers", "rtrim.php"],
    ["SPACE", "Returns a string of the specified number of space characters", "SELECT CONCAT(CustomerName,SPACE(5),'End') AS WithSpaces FROM Customers", "space.php"],
    ["STRCMP", "Compares two strings", "SELECT CustomerName, STRCMP(CustomerName,'Alice') AS CompareAlice FROM Customers", "strcmp.php"],
    ["SUBSTR", "Extracts a substring from a string (starting at any position)", "SELECT SUBSTR(CustomerName,2,3) AS SubName FROM Customers", "substr.php"],
    ["SUBSTRING", "Extracts a substring from a string (starting at any position)", "SELECT SUBSTRING(CustomerName,2,3) AS SubName FROM Customers", "substring.php"],
    ["SUBSTRING_INDEX", "Returns a substring of a string before a specified number of delimiter occurs", "SELECT SUBSTRING_INDEX(Email,'@',1) AS NamePart FROM Customers", "substring_index.php"],
    ["TRIM", "Removes leading and trailing spaces from a string", "SELECT TRIM('   '+CustomerName+'   ') AS TrimmedName FROM Customers", "trim.php"],
    ["UCASE", "Converts a string to upper-case", "SELECT CustomerName, UCASE(CustomerName) AS UpperName FROM Customers", "ucase.php"],
    ["UPPER", "Converts a string to upper-case", "SELECT CustomerName, UPPER(CustomerName) AS UpperName FROM Customers", "upper.php"]
];

foreach($functions as $func){
    echo "<tr>
        <td>{$func[0]}</td>
        <td>{$func[1]}</td>
        <td><pre>{$func[2]}</pre></td>
        <td><a href='{$func[3]}' target='_self'>View Output</a></td>
    </tr>";
}
?>
</table>
