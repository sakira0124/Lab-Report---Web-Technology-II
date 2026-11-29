<?php
// Q45: file handling operations
$file = __DIR__ . "/sample.txt";
$new  = __DIR__ . "/renamed.txt";
if (file_exists($new)) unlink($new);          // reset so the demo can be re-run

// 1. Check whether file exists
echo file_exists($file) ? "File exists.<br>" : "File does not exist yet.<br>";

// 2-3. Open and write
$fp = fopen($file, "w");
if (!$fp) die("Error: cannot open file for writing.");
fwrite($fp, "Hello BIM students!\nWelcome to PHP file handling.\n");
echo "Data written successfully.<br>";
fclose($fp);                                   // 5. close

// 4. Read data (fgets line by line)
$fp = fopen($file, "r");
echo "<b>Reading with fgets():</b><br>";
while (($line = fgets($fp)) !== false) echo htmlspecialchars($line) . "<br>";
fclose($fp);

// Read whole file with fread()
$fp = fopen($file, "r");
echo "<b>Reading with fread():</b> " . nl2br(htmlspecialchars(fread($fp, filesize($file)))) . "<br>";
fclose($fp);

// 6. Rename
if (rename($file, $new)) echo "File renamed to renamed.txt<br>";
else echo "Error: rename failed.<br>";

// 7. Permissions
echo "Current permissions: " . substr(sprintf('%o', fileperms($new)), -4) . "<br>";

// 8. Change permissions
if (chmod($new, 0644)) echo "Permissions changed to 0644<br>";
else echo "Error: chmod failed.<br>";
echo "New permissions: " . substr(sprintf('%o', fileperms($new)), -4);
