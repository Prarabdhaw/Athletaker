<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "PHP is working!<br>";

require_once 'dbconnect.php';

echo "Database connected successfully!";

?>

<!DOCTYPE html>
<html>
<body>
    <h1>Apache is working!</h1>
</body>
</html>