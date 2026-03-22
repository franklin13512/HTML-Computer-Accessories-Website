<?php
include 'includes/config.php';
include 'includes/header.php';

if(!isset($_SESSION['order_success'])) {
    header("location: index.php");
    exit;
}

$order_number = $_SESSION['order_success'];
unset($_SESSION['order_success']);
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card text-center">
                <div class="card-body py-5">
                    <div class="mb-4">
                        <i class="fas fa-check-circle fa-5x text-success"></i>
                    </div>
                    <h1 class="h2 mb-3">Order submitted successfully£¡</h1>
                    <p class="lead mb-4">Thank you for your purchase. We will process your order as soon as possible.</p>
                    
                    <div class="alert alert-info text-start mb-4">
                        <h5 class="alert-heading"><i class="fas fa-receipt me-2"></i>Info of Order</h5>
                        <p class="mb-1"><strong>Order ID:</strong> <?php echo $order_number; ?></p>
                        <p class="mb-0"><strong>Order Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-center">
                        <a href="orders.php" class="btn btn-primary btn-lg me-md-2">
                            <i class="fas fa-list me-2"></i>View Order
                        </a>
                        <a href="products.php" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-shopping-bag me-2"></i>Continue shopping
                        </a>
                    </div>
                    

                    <div class="mt-5 pt-4 border-top">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="bg-light rounded-circle mx-auto d-flex align-items-center justify-content-center" 
                                     style="width: 60px; height: 60px;">
                                    <i class="fas fa-check text-primary"></i>
                                </div>
                                <p class="small mt-2 mb-0">Confirm</p>
                            </div>
                            <div class="col-md-3">
                                <div class="bg-light rounded-circle mx-auto d-flex align-items-center justify-content-center" 
                                     style="width: 60px; height: 60px;">
                                    <i class="fas fa-box text-muted"></i>
                                </div>
                                <p class="small mt-2 mb-0">prepare</p>
                            </div>
                            <div class="col-md-3">
                                <div class="bg-light rounded-circle mx-auto d-flex align-items-center justify-content-center" 
                                     style="width: 60px; height: 60px;">
                                    <i class="fas fa-shipping-fast text-muted"></i>
                                </div>
                                <p class="small mt-2 mb-0">delivering</p>
                            </div>
                            <div class="col-md-3">
                                <div class="bg-light rounded-circle mx-auto d-flex align-items-center justify-content-center" 
                                     style="width: 60px; height: 60px;">
                                    <i class="fas fa-home text-muted"></i>
                                </div>
                                <p class="small mt-2 mb-0">delivered</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>