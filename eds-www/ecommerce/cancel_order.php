<?php
include 'includes/config.php';
header('Content-Type: application/json');

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Login first']);
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = intval($_POST['order_id']);
    $user_id = $_SESSION['id'];
    
    $check_sql = "SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id AND order_status = 'pending'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if(mysqli_num_rows($check_result) == 0) {
        echo json_encode(['success' => false, 'message' => 'No such order']);
        exit;
    }
    
    $update_sql = "UPDATE orders SET order_status = 'cancelled' WHERE id = $order_id";
    if(mysqli_query($conn, $update_sql)) {
        echo json_encode(['success' => true, 'message' => 'Order cancelled']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Fail to cancel']);
    }
}
?>