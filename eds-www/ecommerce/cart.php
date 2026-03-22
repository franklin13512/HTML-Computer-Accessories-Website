<?php
include 'includes/config.php';
include 'includes/header.php';

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true){
    header("location: login.php");
    exit;
}

$user_id = $_SESSION['id'];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['update_quantity'])) {
        $cart_id = intval($_POST['cart_id']);
        $quantity = intval($_POST['quantity']);
        
        if($quantity <= 0) {
            mysqli_query($conn, "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id");
        } else {
            mysqli_query($conn, "UPDATE cart SET quantity = $quantity WHERE id = $cart_id AND user_id = $user_id");
        }
    } elseif(isset($_POST['remove_item'])) {
        $cart_id = intval($_POST['cart_id']);
        mysqli_query($conn, "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id");
    } elseif(isset($_POST['clear_cart'])) {
        mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");
    }
    
    header("location: cart.php");
    exit;
}

$cart_sql = "SELECT c.*, p.name, p.price, p.image, p.stock_quantity, p.status 
             FROM cart c 
             JOIN products p ON c.product_id = p.id 
             WHERE c.user_id = $user_id 
             ORDER BY c.created_at DESC";
$cart_items = mysqli_query($conn, $cart_sql);

$total_amount = 0;
$cart_count = 0;
?>

<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="h2 mb-4"><i class="fas fa-shopping-cart me-2"></i>Cart</h1>
        </div>
    </div>

    <?php if(mysqli_num_rows($cart_items) > 0): ?>
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Item in cart</h5>
                    <form method="POST" class="d-inline">
                        <button type="submit" name="clear_cart" class="btn btn-sm btn-outline-danger" 
                                onclick="return confirm('Clear cart？')">
                            <i class="fas fa-trash me-1"></i>Clear
                        </button>
                    </form>
                </div>
                <div class="card-body p-0">
                    <?php while($item = mysqli_fetch_assoc($cart_items)): 
                        $item_total = $item['price'] * $item['quantity'];
                        $total_amount += $item_total;
                        $cart_count += $item['quantity'];
                    ?>
                    <div class="cart-item border-bottom p-3">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <img src="assets/images/<?php echo $item['image']; ?>" 
                                     class="img-fluid rounded" 
                                     alt="<?php echo htmlspecialchars($item['name']); ?>"
                                     onerror="this.src='https://via.placeholder.com/100x100?text= Picture'"
                                     style="width: 80px; height: 80px; object-fit: cover;">
                            </div>
                            
                            <div class="col-md-4">
                                <h6 class="mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                                <p class="text-muted mb-0 small">单价: ¥<?php echo number_format($item['price'], 2); ?></p>
                                <?php if($item['stock_quantity'] < $item['quantity']): ?>
                                <p class="text-danger mb-0 small">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    out of sold (Only remain <?php echo $item['stock_quantity']; ?> )
                                </p>
                                <?php elseif($item['status'] != 'active'): ?>
                                <p class="text-danger mb-0 small">
                                    <i class="fas fa-times-circle me-1"></i>
                                    No longer sell
                                </p>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-3">
                                <form method="POST" class="d-flex align-items-center">
                                    <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                    <button type="button" class="btn btn-sm btn-outline-secondary quantity-btn" 
                                            onclick="updateQuantity(<?php echo $item['id']; ?>, -1)">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" name="quantity" 
                                           value="<?php echo $item['quantity']; ?>" 
                                           min="1" max="<?php echo min($item['stock_quantity'], 99); ?>"
                                           class="form-control form-control-sm mx-2 text-center quantity-input"
                                           style="width: 60px;"
                                           onchange="updateQuantityInput(<?php echo $item['id']; ?>, this.value)">
                                    <button type="button" class="btn btn-sm btn-outline-secondary quantity-btn" 
                                            onclick="updateQuantity(<?php echo $item['id']; ?>, 1)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </form>
                            </div>
                            
                            <div class="col-md-3 text-end">
                                <p class="h6 text-primary mb-2">¥<?php echo number_format($item_total, 2); ?></p>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" name="remove_item" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 100px;">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Order summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Number of commodities:</span>
                        <span><?php echo $cart_count; ?> 件</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>amount of price:</span>
                        <span>¥<?php echo number_format($total_amount, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Fee to delivery:</span>
                        <span class="text-success">免费</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <strong class="h5 text-primary">¥<?php echo number_format($total_amount, 2); ?></strong>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <a href="checkout.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-credit-card me-2"></i>settle accounts
                        </a>
                        <a href="products.php" class="btn btn-outline-primary">
                            <i class="fas fa-shopping-bag me-2"></i>continue shopping
                        </a>
                    </div>
                    
                    <div class="mt-3 p-3 bg-light rounded">
                        <h6 class="mb-2"><i class="fas fa-info-circle text-primary me-2"></i>Hint</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php else: ?>

    <div class="row">
        <div class="col-12">
            <div class="card text-center py-5">
                <div class="card-body">
                    <i class="fas fa-shopping-cart fa-4x text-muted mb-4"></i>
                    <h3 class="text-muted mb-3">Cart is empty</h3>
                    <a href="products.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-bag me-2"></i>Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function updateQuantity(cartId, change) {
    const input = document.querySelector(`input[value][name="quantity"]`);
    let newQuantity = parseInt(input.value) + change;
    
    if(newQuantity < 1) newQuantity = 1;
    
    const formData = new FormData();
    formData.append('cart_id', cartId);
    formData.append('quantity', newQuantity);
    formData.append('update_quantity', '1');
    
    fetch('cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if(response.ok) {
            location.reload();
        }
    });
}

function updateQuantityInput(cartId, quantity) {
    if(quantity < 1) quantity = 1;
    
    const formData = new FormData();
    formData.append('cart_id', cartId);
    formData.append('quantity', quantity);
    formData.append('update_quantity', '1');
    
    fetch('cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if(response.ok) {
            location.reload();
        }
    });
}

</script>

<?php include 'includes/footer.php'; ?>