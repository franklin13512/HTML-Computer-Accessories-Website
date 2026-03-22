<?php
include 'includes/config.php';
header('Content-Type: application/json');

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Login first']);
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = intval($_POST['product_id']);
    $user_id = $_SESSION['id'];
    
    $product_check = mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id AND status = 'active'");
    if(mysqli_num_rows($product_check) == 0) {
        echo json_encode(['success' => false, 'message' => 'No such commodity']);
        exit;
    }
    
    $cart_check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id");
    
    if(mysqli_num_rows($cart_check) > 0) {
        mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE user_id = $user_id AND product_id = $product_id");
    } else {
        mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, 1)");
    }
    
    echo json_encode(['success' => true, 'message' => 'Added']);
}
?>