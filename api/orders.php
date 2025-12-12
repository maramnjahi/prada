<?php
/**
 * Orders API
 * Handles order operations: create, get, update, list
 */

require_once 'config.php';

// Get request method
$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

try {
    switch ($action) {
        case 'create':
            // Create new order
            if ($method !== 'POST') {
                throw new Exception('Invalid request method');
            }
            createOrder($conn);
            break;
            
        case 'get':
            // Get order by ID
            if (!isset($_GET['id'])) {
                throw new Exception('Order ID required');
            }
            getOrder($conn, intval($_GET['id']));
            break;
            
        case 'list':
            // List orders (with optional email filter)
            listOrders($conn);
            break;
            
        case 'update':
            // Update order status
            if ($method !== 'POST') {
                throw new Exception('Invalid request method');
            }
            updateOrder($conn);
            break;
            
        default:
            listOrders($conn);
            break;
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

// Function to create new order
function createOrder($conn) {
    session_start();
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    $required = ['firstName', 'lastName', 'email', 'phone', 'address', 'city', 'postalCode', 'country', 'shippingMethod', 'orderTotal', 'shippingCost', 'totalPrice'];
    foreach ($required as $field) {
        if (!isset($data[$field])) {
            throw new Exception("Field '$field' is required");
        }
    }
    
    // Validate cart
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        throw new Exception('Cart is empty');
    }
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Insert order
        $stmt = $conn->prepare("
            INSERT INTO orders (first_name, last_name, email, phone, address, city, postal_code, country, shipping_method, notes, order_total, shipping_cost, total_price, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
        ");
        
        $stmt->bind_param(
            "ssssssssssss",
            $data['firstName'],
            $data['lastName'],
            $data['email'],
            $data['phone'],
            $data['address'],
            $data['city'],
            $data['postalCode'],
            $data['country'],
            $data['shippingMethod'],
            isset($data['notes']) ? $data['notes'] : '',
            $data['orderTotal'],
            $data['shippingCost']
        );
        
        if (!$stmt->execute()) {
            throw new Exception('Failed to create order: ' . $stmt->error);
        }
        
        $order_id = $conn->insert_id;
        
        // Insert order items from cart
        require_once 'cart.php';
        $stmt = $conn->prepare("
            INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity, subtotal)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        foreach ($_SESSION['cart'] as $item) {
            $product = getProductById($conn, $item['id']);
            if (!$product) {
                throw new Exception('Product not found: ' . $item['id']);
            }
            
            $subtotal = $product['price'] * $item['quantity'];
            
            $stmt->bind_param(
                "iisids",
                $order_id,
                $item['id'],
                $product['name'],
                $product['price'],
                $item['quantity'],
                $subtotal
            );
            
            if (!$stmt->execute()) {
                throw new Exception('Failed to add order item: ' . $stmt->error);
            }
        }
        
        // Clear cart
        $_SESSION['cart'] = [];
        
        // Commit transaction
        $conn->commit();
        
        // Get created order
        $order = getOrderById($conn, $order_id);
        
        echo json_encode([
            'success' => true,
            'message' => 'Order created successfully',
            'order_id' => $order_id,
            'order' => $order
        ]);
        
    } catch (Exception $e) {
        $conn->rollback();
        throw $e;
    }
}

// Function to get order by ID
function getOrder($conn, $order_id) {
    $order = getOrderById($conn, $order_id);
    
    if (!$order) {
        throw new Exception('Order not found');
    }
    
    // Get order items
    $stmt = $conn->prepare("
        SELECT id, product_id, product_name, product_price, quantity, subtotal
        FROM order_items
        WHERE order_id = ?
    ");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    
    $order['items'] = $items;
    
    echo json_encode([
        'success' => true,
        'order' => $order
    ]);
}

// Function to list orders
function listOrders($conn) {
    $email = isset($_GET['email']) ? $_GET['email'] : null;
    $status = isset($_GET['status']) ? $_GET['status'] : null;
    
    $query = "SELECT * FROM orders WHERE 1=1";
    $params = [];
    $types = "";
    
    if ($email) {
        $query .= " AND email = ?";
        $params[] = $email;
        $types .= "s";
    }
    
    if ($status) {
        $query .= " AND status = ?";
        $params[] = $status;
        $types .= "s";
    }
    
    $query .= " ORDER BY created_at DESC LIMIT 100";
    
    $stmt = $conn->prepare($query);
    
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'orders' => $orders,
        'count' => count($orders)
    ]);
}

// Function to update order status
function updateOrder($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['order_id']) || !isset($data['status'])) {
        throw new Exception('Order ID and status required');
    }
    
    $order_id = intval($data['order_id']);
    $status = $data['status'];
    
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $order_id);
    
    if (!$stmt->execute()) {
        throw new Exception('Failed to update order: ' . $stmt->error);
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Order updated successfully'
    ]);
}

// Helper function to get order by ID with all details
function getOrderById($conn, $order_id) {
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}
?>
