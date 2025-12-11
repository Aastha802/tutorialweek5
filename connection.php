<?php
echo "<h2>PHP Basics - Part 2: Complete Tutorial Exercises</h2>";

/* PART 1: FUNCTIONS */

echo "<h3>Exercise 1.1: greetUser()</h3>";

/*
    Function greetUser()
    - Accepts a name
    - Returns a welcome message
*/
function greetUser($name) {
    return "Hello, $name! Welcome to PHP.";
}
echo greetUser("Astha") . "<br><br>";



echo "<h3>Exercise 1.2: calculateArea()</h3>";

/*
    Function calculateArea()
    - Accepts length and width
    - Returns area
*/
function calculateArea($length, $width) {
    return $length * $width;
}

echo "Area (5 x 10) = " . calculateArea(5, 10) . "<br><br>";



echo "<h3>Exercise 1.3: Variable Scope</h3>";

$globalVar = "I am global";

/*
    Demonstration without using 'global' keyword
    - This will NOT work because local scope does not access global scope
*/
function scopeTest1() {
    echo "Inside function (without global): ";
    echo $globalVar;  
}
scopeTest1();

echo "<br>";

/*
    Using 'global' keyword
    - Allows function to use global variable
*/
function scopeTest2() {
    global $globalVar;
    echo "Inside function (with global): $globalVar";
}
scopeTest2();

echo "<br><br>";



/* PART 2: STRING HANDLING */

echo "<h3>Exercise 2.1: String Functions</h3>";

$str = "Full Stack Development with PHP";

/* Basic string function examples */
echo "Length: " . strlen($str) . "<br>";
echo "Word Count: " . str_word_count($str) . "<br>";
echo "Reverse: " . strrev($str) . "<br>";
echo "Position of 'PHP': " . strpos($str, "PHP") . "<br>";
echo "Replace 'PHP' with 'JavaScript': " . str_replace("PHP", "JavaScript", $str) . "<br><br>";



echo "<h3>Exercise 2.2: explode() and implode()</h3>";

$fruits = "apple,banana,grape,orange";

/* explode() converts string → array */
$fruitArray = explode(",", $fruits);

echo "Fruits:<br>";
foreach ($fruitArray as $f) {
    echo $f . "<br>";
}

echo "<br>Joined: " . implode(" | ", $fruitArray) . "<br><br>";



echo "<h3>Exercise 2.3: String Security</h3>";

/* Simulated user input containing JavaScript */
$userInput = "<script>alert('hack');</script> Welcome";

/* htmlspecialchars() prevents script execution */
$safe = htmlspecialchars($userInput);

echo "Original: $userInput<br>";
echo "Safe output: $safe<br><br>";

/* trim() removes spaces */
$text = "  Hello World  ";
echo "Before trim: '$text'<br>";
echo "After trim: '" . trim($text) . "'<br><br>";



/* PART 3: FILE HANDLING */

echo "<h3>Exercise 3.1: Create and Write File</h3>";

/* Create file note.txt and write into it */
$file = fopen("note.txt", "w");
fwrite($file, "This is line 1.\n");
fwrite($file, "This is line 2.\n");
fclose($file);

echo "note.txt created and written.<br><br>";



echo "<h3>Exercise 3.2: Read Full File</h3>";

/* Read full content */
$file = fopen("note.txt", "r");
$content = fread($file, filesize("note.txt"));
fclose($file);

echo nl2br($content) . "<br><br>";



echo "<h3>Exercise 3.3: Read Line by Line</h3>";

$file = fopen("note.txt", "r");

/* Read until end of file */
while (!feof($file)) {
    echo fgets($file) . "<br>";
}

fclose($file);
echo "<br>";



echo "<h3>Exercise 3.4: Append to File</h3>";

/* Append new text */
$file = fopen("note.txt", "a");
fwrite($file, "Appended via PHP tutorial.\n");
fclose($file);

/* Display updated content */
$file = fopen("note.txt", "r");
echo nl2br(fread($file, filesize("note.txt")));
fclose($file);

echo "<br><br>";



/* PART 4: INCLUDE & ERROR HANDLING */

echo "<h3>Exercise 4.1: include & require (Simulation)</h3>";

echo "Create files:<br>
- header.php (contains a heading)<br>
- footer.php (contains a footer)<br>
- main index.php uses require/include<br><br>";

echo "Example:<br><code>
require 'header.php';<br>
echo 'Page Content';<br>
include 'footer.php';
</code><br><br>";



echo "<h3>Exercise 4.2: Error Handling with die()</h3>";

/* Simulate missing file (commented to avoid stopping script) */
/*
require("config.php") or die("Required file not found. Contact admin.");
*/

echo "die() example prepared (disabled to prevent stopping this script).<br><br>";



echo "<h3>Exercise 4.3: try...catch Exception</h3>";

/* Handling custom exception */
try {
    $a = 10;
    $b = 0;

    if ($b == 0) {
        throw new Exception("Cannot divide by zero!");
    }

    echo $a / $b;

} catch (Exception $e) {
    echo "Error caught: " . $e->getMessage();
}

echo "<br><br>";



/*  BONUS CHALLENGE: CONTACT FORM LOGGER */

echo "<h3>Bonus Challenge: Contact Logger</h3>";

/* Simulated form inputs */
$name = "John Doe";
$email = "john@example.com";
$message = "Hello there!";

/* Sanitize inputs */
$name     = trim(htmlspecialchars($name));
$email    = trim(htmlspecialchars($email));
$message  = trim(htmlspecialchars($message));

$timestamp = date("Y-m-d H:i:s");

/* Format as CSV line */
$line = "$timestamp, $name, $email, $message\n";

/* Append to contacts.csv */
file_put_contents("contacts.csv", $line, FILE_APPEND);

/* Display table */
$rows = file("contacts.csv");

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Timestamp</th><th>Name</th><th>Email</th><th>Message</th></tr>";

foreach ($rows as $row) {
    $cols = explode(",", $row);
    echo "<tr>";
    foreach ($cols as $col) {
        echo "<td>" . htmlspecialchars(trim($col)) . "</td>";
    }
    echo "</tr>";
}

echo "</table>";

?>
