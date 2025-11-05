<?php
session_start();
include 'db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: login.php');
    exit;
}

// Fetch products from the database and group them by category
$products_by_category = [];
$sql = "SELECT id, name, description, price, image, category FROM products";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products_by_category[$row['category']][] = $row;
    }
}
$conn->close();

// Define the order of categories for the menu buttons
$categories = ['Coffee', 'Sandwiches', 'Croissants', 'Cookies and Desserts'];
?>

<?php include 'templates/header.php'; ?>

<style>
    /* Your CSS for details/summary animation is great! */
    details {
        transition: all 0.3s ease-in-out;
    }

    details>summary {
        list-style: none;
        cursor: pointer;
    }

    details>summary::-webkit-details-marker {
        display: none;
    }

    details[open] summary~* {
        animation: sweep .5s ease-in-out;
    }

    @keyframes sweep {
        0% {
            opacity: 0;
            transform: translateY(-10px)
        }

        100% {
            opacity: 1;
            transform: translateY(0)
        }
    }
</style>

<div class="container-fluid">

    <div class="row d-flex align-items-center justify-content-center text-center mt-5">
        <div class="welcome-text-work col-lg-4">Welcome to Brew n Beans, <?php echo htmlspecialchars($_SESSION['username']); ?>!</div>
        <div class="col-lg-4">
            <img src="img/Brew n Beans.png" class="img-fluid" alt="Brew n Beans Logo">
        </div>
        <p class="col-lg-4 text-center work">Experience the finest coffee blends and cozy ambiance at Brew n Beans. Your perfect coffee moment awaits!</p>
    </div>

    <div class="row">
        <div class="col-12 clo py-2">
            Menu from Brew n Beans
        </div>
    </div>

    <div class="row">
        <div class="col-12 d-flex justify-content-center flex-wrap mt-5">
            <button class="btn btn-dark text-white fs-5 fw-semibold m-2" role="button" data-bs-toggle="collapse" data-bs-target="#collapseMenu">All Menu</button>
            <?php foreach ($categories as $category) : ?>
                <?php // Generate a valid ID for the target collapse div by removing spaces ?>
                <button class="btn btn-outline-dark text-dark fs-5 fw-semibold m-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo str_replace(' ', '', $category); ?>"><?php echo $category; ?></button>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="container-fluid" id="collapsewapper">
        <div class="collapse show" id="collapseMenu" data-bs-parent="#collapsewapper">
            <div class="row d-flex justify-content-around py-4">
                <?php if (!empty($products_by_category)) : ?>
                    <?php foreach ($products_by_category as $category => $products) : ?>
                        <?php foreach ($products as $product) : ?>
                            <div class="col-lg-3 col-md-4 col-sm-6 mb-4 cd1">
                                <div class="card rounded-5 h-100">
                                    <img src="img/<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top rounded-top-5" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                        <div class="d-flex justify-content-around align-items-center mt-auto">
                                            <p class="fw-bold m-0">Rs- <?php echo htmlspecialchars($product['price']); ?>/-</p>
                                            <form action="add_to_cart.php" method="post">
                                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                <button type="submit" name="add_to_cart" class="btn btn-outline-success rounded-5">Add to Cart</button>
                                            </form>
                                        </div>
                                        <details class="mt-2">
                                            <summary>More Details</summary>
                                            <p class="card-text flex-grow-1"><?php echo htmlspecialchars($product['description']); ?></p>
                                        </details>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p class="text-center">No products found.</p>
                <?php endif; ?>
            </div>
        </div>

        <?php foreach ($categories as $category) : ?>
            <div class="collapse" id="collapse<?php echo str_replace(' ', '', $category); ?>" data-bs-parent="#collapsewapper">
                <div class="row d-flex justify-content-center py-4">
                    <?php if (isset($products_by_category[$category])) : ?>
                        <?php foreach ($products_by_category[$category] as $product) : ?>
                            <div class="col-lg-3 col-md-4 col-sm-6 mb-4 cd1">
                                <div class="card rounded-5 h-100">
                                    <img src="img/<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top rounded-top-5" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                        <div class="d-flex justify-content-around align-items-center mt-auto">
                                            <p class="fw-bold m-0">Rs- <?php echo htmlspecialchars($product['price']); ?>/-</p>
                                            <form action="add_to_cart.php" method="post">
                                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                <button type="submit" name="add_to_cart" class="btn btn-outline-success rounded-5">Add to Cart</button>
                                            </form>
                                        </div>
                                        <details class="mt-2">
                                            <summary>More Details</summary>
                                            <p class="card-text flex-grow-1"><?php echo htmlspecialchars($product['description']); ?></p>
                                        </details>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <p class="text-center">No items available in this category yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
// Make sure to include your footer here, or add the JS script tag before the body closes
// include 'templates/footer.php'; 
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>