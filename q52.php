<?php
// Q52: connect PHP with MySQL (mysqli)
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli('localhost', 'root', '', 'bim_lab');
if ($conn->connect_error) {
    echo "<p style='color:red'>Connection failed: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color:green'>Connected to MySQL successfully! Server version: " . $conn->server_info . "</p>";
    $conn->close();
}
