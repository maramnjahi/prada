<?php
/**
 * Cart API
 * Handles cart operations: add, update, remove, get cart
 */

require_once 'config.php';

// Get request method
$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

try {
    switch ($action) {
        case 'get':
            // Get cart from session
            getCart($conn);
            break;
            
        case 'add':
            // Add item to cart
            if ($method !== 'POST') {
                throw new Exception('Invalid request method');
            }
            addToCart($conn);
            break;
            
        case 'update':
            // Update item quantity
            if ($method !== 'POST') {
                throw new Exception('Invalid request method');
            }
            updateCart($conn);
            break;
            
        case 'remove':
            // Remove item from cart
            if ($method !== 'POST') {
                throw new Exception('Invalid request method');
            }
            removeFromCart($conn);
            break;
            
        case 'clear':
            // Clear entire cart
            if ($method !== 'POST') {
                throw new Exception('Invalid request method');
            }
            clearCart();
            break;
            
        case 'count':
            // Get cart item count
            getCartCount();
            break;
            
        default:
            getCart($conn);
            break;
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

// Function to get cart from session
function getCart($conn) {
    session_start();
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Enhance cart items with product details from database
    $cart = $_SESSION['cart'];
    $enhancedCart = [];
    
    foreach ($cart as $item) {
        $product = getProductById($conn, $item['id']);
        if ($product) {
            $enhancedCart[] = [
                'id' => $item['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => $item['quantity'],
                'subtotal' => $product['price'] * $item['quantity']
            ];
        }
    }
    
    $total = array_reduce($enhancedCart, function($sum, $item) {
        return $sum + $item['subtotal'];
    }, 0);
    
    echo json_encode([
        'success' => true,
        'cart' => $enhancedCart,
        'count' => count($enhancedCart),
        'total' => round($total, 2)
    ]);
}

// Function to add item to cart
function addToCart($conn) {
    session_start();
    
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['product_id'])) {
        throw new Exception('Product ID required');
    }
    
    $product_id = intval($data['product_id']);
    $quantity = isset($data['quantity']) ? intval($data['quantity']) : 1;
    
    // Verify product exists
    $product = getProductById($conn, $product_id);
    if (!$product) {
        throw new Exception('Product not found');
    }
    
    // Check if item already in cart
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id) {
            $item['quantity'] += $quantity;
            $found = true;
            break;
        }
    }
    
    // Add new item if not found
    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $product_id,
            'quantity' => $quantity
        ];
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Product added to cart',
        'count' => getCartItemCount()
    ]);
}

// Function to update cart item quantity
function updateCart($conn) {
    session_start();
    
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['product_id']) || !isset($data['quantity'])) {
        throw new Exception('Product ID and quantity required');
    }
    
    $product_id = intval($data['product_id']);
    $quantity = intval($data['quantity']);
    
    if ($quantity <= 0) {
        removeFromCartByProductId($product_id);
        echo json_encode([
            'success' => true,
            'message' => 'Product removed from cart',
            'count' => getCartItemCount()
        ]);
        return;
    }
    
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id) {
            $item['quantity'] = $quantity;
            break;
        }
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Cart updated',
        'count' => getCartItemCount()
    ]);
}

// Function to remove item from cart
function removeFromCart($conn) {
    session_start();
    
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['product_id'])) {
        throw new Exception('Product ID required');
    }
    
    removeFromCartByProductId(intval($data['product_id']));
    
    echo json_encode([
        'success' => true,
        'message' => 'Product removed from cart',
        'count' => getCartItemCount()
    ]);
}

// Helper function to remove by product ID
function removeFromCartByProductId($product_id) {
    session_start();
    
    if (isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($product_id) {
            return $item['id'] != $product_id;
        });
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
}

// Function to clear entire cart
function clearCart() {
    session_start();
    $_SESSION['cart'] = [];
    
    echo json_encode([
        'success' => true,
        'message' => 'Cart cleared',
        'count' => 0
    ]);
}

// Function to get cart item count
function getCartCount() {
    session_start();
    $count = 0;
    
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $count += $item['quantity'];
        }
    }
    
    echo json_encode(['count' => $count]);
}

// Helper function to get product by ID
function getProductById($conn, $product_id) {
    $stmt = $conn->prepare("SELECT id, name, price, image FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

// Helper function to count items in cart
function getCartItemCount() {
    session_start();
    $count = 0;
    
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $count += $item['quantity'];
        }
    }
    
    return $count;
}
?>
