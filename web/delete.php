<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "hotel_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("❌ Connection failed: " . $conn->connect_error);

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM customers WHERE id=$id";
    if($conn->query($sql) === TRUE) {
        header("Location: customers.php?msg=deleted");
        exit;
    } else {
        echo "❌ Error deleting record: " . $conn->error;
    }
} else {
    header("Location: customers.php");
    exit;
}
?>
