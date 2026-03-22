<?php
include 'includes/config.php';
include 'includes/header.php';

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true){
    header("location: login.php");
    exit;
}

$order_id = intval($_GET['id']);
$user_id = $_SESSION['id'];


$order_sql = "SELECT o.*, u.username, u.email, u.phone 
              FROM orders o 
              JOIN users u ON o.user_id = u.id 
              WHERE o.id = $order_id AND o.user_id = $user_id";
$order_result = mysqli_query($conn, $order_sql);
$order = mysqli_fetch_assoc($order_result);

if(!$order) {
    echo "<div class='container'><div class='alert alert-danger'>订单不存在</div></div>";
    include 'includes/footer.php';
    exit;
}

$items_sql = "SELECT * FROM order_items WHERE order_id = $order_id";
$order_items = mysqli_query($conn, $items_sql);
?>

<div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="orders.php">My order</a></li>
            <li class="breadcrumb-item active">Order detail</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Info of Order</h5>
                    <span class="badge bg-primary"><?php echo $order['order_number']; ?></span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Order time:</strong> <?php echo date('Y-m-d H:i:s', strtotime($order['created_at'])); ?></p>
                            <p><strong>Status:</strong> 
                                <span class="badge bg-<?php 
                                    $status_color = [
                                        'pending' => 'secondary',
                                        'confirmed' => 'primary',
                                        'processing' => 'info',
                                        'shipped' => 'warning',
                                        'delivered' => 'success',
                                        'cancelled' => 'danger'
                                    ];
                                    echo $status_color[$order['order_status']];
                                ?>">
                                    <?php echo $order['order_status']; ?>
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Payment Method:</strong> <?php echo $order['payment_method']; ?></p>
                            <p><strong>Payment Status:</strong> 
                                <span class="badge bg-<?php echo $order['payment_status'] == 'paid' ? 'success' : 'warning'; ?>">
                                    <?php echo $order['payment_status']; ?>
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">delivery Info</h5>
                </div>
                <div class="card-body">
                    <p><strong>shipping address:</strong> <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
                    <?php if($order['customer_note']): ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Order items</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Commodity</th>
                                    <th>Price</th>
                                    <th>Number</th>
                                    <th>Fee</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($item = mysqli_fetch_assoc($order_items)): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <img src="assets/images/default.jpg" 
                                                     alt="Picture" 
                                                     style="width: 50px; height: 50px; object-fit: cover;"
                                                     class="rounded">
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-0"><?php echo htmlspecialchars($item['product_name']); ?></h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>¥<?php echo number_format($item['product_price'], 2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td class="text-primary">¥<?php echo number_format($item['total_price'], 2); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row justify-content-end">
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Amount of money:</span>
                                <span>¥<?php echo number_format($order['total_amount'], 2); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Fee for delivery:</span>
                                <span class="text-success">免费</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <strong class="h5">Money to pay:</strong>
                                <strong class="h5 text-primary">¥<?php echo number_format($order['total_amount'], 2); ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 text-center">
                <a href="orders.php" class="btn btn-outline-primary me-2">
                    <i class="fas fa-arrow-left me-2"></i>Return to the order list
                </a>
                <?php if($order['order_status'] == 'pending'): ?>
                <button class="btn btn-outline-danger" onclick="cancelOrder(<?php echo $order['id']; ?>)">
                    <i class="fas fa-times me-2"></i>Cancel order
                </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function cancelOrder(orderId) {
    if(confirm('Cancel the order？')) {
        fetch('cancel_order.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'order_id=' + orderId
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert('Order cancelled');
                location.reload();
            } else {
                alert('fail to cancel: ' + data.message);
            }
        });
    }
}
</script>

<?php include 'includes/footer.php'; ?>