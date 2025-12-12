/*
Parfum Luxe - Online Perfume Store
Cart and Shopping Functionality with PHP Backend
*/

'use strict';

// API endpoints
const API_BASE = 'api/';
const CART_API = API_BASE + 'cart.php';
const ORDERS_API = API_BASE + 'orders.php';

// Product data
const product = {
    id: 1,
    name: 'Parfum Luxe Étoile',
    price: 89.99,
    image: 'assets/img/shop_01.jpg',
    description: 'Eau de Parfum 100ml',
    rating: 5
};

// Add product to cart via AJAX
function addToCart(event) {
    event.preventDefault();
    
    fetch(CART_API + '?action=add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            product_id: product.id,
            quantity: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateCartCount();
            showAddedNotification();
        } else {
            alert('Erreur: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Une erreur est survenue');
    });
}

// Show notification when product is added
function showAddedNotification() {
    const notification = document.createElement('div');
    notification.className = 'alert alert-success alert-dismissible fade show';
    notification.style.position = 'fixed';
    notification.style.top = '80px';
    notification.style.right = '20px';
    notification.style.zIndex = '9999';
    notification.innerHTML = `
        <strong>Succès!</strong> Produit ajouté au panier
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Update cart count badge from server
function updateCartCount() {
    fetch(CART_API + '?action=count')
        .then(response => response.json())
        .then(data => {
            const cartCountBadges = document.querySelectorAll('#cart-count');
            cartCountBadges.forEach(badge => {
                badge.textContent = data.count;
            });
        })
        .catch(error => console.error('Error:', error));
}

// Display cart items from server
function displayCart() {
    const cartItemsContainer = document.getElementById('cart-items');
    const emptyCart = document.getElementById('empty-cart');
    
    if (!cartItemsContainer) return; // Not on cart page
    
    fetch(CART_API + '?action=get')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const cart = data.cart;
                
                if (cart.length === 0) {
                    if (emptyCart) emptyCart.style.display = 'block';
                    cartItemsContainer.innerHTML = '';
                    updateOrderSummary([]);
                    return;
                }
                
                if (emptyCart) emptyCart.style.display = 'none';
                
                cartItemsContainer.innerHTML = '';
                let summaryHTML = '';
                
                cart.forEach((item, index) => {
                    const cartItemHTML = `
                        <div class="col-md-12 mb-4">
                            <div class="card">
                                <div class="row g-0">
                                    <div class="col-md-3">
                                        <img src="${item.image}" class="img-fluid rounded-start" alt="${item.name}">
                                    </div>
                                    <div class="col-md-9">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col-md-6">
                                                    <h5 class="card-title">${item.name}</h5>
                                                    <p class="card-text text-muted">Eau de Parfum 100ml</p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="mb-0"><strong>${parseFloat(item.price).toFixed(2)}€</strong> chacun</p>
                                                </div>
                                                <div class="col-md-3 text-end">
                                                    <button class="btn btn-sm btn-warning" onclick="updateQuantity(${item.id}, ${item.quantity - 1})">-</button>
                                                    <span class="mx-2">${item.quantity}</span>
                                                    <button class="btn btn-sm btn-warning" onclick="updateQuantity(${item.id}, ${item.quantity + 1})">+</button>
                                                    <button class="btn btn-sm btn-danger ms-2" onclick="removeFromCart(${item.id})">Supprimer</button>
                                                </div>
                                            </div>
                                            <hr>
                                            <p class="mb-0">Total: <strong class="text-success">${parseFloat(item.subtotal).toFixed(2)}€</strong></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    cartItemsContainer.innerHTML += cartItemHTML;
                    
                    summaryHTML += `
                        <div class="row mb-2">
                            <div class="col-md-8">
                                <span>${item.name}</span><br>
                                <small class="text-muted">${parseFloat(item.price).toFixed(2)}€ x ${item.quantity}</small>
                            </div>
                            <div class="col-md-4 text-right">
                                <strong>${parseFloat(item.subtotal).toFixed(2)}€</strong>
                            </div>
                        </div>
                    `;
                });
                
                updateOrderSummary(cart);
                
                // Update total price
                const totalPriceElement = document.getElementById('total-price');
                if (totalPriceElement) {
                    totalPriceElement.textContent = data.total.toFixed(2) + '€';
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            if (emptyCart) emptyCart.style.display = 'block';
        });
}

// Update item quantity
function updateQuantity(productId, newQuantity) {
    if (newQuantity <= 0) {
        removeFromCart(productId);
        return;
    }
    
    fetch(CART_API + '?action=update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: newQuantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayCart();
            updateCartCount();
        } else {
            alert('Erreur: ' + data.message);
        }
    })
    .catch(error => console.error('Error:', error));
}

// Remove item from cart
function removeFromCart(productId) {
    fetch(CART_API + '?action=remove', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            product_id: productId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayCart();
            updateCartCount();
        } else {
            alert('Erreur: ' + data.message);
        }
    })
    .catch(error => console.error('Error:', error));
}

// Proceed to shipping
function proceedToShipping() {
    fetch(CART_API + '?action=get')
        .then(response => response.json())
        .then(data => {
            if (data.cart.length === 0) {
                alert('Votre panier est vide!');
                return;
            }
            window.location.href = 'shipping.html';
        })
        .catch(error => console.error('Error:', error));
}

