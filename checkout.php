<?php 
header('Content-Type: application/json'); 
require_once 'db.php'; 
 
$data = json_decode(file_get_contents('php://input'), true); 
 
if (!empty($data['cart'])) { 
    try { 
        $pdo->beginTransaction(); 
 
        $totalPrice = 0; 
        foreach ($data['cart'] as $item) { 
            $totalPrice += $item['price'] * $item['quantity']; 
        } 
 
        $stmt = $pdo->prepare("INSERT INTO orders (customer_name, customer_email, total_price) VALUES (?, ?, ?)"); 
        $stmt->execute(['زائر متجر جيمينج', 'gamer@example.com', $totalPrice]); 
 
        $pdo->commit(); 

        echo json_encode([
            'success' => true,
            'total_price' => number_format($totalPrice, 2) . ' ⃁'
        ]); 
    } catch (Exception $e) { 
        $pdo->rollBack(); 
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]); 
    } 
} else { 
    echo json_encode([
        'success' => false,
        'error' => 'Cart is empty'
    ]); 
} 
?>