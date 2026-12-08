<?php
$students=array("Suha","Aami","Ravi","Paru");
echo "Array before sorting:";
print_r "$students"
echo "<br>"
asort($students);
echo "<h3>Array after sorting in Ascending order:</h3";
print_r "$students";
echo "<br>";
arsort($students);
echo "<h3>Array after sorting in Descending order:</h3>";
print_r "$students";
echo "<br>";
?>
