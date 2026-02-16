<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>NO soupp for you!</title>
</head>
<h1>Mmmmm. soup </h1>
<body>
<?php // Script 7.2 - soups2.php
/* This script creates and prints out an array. */
// Address error management, if you want.

ini_set('display_errors', 1);//let me learn from my mistakes
error_reporting(E_ALL); //show me all the possible problems!

//creathe the array:
$soups= [
	'monday' => 'clam chowder',
	'Tuesday' => 'White Chicken Chili',
	'Wednesday' => 'Vegetarian',
	/* code from the assignment that we did in create an array
	'Thrusday' => 'Posole',
	'Friday' => 'Mole',
	'Saturday' => 'Caldo',
	'Sunday' => 'Vegetarian',*/ 
];

//count and print the current number of elements:
$count1 = count($soups);
print "<p>The soups array origiannly had $count1 elements inside of the array.</p>";

// Add three items to the array:
$soups['Thursday'] = 'Posole';
$soups['Friday'] = 'Mole';
$soups['Saturday'] = 'Albondigas';

//count and print the number of elements again
$count2 = count($soups);
print "<p>After adding 4 more soups , that array now has $count2 elements.</p>";

//print the contents fo the aryy:
print_r($soups);

?>
</body>
</html>