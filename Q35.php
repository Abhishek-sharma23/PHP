<?php
$str= "welcome to dezyne ecole college";
echo "--------------- ORIGINAL STRING ---------------<BR> --> ".$str."<br>";
echo "<br>a) Transform a string all uppercase letters.<BR> --> ".strtoupper($str)."<br>";
echo "<br>b) Transform a string all lowercase letters.<BR> --> ".strtolower($str)."<br>";
echo "<br>c) Make a string's first character uppercase.<BR> --> ".ucfirst($str)."<br>";
echo "<br>d) Make a string's first character of all the words uppercase.<BR> --> ".ucwords($str)."<br>";
?>