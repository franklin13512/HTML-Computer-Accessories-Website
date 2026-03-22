<?php
include 'includes/config.php';
include 'includes/header.php';

$featured_products = mysqli_query($conn, "
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.status = 'active' 
    ORDER BY p.created_at DESC 
    LIMIT 6
");
?>

<div class="container">
    <div class="jumbotron rounded-3 p-5 text-center mb-5">
        <h1 class="display-4 fw-bold">Welcome to PC Shop</h1>
        <p class="lead">Find more commodities</p>
        <a href="products.php" class="btn btn-light btn-lg mt-3">Shopping now</a>
    </div>

    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
        </div>
        
        <?php while($product = mysqli_fetch_assoc($featured_products)): ?>
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100">
                <img src="assets/images/<?php echo $product['image']; ?>" 
                     class="card-img-top product-image" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                     onerror="this.src='https://via.placeholder.com/300x200?text= Picture of commodities'">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                    <p class="card-text text-muted small flex-grow-1">
                        <?php echo mb_substr($product['description'], 0, 80, 'UTF-8'); ?>...
                    </p>
                    <div class="mt-auto">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 text-primary mb-0">¥<?php echo $product['price']; ?></span>
                            <span class="badge bg-secondary"><?php echo $product['category_name']; ?></span>
                        </div>
                        <div class="d-grid gap-2 mt-3">
                            <a href="product_detail.php?id=<?php echo $product['id']; ?>" 
                               class="btn btn-outline-primary">View Detail</a>
                            <?php if(isset($_SESSION['loggedin'])): ?>
                            <button class="btn btn-primary" 
                                    onclick="addToCart(<?php echo $product['id']; ?>)">
                                <i class="fas fa-cart-plus me-2"></i>Add to cart
                            </button>
                            <?php else: ?>
                            <a href="login.php" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt me-2"></i>Login to buy
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <div class="row text-center">
    </div>
</div>

<?php include 'includes/footer.php'; ?>