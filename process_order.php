<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Set JSON response header
header('Content-Type: application/json');

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "parfum_store";

// Create connection WITHOUT selecting database first
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur de connexion: ' . $conn->connect_error
    ]);
    exit();
}

// Set charset
$conn->set_charset("utf8");

// Email sending function
function sendOrderConfirmationEmail($email, $firstName, $orderId, $cartItems, $totalAmount, $shippingCost) {
    // Email headers
    $to = $email;
    $subject = "Confirmation de commande - ESSENCE Luxe";
    
    // Build HTML email
    $itemsList = "";
    $subtotal = 0;
    foreach ($cartItems as $item) {
        $itemTotal = $item['price'] * $item['quantity'];
        $subtotal += $itemTotal;
        $itemsList .= "
            <tr>
                <td style='padding: 10px; border-bottom: 1px solid #f0f0f0;'>{$item['name']} ({$item['size']})</td>
                <td style='padding: 10px; border-bottom: 1px solid #f0f0f0; text-align: center;'>{$item['quantity']}</td>
                <td style='padding: 10px; border-bottom: 1px solid #f0f0f0; text-align: right;'>{$item['price']} TND</td>
                <td style='padding: 10px; border-bottom: 1px solid #f0f0f0; text-align: right;'>{$itemTotal} TND</td>
            </tr>";
    }
    
    $htmlMessage = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #f9f9f9; padding: 20px; text-align: center; border-bottom: 3px solid #d4af37; }
            .header h1 { color: #d4af37; margin: 0; font-size: 28px; }
            .content { padding: 20px; background: #fff; }
            .order-info { background: #f9f9f9; padding: 15px; margin: 20px 0; border-radius: 5px; }
            .order-info p { margin: 5px 0; }
            .order-number { font-size: 18px; font-weight: bold; color: #d4af37; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            th { background: #f0f0f0; padding: 10px; text-align: left; border-bottom: 2px solid #d4af37; }
            .totals { margin-top: 20px; padding-top: 20px; border-top: 1px solid #f0f0f0; }
            .total-row { display: flex; justify-content: space-between; padding: 8px 0; }
            .final-total { font-size: 18px; font-weight: bold; color: #d4af37; padding-top: 10px; border-top: 2px solid #d4af37; }
            .footer { background: #f9f9f9; padding: 20px; text-align: center; color: #666; font-size: 12px; margin-top: 20px; border-top: 1px solid #e0e0e0; }
            .button { display: inline-block; background: #000; color: #fff; padding: 10px 30px; text-decoration: none; border-radius: 3px; margin-top: 20px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>ESSENCE</h1>
                <p style='color: #666; margin: 5px 0;'>Confirmation de commande</p>
            </div>
            
            <div class='content'>
                <p>Bonjour <strong>{$firstName}</strong>,</p>
                
                <p>Merci pour votre achat! Votre commande a été reçue avec succès et sera traitée dans les plus brefs délais.</p>
                
                <div class='order-info'>
                    <p class='order-number'>Numéro de commande: #{$orderId}</p>
                    <p><strong>Email:</strong> {$email}</p>
                    <p><strong>Date:</strong> " . date('d/m/Y à H:i') . "</p>
                    <p><strong>Statut:</strong> En traitement</p>
                </div>
                
                <h3 style='color: #000; margin-top: 30px;'>Détails de votre commande</h3>
                
                <table>
                    <tr>
                        <th>Produit</th>
                        <th style='text-align: center;'>Quantité</th>
                        <th style='text-align: right;'>Prix</th>
                        <th style='text-align: right;'>Total</th>
                    </tr>
                    {$itemsList}
                </table>
                
                <div class='totals'>
                    <div class='total-row'>
                        <span>Sous-total:</span>
                        <span>{$subtotal} TND</span>
                    </div>
                    <div class='total-row'>
                        <span>Frais de livraison:</span>
                        <span>{$shippingCost} TND</span>
                    </div>
                    <div class='total-row final-total'>
                        <span>TOTAL:</span>
                        <span>{$totalAmount} TND</span>
                    </div>
                </div>
                
                <p style='margin-top: 30px; color: #666;'>Vous recevrez un email de suivi du statut de votre livraison prochainement. Pour toute question, n'hésitez pas à nous contacter à <strong>contact@essence-luxe.tn</strong>.</p>
                
                <center>
                    <a href='http://localhost/prada/index.html' class='button'>Retour à la boutique</a>
                </center>
            </div>
            
            <div class='footer'>
                <p>&copy; 2024 ESSENCE Luxe. Tous droits réservés.</p>
                <p>ESSENCE Luxe | Parfums de luxe | Tunisie</p>
            </div>
        </div>
    </body>
    </html>";
    
    // Email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
    $headers .= "From: noreply@essence-luxe.tn" . "\r\n";
    $headers .= "Reply-To: contact@essence-luxe.tn" . "\r\n";
    
    // Try to send email (may fail on localhost, will work on production)
    if (!mail($to, $subject, $htmlMessage, $headers)) {
        // Log error but don't fail the order
        error_log("Email failed for order #" . $orderId . " to " . $email);
    }
}

// Create database if it doesn't exist
$createDb = "CREATE DATABASE IF NOT EXISTS $dbname";
if (!$conn->query($createDb)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur création base de données: ' . $conn->error
    ]);
    exit();
}

// Select the database
if (!$conn->select_db($dbname)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur sélection base de données: ' . $conn->error
    ]);
    exit();
}

// Get JSON data from request
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Données invalides'
    ]);
    exit();
}

try {
    // Extract order information
    $firstName = $conn->real_escape_string($data['firstName']);
    $lastName = $conn->real_escape_string($data['lastName']);
    $email = $conn->real_escape_string($data['email']);
    $phone = $conn->real_escape_string($data['phone']);
    $address = $conn->real_escape_string($data['address']);
    $city = $conn->real_escape_string($data['city']);
    $postalCode = $conn->real_escape_string($data['postalCode']);
    $country = $conn->real_escape_string($data['country']);
    $shippingMethod = $conn->real_escape_string($data['shippingMethod']);
    $notes = isset($data['notes']) ? $conn->real_escape_string($data['notes']) : '';
    $cartTotal = floatval($data['cartTotal']);
    $cartItems = isset($data['cartItems']) ? $data['cartItems'] : [];
    
    // Calculate shipping cost
    $shippingCost = 0;
    if ($shippingMethod === 'express') {
        $shippingCost = 9.99;
    } elseif ($shippingMethod === 'overnight') {
        $shippingCost = 19.99;
    }
    
    $finalTotal = $cartTotal + $shippingCost;
    
    // Create orders table if it doesn't exist
    $createOrdersTable = "CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(100),
        last_name VARCHAR(100),
        email VARCHAR(100),
        phone VARCHAR(20),
        address VARCHAR(255),
        city VARCHAR(100),
        postal_code VARCHAR(20),
        country VARCHAR(100),
        shipping_method VARCHAR(50),
        shipping_cost DECIMAL(10, 2),
        total_amount DECIMAL(10, 2),
        notes TEXT,
        order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        status VARCHAR(50) DEFAULT 'pending'
    )";
    
    if (!$conn->query($createOrdersTable)) {
        throw new Exception("Erreur création table orders: " . $conn->error);
    }
    
    // Create order items table if it doesn't exist
    $createOrderItemsTable = "CREATE TABLE IF NOT EXISTS order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT,
        product_name VARCHAR(255),
        product_type VARCHAR(100),
        size VARCHAR(50),
        price DECIMAL(10, 2),
        quantity INT,
        currency VARCHAR(10),
        FOREIGN KEY (order_id) REFERENCES orders(id)
    )";
    
    if (!$conn->query($createOrderItemsTable)) {
        throw new Exception("Erreur création table order_items: " . $conn->error);
    }
    
    // Insert order into database
    $insertOrder = "INSERT INTO orders 
        (first_name, last_name, email, phone, address, city, postal_code, country, shipping_method, shipping_cost, total_amount, notes) 
        VALUES 
        ('$firstName', '$lastName', '$email', '$phone', '$address', '$city', '$postalCode', '$country', '$shippingMethod', $shippingCost, $finalTotal, '$notes')";
    
    if (!$conn->query($insertOrder)) {
        throw new Exception("Erreur insertion commande: " . $conn->error);
    }
    
    $orderId = $conn->insert_id;
    
    // Insert order items
    if (is_array($cartItems) && count($cartItems) > 0) {
        foreach ($cartItems as $item) {
            $productName = $conn->real_escape_string($item['name']);
            $productType = $conn->real_escape_string($item['type']);
            $size = $conn->real_escape_string($item['size']);
            $price = floatval($item['price']);
            $quantity = intval($item['quantity']);
            $currency = isset($item['currency']) ? $conn->real_escape_string($item['currency']) : 'TND';
            
            $insertItem = "INSERT INTO order_items 
                (order_id, product_name, product_type, size, price, quantity, currency) 
                VALUES 
                ($orderId, '$productName', '$productType', '$size', $price, $quantity, '$currency')";
            
            if (!$conn->query($insertItem)) {
                throw new Exception("Erreur insertion article: " . $conn->error);
            }
        }
    }
    
    // Send confirmation email
    sendOrderConfirmationEmail($email, $firstName, $orderId, $cartItems, $finalTotal, $shippingCost);
    
    // Success response
    echo json_encode([
        'success' => true,
        'message' => 'Commande sauvegardée avec succès',
        'order_id' => $orderId
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

$conn->close();
?>
