<?php
include 'includes/config.php';
include 'includes/header.php';

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true){
    header("location: login.php");
    exit;
}

$user_id = $_SESSION['id'];

$orders_sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC";
$orders = mysqli_query($conn, $orders_sql);
?>

<div class="container">
    <h1 class="h2 mb-4"><i class="fas fa-receipt me-2"></i>My Orders</h1>
    
    <?php if(mysqli_num_rows($orders) > 0): ?>
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Order time</th>
                            <th>Amount of money </th>
                            <th>Status</th>
                            <th>Operations</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($order = mysqli_fetch_assoc($orders)): ?>
                        <tr>
                            <td>
                                <strong><?php echo $order['order_number']; ?></strong>
                            </td>
                            <td><?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></td>
                            <td class="text-primary">¥<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td>
                                <?php
                                $status_badges = [
                                    'pending' => 'secondary',
                                    'confirmed' => 'primary', 
                                    'processing' => 'info',
                                    'shipped' => 'warning',
                                    'delivered' => 'success',
                                    'cancelled' => 'danger'
                                ];
                                $status_text = [
                                    'pending' => 'TBC',
                                    'confirmed' => 'Confirm',
                                    'processing' => 'processing',
                                    'shipped' => 'delivered',
                                    'delivered' => 'completed',
                                    'cancelled' => 'Canceled'
                                ];
                                ?>
                                <span class="badge bg-<?php echo $status_badges[$order['order_status']]; ?>">
                                    <?php echo $status_text[$order['order_status']]; ?>
                                </span>
                            </td>
                            <td>
                                <a href="order_detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">
                                    View Detail
                                </a>
                                <?php if($order['order_status'] == 'pending'): ?>
                                <button class="btn btn-sm btn-outline-danger" 
                                        onclick="cancelOrder(<?php echo $order['id']; ?>)">
                                    Cancel order
                                </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="card text-center py-5">
        <div class="card-body">
            <i class="fas fa-receipt fa-4x text-muted mb-4"></i>
            <h3 class="text-muted mb-3">No Order now</h3>
            <a href="products.php" class="btn btn-primary btn-lg">
                <i class="fas fa-shopping-bag me-2"></i>Shopping now
            </a>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function cancelOrder(orderId) {
    if(confirm('Cancel this order？')) {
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
                alert('Cancel failed: ' + data.message);
            }
        });
    }
}
</script>

<?php include 'includes/footer.php'; ?>