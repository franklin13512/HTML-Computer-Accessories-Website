<?php
include 'includes/config.php';
include 'includes/header.php';

if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("location: products.php");
    exit;
}

$product_id = intval($_GET['id']);

$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.id = $product_id AND p.status = 'active'";

$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

if(!$product) {
    echo "<div class='container'><div class='alert alert-danger'>商品不存在或已下架</div></div>";
    include 'includes/footer.php';
    exit;
}

$related_sql = "SELECT * FROM products 
                WHERE category_id = {$product['category_id']} 
                AND id != {$product['id']} 
                AND status = 'active' 
                LIMIT 4";
$related_products = mysqli_query($conn, $related_sql);
?>

<div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="products.php">All commodities</a></li>
            <li class="breadcrumb-item"><a href="products.php?category=<?php echo $product['category_id']; ?>">
                <?php echo htmlspecialchars($product['category_name']); ?>
            </a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
        </ol>
    </nav>

    <div class="row">

        <div class="col-md-6 mb-4">
            <div class="card">
                <img src="assets/images/<?php echo $product['image']; ?>" 
                     class="card-img-top" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                     onerror="this.src='https://via.placeholder.com/500x500?text= Picture of commodities'"
                     style="max-height: 500px; object-fit: contain;">
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h1 class="h3 card-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                    
                    <div class="mb-3">
                        <span class="badge bg-secondary"><?php echo $product['category_name']; ?></span>
                        <?php if($product['stock_quantity'] == 0): ?>
                        <span class="badge bg-danger">Lack of goods</span>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <span class="h2 text-primary">¥<?php echo number_format($product['price'], 2); ?></span>
                    </div>

                    <div class="mb-3">
                        <p class="text-muted">Inventory: <?php echo $product['stock_quantity']; ?> </p>
                    </div>

                    <div class="mb-4">
                        <p class="card-text"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    </div>

                    <div class="d-grid gap-2 d-md-flex">
                        <?php if(isset($_SESSION['loggedin'])): ?>
                            <?php if($product['stock_quantity'] > 0): ?>
                            <button class="btn btn-primary btn-lg flex-fill me-md-2" 
                                    onclick="addToCart(<?php echo $product['id']; ?>)">
                                <i class="fas fa-cart-plus me-2"></i>Add to cart
                            </button>
                            <button class="btn btn-outline-secondary btn-lg" 
                                    onclick="addToWishlist(<?php echo $product['id']; ?>)">
                                <i class="fas fa-heart me-2"></i>Collect
                            </button>
                            <?php else: ?>
                            <button class="btn btn-secondary btn-lg flex-fill" disabled>
                                <i class="fas fa-times me-2"></i>Out of sold
                            </button>
                            <?php endif; ?>
                        <?php else: ?>
                        <a href="login.php" class="btn btn-primary btn-lg flex-fill">
                            <i class="fas fa-sign-in-alt me-2"></i>Login to buy
                        </a>
                        <?php endif; ?>
                    </div>

                    <div class="mt-4 pt-4 border-top">
                        <h5 class="mb-3"><i class="fas fa-check-circle text-success me-2"></i>service assurance</h5>
                        <div class="row text-center">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if(mysqli_num_rows($related_products) > 0): ?>
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Relative commodity</h3>
            <div class="row">
                <?php while($related = mysqli_fetch_assoc($related_products)): ?>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100">
                        <img src="assets/images/<?php echo $related['image']; ?>" 
                             class="card-img-top product-image" 
                             alt="<?php echo htmlspecialchars($related['name']); ?>">
                        <div class="card-body">
                            <h6 class="card-title"><?php echo htmlspecialchars($related['name']); ?></h6>
                            <p class="card-text text-primary h5 mb-2">¥<?php echo $related['price']; ?></p>
                            <a href="product_detail.php?id=<?php echo $related['id']; ?>" 
                               class="btn btn-outline-primary btn-sm w-100">View Detail</a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function addToCart(productId) {
    fetch('add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + productId
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showAlert('The product has been added to the shopping cart！', 'success');
            updateCartCount();
        } else {
            showAlert('Fail to add: ' + data.message, 'danger');
        }
    });
}

function addToWishlist(productId) {
    showAlert('developing...', 'info');
}

function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 1050; min-width: 300px;';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        if(alertDiv.parentNode) {
            alertDiv.parentNode.removeChild(alertDiv);
        }
    }, 3000);
}

function updateCartCount() {
    setTimeout(() => {
        location.reload();
    }, 1000);
}
</script>

<?php include 'includes/footer.php'; ?>