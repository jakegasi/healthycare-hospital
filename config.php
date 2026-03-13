
<?php
$host = "localhost";
$dbname = "HEALTHYCARE HOSPITAL";
$username = "root";
$password = "";

try {
    $healthycare_hospital = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $healthycare_hospital->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>