<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "hotel_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("❌ Connection failed: " . $conn->connect_error);

$result = $conn->query("SELECT * FROM customers");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customers List</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="customers-container">
    <h2>📋 Customers List</h2>

    <?php if(isset($_GET['msg'])): ?>
        <p class="success-msg">
            <?php 
              if($_GET['msg'] == 'added') echo '✅ Customer added!';
              elseif($_GET['msg'] == 'updated') echo '✅ Customer updated!';
              elseif($_GET['msg'] == 'deleted') echo '✅ Customer deleted!';
            ?>
        </p>
    <?php endif; ?>

    <table>
      <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Check-in</th>
        <th>Check-out</th>
        <th>Room No.</th>
        <th>Bed Size</th>
        <th>Adults</th>
        <th>Children</th>
        <th>Males</th>
        <th>Females</th>
        <th>Actions</th>
      </tr>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['fullname']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['phone']; ?></td>
        <td><?php echo $row['checkin']; ?></td>
        <td><?php echo $row['checkout']; ?></td>
        <td><?php echo $row['room_number']; ?></td>
        <td><?php echo $row['bed_size']; ?></td>
        <td><?php echo $row['adults']; ?></td>
        <td><?php echo $row['children']; ?></td>
        <td><?php echo $row['males']; ?></td>
        <td><?php echo $row['females']; ?></td>
        <td>
          <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">✏️ Edit</a>
          <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this customer?');">🗑️ Delete</a>
          <a href="payment.php?customer_id=<?php echo $row['id']; ?>" class="btn btn-edit">💰 Add Payment</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>

    <a href="index.html" class="btn-home">🏠 Home</a>
  </div>
</body>
</html>
