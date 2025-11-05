<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: login.php');
    exit;
}

// Initialize cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// --- CART ACTIONS ---

// Handle ADD action from the menu page
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++; // Increment quantity if item exists
    } else {
        $_SESSION['cart'][$product_id] = 1; // Add new item with quantity 1
    }
    // Redirect to the cart page to show the updated cart
    header('location: add_to_cart.php');
    exit;
}

// Handle REMOVE action from the cart page
if (isset($_GET['remove'])) {
    $product_id = $_GET['remove'];
    unset($_SESSION['cart'][$product_id]);
    header('location: add_to_cart.php');
    exit;
}

// Handle UPDATE QUANTITY action from the cart page (now handled by AJAX)
if (isset($_POST['update_quantity'])) {
    $product_id = $_POST['product_id'];
    $quantity = (int)$_POST['quantity']; // Ensure quantity is an integer
    if ($quantity > 0) {
        $_SESSION['cart'][$product_id] = $quantity;
    } else {
        unset($_SESSION['cart'][$product_id]); // Remove if quantity is 0 or less
    }
    // We exit here to prevent the rest of the page from loading on an AJAX request
    exit;
}

// --- PAGE DISPLAY ---

// All actions are done, now we can include the header
include 'templates/header.php';

// Fetch product details for items in the cart
$cart_products = [];
$total_price = 0;
if (!empty($_SESSION['cart'])) {
    $product_ids = implode(',', array_keys($_SESSION['cart']));
    $sql = "SELECT id, name, price, image FROM products WHERE id IN ($product_ids)";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $product_id = $row['id'];
            $quantity = $_SESSION['cart'][$product_id];
            $row['quantity'] = $quantity;
            $row['subtotal'] = $row['price'] * $quantity;
            $cart_products[] = $row;
            $total_price += $row['subtotal'];
        }
    }
}
$conn->close();
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Your Shopping Cart</h2>
    
    <?php if (empty($cart_products)) : ?>
        <div class="text-center">
            <p>Your cart is empty.</p>
            <a href="front.php" class="btn btn-primary">Continue Shopping</a>
        </div>
    <?php else : ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Product</th>
                        <th scope="col">Price</th>
                        <th scope="col" class="text-center">Quantity</th>
                        <th scope="col" class="text-end">Total</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_products as $product) : ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="img/<?php echo htmlspecialchars($product['image']); ?>" class="img-fluid rounded me-3" style="width: 60px; height: 60px; object-fit: cover;" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    <span><?php echo htmlspecialchars($product['name']); ?></span>
                                </div>
                            </td>
                            <td class="price" data-price="<?php echo $product['price']; ?>">Rs- <?php echo htmlspecialchars($product['price']); ?>/-</td>
                            <td>
                                <input type="number" 
                                       class="form-control text-center quantity-input" 
                                       style="width: 70px; margin: auto;" 
                                       value="<?php echo $product['quantity']; ?>" 
                                       min="1" 
                                       data-product-id="<?php echo $product['id']; ?>">
                            </td>
                            <td class="text-end subtotal" data-product-id="<?php echo $product['id']; ?>">Rs- <?php echo htmlspecialchars($product['subtotal']); ?>/-</td>
                            <td class="text-end">
                                <a href="add_to_cart.php?remove=<?php echo $product['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure you want to remove this item?');">&times;</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <a href="front.php" class="btn btn-outline-secondary">
                    &larr; Continue Shopping
                </a>
            </div>
            <div class="col-md-6 text-md-end">
                <h3>Total: <span class="fw-bold" id="total-price">Rs- <?php echo $total_price; ?>/-</span></h3>
                <a href="payment.php" class="btn btn-success mt-2">Proceed to Checkout</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const quantityInputs = document.querySelectorAll('.quantity-input');

    quantityInputs.forEach(input => {
        input.addEventListener('change', function() {
            const productId = this.dataset.productId;
            const quantity = parseInt(this.value);
            const price = parseFloat(this.closest('tr').querySelector('.price').dataset.price);

            if (quantity > 0) {
                // Update subtotal for the item
                const newSubtotal = price * quantity;
                const subtotalElement = document.querySelector(`.subtotal[data-product-id="${productId}"]`);
                subtotalElement.textContent = 'Rs- ' + newSubtotal.toFixed(2) + '/-';

                // Update the grand total
                updateTotalPrice();

                // Update the cart on the server in the background
                updateCartOnServer(productId, quantity);
            }
        });
    });

    function updateTotalPrice() {
        let total = 0;
        document.querySelectorAll('.subtotal').forEach(subtotalElement => {
            // Extract the numeric value from the text content
            const subtotalValue = parseFloat(subtotalElement.textContent.replace(/Rs-\s*|\/-|\s/g, ''));
            if (!isNaN(subtotalValue)) {
                total += subtotalValue;
            }
        });
        document.getElementById('total-price').textContent = 'Rs- ' + total.toFixed(2) + '/-';
    }

    function updateCartOnServer(productId, quantity) {
        const formData = new FormData();
        formData.append('product_id', productId);
        formData.append('quantity', quantity);
        formData.append('update_quantity', '1'); // Signal to the PHP script that this is an update

        fetch('add_to_cart.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                console.error('Server responded with an error');
            }
        })
        .catch(error => {
            console.error('Error updating cart on server:', error);
        });
    }
});
</script>

<?php include 'templates/footer.php'; ?>