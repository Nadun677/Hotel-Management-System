<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "hotel_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("❌ Connection failed: " . $conn->connect_error);

// Fetch customers for dropdown
$customers = $conn->query("SELECT id, fullname FROM customers");

// Handle form submission
if (isset($_POST['submit'])) {
    $customer_id = $_POST['customer_id'];
    $amount = $_POST['amount'];
    $payment_date = $_POST['payment_date'];
    $payment_method = $_POST['payment_method'];
    $notes = $_POST['notes'];

    $sql = "INSERT INTO payments (customer_id, amount, payment_date, payment_method, notes)
            VALUES ('$customer_id', '$amount', '$payment_date', '$payment_method', '$notes')";

    if ($conn->query($sql)) {
        header("Location: payment.php?msg=success");
        exit;
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Payment</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container customers-page">
<h2>💰 Add Payment</h2>

<?php if(isset($_GET['msg'])): ?>
    <p class="success-msg">✅ Payment added successfully!</p>
<?php endif; ?>

<form method="POST" class="form-card">
    <label>Customer</label>
    <select name="customer_id" required>
        <option value="">Select Customer</option>
        <?php while($row = $customers->fetch_assoc()): ?>
            <option value="<?php echo $row['id']; ?>"><?php echo $row['fullname']; ?></option>
        <?php endwhile; ?>
    </select>

    <label>Amount</label>
    <input type="number" name="amount" placeholder="Enter amount" required step="0.01">

    <label>Payment Date</label>
    <input type="date" name="payment_date" required>

    <label>Payment Method</label>
    <select name="payment_method" required>
        <option value="Cash">Cash</option>
        <option value="Card">Card</option>
        <option value="Online">Online</option>
    </select>

    <label>Notes</label>
    <textarea name="notes" placeholder="Optional"></textarea>

    <button type="submit" name="submit" class="btn btn-edit">💾 Add Payment</button>
</form>

<a href="customers.php" class="btn-home">🔙 Back to Customers</a>
</div>
</body>
</html>
