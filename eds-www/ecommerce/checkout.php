<?php
include 'includes/config.php';

// Check if user is logged in
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true){
    header("location: login.php");
    exit;
}

$user_id = $_SESSION['id'];

// Get cart items
$cart_sql = "SELECT c.*, p.name, p.price, p.image, p.stock_quantity 
             FROM cart c 
             JOIN products p ON c.product_id = p.id 
             WHERE c.user_id = $user_id";
$cart_items = mysqli_query($conn, $cart_sql);

// Check if cart is empty
if(mysqli_num_rows($cart_items) == 0) {
    header("location: cart.php");
    exit;
}

// Calculate total and check stock
$total_amount = 0;
$has_error = false;
$error_messages = array();

while($item = mysqli_fetch_assoc($cart_items)) {
    $item_total = $item['price'] * $item['quantity'];
    $total_amount += $item_total;
    
    // Only check stock
    if($item['stock_quantity'] < $item['quantity']) {
        $has_error = true;
        $error_messages[] = "Product \"{$item['name']}\" is out of stock (Only {$item['stock_quantity']} left)";
    }
}

// Re-fetch cart items
$cart_items = mysqli_query($conn, $cart_sql);

// Get user information
$user_sql = "SELECT * FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $user_sql);
$user = mysqli_fetch_assoc($user_result);

// Process order submission - simplified (ignore payment method in database)
if($_SERVER['REQUEST_METHOD'] == 'POST' && !$has_error) {
    $shipping_address = mysqli_real_escape_string($conn, $_POST['shipping_address']);
    
    // Generate order number
    $order_number = 'ORD' . date('YmdHis') . rand(1000, 9999);
    
    // Create order - only essential fields (ignore payment_method)
    $order_sql = "INSERT INTO orders (order_number, user_id, total_amount, shipping_address) 
                  VALUES ('$order_number', $user_id, $total_amount, '$shipping_address')";
    
    if(mysqli_query($conn, $order_sql)) {
        $order_id = mysqli_insert_id($conn);
        
        // Create order items
        mysqli_data_seek($cart_items, 0);
        while($item = mysqli_fetch_assoc($cart_items)) {
            $item_total = $item['price'] * $item['quantity'];
            $order_item_sql = "INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity, total_price) 
                               VALUES ($order_id, {$item['product_id']}, '{$item['name']}', {$item['price']}, {$item['quantity']}, $item_total)";
            mysqli_query($conn, $order_item_sql);
            
            // Update product stock
            $update_stock_sql = "UPDATE products SET stock_quantity = stock_quantity - {$item['quantity']} WHERE id = {$item['product_id']}";
            mysqli_query($conn, $update_stock_sql);
        }
        
        // Clear cart
        mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");
        
        // Redirect to success page
        $_SESSION['order_success'] = $order_number;
        header("location: order_success.php");
        exit;
    } else {
        $error_messages[] = "Order creation failed: " . mysqli_error($conn);
        $has_error = true;
    }
}

include 'includes/header.php';
?>

<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="h2 mb-4"><i class="fas fa-credit-card me-2"></i>Checkout</h1>
        </div>
    </div>

    <?php if($has_error): ?>
    <div class="alert alert-danger">
        <h5><i class="fas fa-exclamation-triangle me-2"></i>Unable to Complete Checkout</h5>
        <ul class="mb-0">
            <?php foreach($error_messages as $message): ?>
            <li><?php echo $message; ?></li>
            <?php endforeach; ?>
        </ul>
        <div class="mt-3">
            <a href="cart.php" class="btn btn-warning">Return to Cart</a>
        </div>
    </div>
    <?php endif; ?>

    <form method="POST">
        <div class="row">
            <!-- Shipping Information -->
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-truck me-2"></i>Shipping Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Recipient Name</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" 
                                   value="<?php echo htmlspecialchars(isset($user['full_name']) ? $user['full_name'] : ''); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   value="<?php echo htmlspecialchars(isset($user['phone']) ? $user['phone'] : ''); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="shipping_address" class="form-label">Shipping Address</label>
                            <textarea class="form-control" id="shipping_address" name="shipping_address" 
                                      rows="3" required><?php echo htmlspecialchars(isset($user['address']) ? $user['address'] : ''); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Payment Method (UI only, not saved to database) -->
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-money-bill-wave me-2"></i>Payment Method</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="payment_method" 
                                   id="alipay" value="alipay" checked>
                            <label class="form-check-label" for="alipay">
                                <i class="fab fa-alipay text-primary me-2"></i>Alipay
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="payment_method" 
                                   id="wechat" value="wechat">
                            <label class="form-check-label" for="wechat">
                                <i class="fab fa-weixin text-success me-2"></i>WeChat Pay
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" 
                                   id="bank" value="bank">
                            <label class="form-check-label" for="bank">
                                <i class="fas fa-university me-2"></i>Bank Transfer
                            </label>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">Note: This is a demo. No actual payment will be processed.</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 100px;">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <!-- Product List -->
                        <?php mysqli_data_seek($cart_items, 0); ?>
                        <?php while($item = mysqli_fetch_assoc($cart_items)): ?>
                        <div class="d-flex justify-content-between align-items-start mb-2 pb-2 border-bottom">
                            <div class="flex-grow-1">
                                <h6 class="mb-1 small"><?php echo htmlspecialchars($item['name']); ?></h6>
                                <p class="text-muted small mb-0">¥<?php echo $item['price']; ?> × <?php echo $item['quantity']; ?></p>
                            </div>
                            <span class="text-primary small">¥<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                        </div>
                        <?php endwhile; ?>
                        
                        <div class="d-flex justify-content-between mt-3">
                            <strong>Subtotal:</strong>
                            <strong>¥<?php echo number_format($total_amount, 2); ?></strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Shipping:</span>
                            <span class="text-success">Free</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong class="h5">Total:</strong>
                            <strong class="h5 text-primary">¥<?php echo number_format($total_amount, 2); ?></strong>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg w-100" 
                                <?php echo $has_error ? 'disabled' : ''; ?>>
                            <i class="fas fa-lock me-2"></i>
                            <?php echo $has_error ? 'Cannot Checkout' : 'Place Order'; ?>
                        </button>
                        
                        <div class="mt-3 text-center">
                            <p class="small text-muted">
                                <i class="fas fa-shield-alt me-1"></i>
                                Secure checkout
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>