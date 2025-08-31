<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "hotel_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// Fetch data for editing
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM customers WHERE id=$id");
    $row = $result->fetch_assoc();
    if (!$row) {
        echo "❌ Customer not found!";
        exit;
    }
} else {
    header("Location: customers.php");
    exit;
}

// Handle update
if (isset($_POST['update'])) {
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

    $sql = "UPDATE customers SET
            fullname='$fullname', email='$email', phone='$phone',
            checkin='$checkin', checkout='$checkout', room_number='$room_number',
            bed_size='$bed_size', adults=$adults, children=$children, males=$males, females=$females
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: customers.php?msg=updated");
        exit;
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Edit Customer</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>✏️ Edit Customer</h2>
    <form method="POST" class="form-card">
      <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

      <label>Full Name</label>
      <input type="text" name="fullname" value="<?php echo $row['fullname']; ?>" required>

      <label>Email</label>
      <input type="email" name="email" value="<?php echo $row['email']; ?>" required>

      <label>Phone</label>
      <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required>

      <label>Check-in</label>
      <input type="date" name="checkin" value="<?php echo $row['checkin']; ?>" required>

      <label>Check-out</label>
      <input type="date" name="checkout" value="<?php echo $row['checkout']; ?>" required>

      <label>Room Number</label>
      <input type="text" name="room_number" value="<?php echo $row['room_number']; ?>" required>

      <label>Bed Size</label>
      <select name="bed_size" required>
        <option value="Single" <?php if($row['bed_size']=='Single') echo 'selected'; ?>>Single</option>
        <option value="Double" <?php if($row['bed_size']=='Double') echo 'selected'; ?>>Double</option>
        <option value="King" <?php if($row['bed_size']=='King') echo 'selected'; ?>>King</option>
      </select>

      <label>Adults</label>
      <input type="number" name="adults" min="1" value="<?php echo $row['adults']; ?>" required>

      <label>Children</label>
      <input type="number" name="children" min="0" value="<?php echo $row['children']; ?>" required>

      <label>Males</label>
      <input type="number" name="males" min="0" value="<?php echo $row['males']; ?>" required>

      <label>Females</label>
      <input type="number" name="females" min="0" value="<?php echo $row['females']; ?>" required>

      <button type="submit" name="update" class="btn">✅ Update</button>
      <a href="customers.php" class="btn btn-home">🔙 Cancel</a>
    </form>
  </div>
</body>
</html>
