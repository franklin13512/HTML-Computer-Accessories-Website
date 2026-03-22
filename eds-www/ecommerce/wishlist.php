<?php
include 'includes/config.php';
include 'includes/header.php';

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true){
    header("location: login.php");
    exit;
}
?>

<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="h2 mb-4"><i class="fas fa-heart me-2"></i>My Wishlist</h1>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-heart fa-4x text-muted mb-4"></i>
            <h3 class="text-muted mb-3">Your wishlist is empty</h3>
            <p class="text-muted mb-4">Start adding products you love to your wishlist!</p>
            <a href="products.php" class="btn btn-primary">Browse Products</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>