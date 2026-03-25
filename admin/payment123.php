<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "<script>alert('Payment Successful!'); window.location.href='http://localhost/Hotel/index.php';</script>";

}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment Page</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
</head>
<body>
    <div class="container">
        <h2 class="text-center">Payment Details</h2>
        <form method="post">
            <div class="form-group">
                <label>Card Number</label>
                <input type="text" class="form-control" name="card_number" required>
            </div>
            <div class="form-group">
                <label>Card Holder Name</label>
                <input type="text" class="form-control" name="card_holder" required>
            </div>
            <div class="form-group">
                <label>Expiry Date</label>
                <input type="month" class="form-control" name="expiry_date" required>
            </div>
            <div class="form-group">
                <label>CVV</label>
                <input type="password" class="form-control" name="cvv" required>
            </div>
            <button type="submit" class="btn btn-success">Pay Now</button>
        </form>
    </div>
</body>
</html>