// Update order summary on shipping page
function updateOrderSummary(cart) {
    const orderSummary = document.querySelector('.order-summary');
    
    if (!orderSummary) return;
    
    let summaryHTML = '';
    let total = 0;
    
    cart.forEach(item => {
        summaryHTML += `
            <div class="row mb-2">
                <div class="col-md-8">
                    <span>${item.name}</span><br>
                    <small class="text-muted">${parseFloat(item.price).toFixed(2)}€ x ${item.quantity}</small>
                </div>
                <div class="col-md-4 text-right">
                    <strong>${parseFloat(item.subtotal).toFixed(2)}€</strong>
                </div>
            </div>
        `;
        total += parseFloat(item.subtotal);
    });
    
    orderSummary.innerHTML = summaryHTML;
    
    // Store total for later use
    localStorage.setItem('orderTotal', total.toFixed(2));
    updateTotalPrice();
}

// Display order summary on shipping page
function displayOrderSummary() {
    fetch(CART_API + '?action=get')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateOrderSummary(data.cart);
            }
        })
        .catch(error => console.error('Error:', error));
}

// Update shipping cost
function updateShippingCost() {
    const shippingMethod = document.querySelector('input[name="shipping"]:checked');
    let shippingCost = 0;
    
    if (shippingMethod) {
        if (shippingMethod.value === 'express') {
            shippingCost = 9.99;
        } else if (shippingMethod.value === 'overnight') {
            shippingCost = 19.99;
        }
    }
    
    localStorage.setItem('shippingCost', shippingCost.toFixed(2));
    updateTotalPrice();
    
    const shippingCostElement = document.getElementById('shipping-cost');
    if (shippingCostElement) {
        shippingCostElement.textContent = shippingCost.toFixed(2) + '€';
    }
}

// Update total price with shipping
function updateTotalPrice() {
    const orderTotal = parseFloat(localStorage.getItem('orderTotal')) || 0;
    const shippingCost = parseFloat(localStorage.getItem('shippingCost')) || 0;
    const total = orderTotal + shippingCost;
    
    const totalPriceElement = document.getElementById('total-price');
    if (totalPriceElement) {
        totalPriceElement.textContent = total.toFixed(2) + '€';
    }
}

// Submit order to database
function submitOrder(event) {
    event.preventDefault();
    
    // Validate form
    const form = document.getElementById('shipping-form');
    if (!form.checkValidity()) {
        event.stopPropagation();
        form.classList.add('was-validated');
        return;
    }
    
    // Collect form data
    const orderData = {
        firstName: document.getElementById('firstName').value,
        lastName: document.getElementById('lastName').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        address: document.getElementById('address').value,
        city: document.getElementById('city').value,
        postalCode: document.getElementById('postalCode').value,
        country: document.getElementById('country').value,
        shippingMethod: document.querySelector('input[name="shipping"]:checked').value,
        notes: document.getElementById('notes').value,
        orderTotal: parseFloat(localStorage.getItem('orderTotal')),
        shippingCost: parseFloat(localStorage.getItem('shippingCost')) || 0,
        totalPrice: parseFloat(localStorage.getItem('orderTotal')) + (parseFloat(localStorage.getItem('shippingCost')) || 0)
    };
    
    // Send to server
    fetch(ORDERS_API + '?action=create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(orderData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showOrderConfirmation(data.order);
        } else {
            alert('Erreur: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Une erreur est survenue lors de la création de la commande');
    });
}

// Show order confirmation
function showOrderConfirmation(order) {
    const confirmationHTML = `
        <div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog" aria-labelledby="confirmationLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="confirmationLabel">Commande Confirmée!</h5>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-success">
                            <h4>Merci pour votre commande!</h4>
                            <p>Nous avons reçu votre commande et elle sera traitée rapidement.</p>
                        </div>
                        
                        <h6 class="mt-4">Numéro de Commande: <strong>#${order.id}</strong></h6>
                        
                        <h6 class="mt-4">Détails de la Commande:</h6>
                        <p>
                            <strong>Nom:</strong> ${order.first_name} ${order.last_name}<br>
                            <strong>Email:</strong> ${order.email}<br>
                            <strong>Adresse:</strong> ${order.address}, ${order.postal_code} ${order.city}, ${order.country}<br>
                            <strong>Méthode de Livraison:</strong> ${order.shipping_method === 'standard' ? 'Standard (5-7 jours)' : order.shipping_method === 'express' ? 'Express (2-3 jours)' : 'Livraison 24h'}<br>
                            <strong>Total:</strong> ${parseFloat(order.total_price).toFixed(2)}€
                        </p>
                        
                        <div class="alert alert-info mt-4">
                            <p class="mb-0">Un email de confirmation a été envoyé à <strong>${order.email}</strong>. Vous recevrez un numéro de suivi une fois que votre commande sera expédiée.</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="shop.html" class="btn btn-success">Continuer les Achats</a>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', confirmationHTML);
    const modal = new bootstrap.Modal(document.getElementById('confirmationModal'));
    modal.show();
    
    // Clear localStorage
    localStorage.removeItem('orderTotal');
    localStorage.removeItem('shippingCost');
    
    // Redirect after 5 seconds
    setTimeout(() => {
        window.location.href = 'shop.html';
    }, 5000);
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
    displayCart();
});

// Accordion functionality
$(document).ready(function() {
    var all_panels = $('.templatemo-accordion > li > ul').hide();

    $('.templatemo-accordion > li > a').click(function() {
        var target = $(this).next();
        if (!target.hasClass('active')) {
            all_panels.removeClass('active').slideUp();
            target.addClass('active').slideDown();
        }
        return false;
    });
});
