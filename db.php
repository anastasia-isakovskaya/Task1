
<?php
$servername = "localhost";
$username = "root";
$password = "root";
$db = "test_db1";
$port = 8889;

// Create connection
$conn = mysqli_connect($servername, $username, $password, $db,$port);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully";


?>