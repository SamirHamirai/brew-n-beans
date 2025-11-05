<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db_connect.php';
include 'templates/header.php';

// Redirect if not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: login.php');
    exit;
}

// Fetch product details for items in the cart to calculate total
$total_price = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $product_ids = implode(',', array_keys($_SESSION['cart']));
    $sql = "SELECT id, price FROM products WHERE id IN ($product_ids)";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $product_id = $row['id'];
            $quantity = $_SESSION['cart'][$product_id];
            $total_price += $row['price'] * $quantity;
        }
    }
}
$conn->close();
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Payment</h2>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Order Summary</h4>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <p class="mb-2">Total</p>
                        <p class="mb-2 fw-bold">Rs- <?php echo number_format($total_price, 2); ?>/-</p>
                    </div>
                    <hr>
                    <p>Please select your payment method:</p>
                    <form action="order_confirmation.php" method="POST">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="paymentMethod" id="cod" value="cod" checked>
                            <label class="form-check-label" for="cod">
                                Card
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="paymentMethod" id="creditCard" value="creditCard">
                            <label class="form-check-label" for="creditCard">
                                UPI
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="paymentMethod" id="debitCard" value="debitCard">
                            <label class="form-check-label" for="debitCard">
                                Cash
                            </label>
                        </div>
                        <div class="mt-5 text-center">
                            <a href="checkout.html" class="btn btn-primary w-100">Confirm Payment</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>