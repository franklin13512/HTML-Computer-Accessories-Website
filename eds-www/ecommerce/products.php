<?php
include 'includes/config.php';
include 'includes/header.php';

$category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.status = 'active'";

if($category_id > 0) {
    $sql .= " AND p.category_id = $category_id";
}

if(!empty($search)) {
    $sql .= " AND (p.name LIKE '%$search%' OR p.description LIKE '%$search%')";
}

$sql .= " ORDER BY p.created_at DESC";

$result = mysqli_query($conn, $sql);
$total_products = mysqli_num_rows($result);

$categories = mysqli_query($conn, "SELECT * FROM categories WHERE status = 'active'");
?>

<div class="container">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h2">All commendites</h1>
            <p class="text-muted">find <?php echo $total_products; ?> commendites</p>
        </div>
        <div class="col-md-6">
            <form method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Search..." 
                       value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3 mb-4">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Classification of commendites</h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item <?php echo $category_id == 0 ? 'active' : ''; ?>">
                            <a href="products.php" class="text-decoration-none <?php echo $category_id == 0 ? 'text-white' : ''; ?>">
                                Classification
                            </a>
                        </li>
                        <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                        <li class="list-group-item <?php echo $category_id == $cat['id'] ? 'active' : ''; ?>">
                            <a href="products.php?category=<?php echo $cat['id']; ?>" 
                               class="text-decoration-none <?php echo $category_id == $cat['id'] ? 'text-white' : ''; ?>">
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </a>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <?php if($total_products > 0): ?>
            <div class="row">
                <?php while($product = mysqli_fetch_assoc($result)): ?>
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card h-100 product-card">
                        <div class="position-relative">
                            <img src="assets/images/<?php echo $product['image']; ?>" 
                                 class="card-img-top product-image" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 onerror="this.src='https://via.placeholder.com/300x200?text= Picture of commendites'">
                            <?php if($product['stock_quantity'] == 0): ?>
                            <div class="position-absolute top-0 start-0 m-2">
                                <span class="badge bg-danger">Lack of goods</span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="card-text text-muted small flex-grow-1">
                                <?php 
                                $description = strip_tags($product['description']);
                                echo mb_substr($description, 0, 60, 'UTF-8'); 
                                if(mb_strlen($description, 'UTF-8') > 60) echo '...';
                                ?>
                            </p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="h5 text-primary mb-0">¥<?php echo number_format($product['price'], 2); ?></span>
                                    <span class="badge bg-secondary"><?php echo $product['category_name']; ?></span>
                                </div>
                                <div class="stock-info small text-muted mb-2">
                                    Inventory: <?php echo $product['stock_quantity']; ?>
                                </div>
                                <div class="d-grid gap-2">
                                    <a href="product_detail.php?id=<?php echo $product['id']; ?>" 
                                       class="btn btn-outline-primary btn-sm">View Details</a>
                                    <?php if(isset($_SESSION['loggedin'])): ?>
                                        <?php if($product['stock_quantity'] > 0): ?>
                                        <button class="btn btn-primary btn-sm" 
                                                onclick="addToCart(<?php echo $product['id']; ?>)">
                                            <i class="fas fa-cart-plus me-1"></i>Add to carts
                                        </button>
                                        <?php else: ?>
                                        <button class="btn btn-secondary btn-sm" disabled>
                                            <i class="fas fa-times me-1"></i>Out of sold
                                        </button>
                                        <?php endif; ?>
                                    <?php else: ?>
                                    <a href="login.php" class="btn btn-primary btn-sm">
                                        <i class="fas fa-sign-in-alt me-1"></i>Login to buy
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No such commodity</h4>
                <p class="text-muted">Please try other search terms or categories.</p>
                <a href="products.php" class="btn btn-primary">View all products</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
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

            showAlert('The product has been added to the shopping cart.！', 'success');

            updateCartCount();
        } else {
            showAlert('Fail to add: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('network error', 'danger');
    });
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