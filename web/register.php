<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "hotel_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("❌ Connection failed: " . $conn->connect_error);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname    = $_POST['fullname'];
    $email       = $_POST['email'];
    $phone       = $_POST['phone'];
    $checkin     = $_POST['checkin'];
    $checkout    = $_POST['checkout'];
    $room_number = $_POST['room_number'];
    $bed_size    = $_POST['bed_size'];
    $adults      = $_POST['adults'];
    $children    = $_POST['children'];
    $males       = $_POST['males'];
    $females     = $_POST['females'];

    $sql = "INSERT INTO customers 
            (fullname, email, phone, checkin, checkout, room_number, bed_size, adults, children, males, females)
            VALUES 
            ('$fullname', '$email', '$phone', '$checkin', '$checkout', '$room_number', '$bed_size', $adults, $children, $males, $females)";

    if ($conn->query($sql) === TRUE) {
        header("Location: customers.php?msg=added");
        exit;
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>
