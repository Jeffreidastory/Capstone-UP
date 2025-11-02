<?php
session_start();
require_once 'connect.php';

// Initialize cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Products - K-FOOD DELIGHTS</title>
    <link rel="stylesheet" href="css/modern-style.css">
    <link rel="stylesheet" href="css/menu-products.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/quantity-modal.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="js/cart-handler.js" defer></script>
    <script src="js/order-handler.js" defer></script>
</head>
<body>


    <div class="menu-container">
        <a href="index.php" class="back-button">
            <i class="fas fa-arrow-left"></i> Back
        </a>
        <div class="menu-header">
            <h1>Our Menu</h1>
            <p>Discover our selection of delicious K-FOOD DELIGHTS</p>
        </div>

        <div class="category-filter">
            <button class="filter-btn active" data-category="all">All</button>
            <?php
            $category_query = "SELECT DISTINCT category_name FROM product_categories ORDER BY category_name";
            $category_result = mysqli_query($conn, $category_query);
            while($category = mysqli_fetch_assoc($category_result)) {
                echo '<button class="filter-btn" data-category="'.strtolower($category['category_name']).'">'.$category['category_name'].'</button>';
            }
            ?>
        </div>

        <div class="products-grid">
            <?php
            $products_query = "SELECT p.*, pc.category_name 
                             FROM products p 
                             LEFT JOIN product_categories pc ON p.category_id = pc.id 
                             WHERE p.stock > 0 
                             ORDER BY p.name";
            $products_result = mysqli_query($conn, $products_query);

            while($product = mysqli_fetch_assoc($products_result)) {
                ?>
                <div class="product-card" data-category="<?php echo strtolower($product['category_name']); ?>">
                    <div class="product-image">
                        <img src="uploaded_img/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                    </div>
                    <div class="product-info">
                        <h3><?php echo $product['name']; ?></h3>
                        <p class="category"><?php echo $product['category_name']; ?></p>
                        <p class="price">₱<?php echo number_format($product['price'] ?? 0, 2); ?></p>
                        <button class="buy-now-btn" data-product-id="<?php echo $product['id']; ?>">
                            Buy Now
                        </button>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>

    <!-- Quantity Modal -->
    <div class="modal-overlay" id="modalOverlay" style="display: none;">
        <div class="quantity-modal" id="quantityModal">
            <div class="modal-header">
                <h3>Select Quantity</h3>
                <p class="stock-status">Available Stock: <span id="availableStock">0</span></p>
            </div>
            <div class="modal-body">
                <div class="quantity-controls">
                    <button id="decreaseBtn" class="quantity-btn">-</button>
                    <input type="number" id="quantityInput" class="quantity-input" value="1" min="1">
                    <button id="increaseBtn" class="quantity-btn">+</button>
                </div>
                <p class="error-message" id="errorMessage"></p>
            </div>
            <div class="modal-buttons">
                <button id="cancelBtn" class="modal-btn cancel-btn">Cancel</button>
                <button id="checkoutBtn" class="modal-btn checkout-btn">Proceed to Checkout</button>
            </div>
        </div>
    </div>
    <!-- Notification Container -->
    <div class="notification" id="notification" style="display: none;">
        <i class="fas fa-check-circle"></i>
        <span id="notificationMessage"></span>
    </div>
    
    <style>
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            background-color: #4CAF50;
            color: white;
            border-radius: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 1000;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .notification i {
            font-size: 20px;
        }

        .notification.error {
            background-color: #f44336;
        }

        .notification.success {
            background-color: #4CAF50;
        }
    </style>

    <script>
        // Category filter functionality
        document.querySelectorAll('.filter-btn').forEach(button => {
            button.addEventListener('click', () => {
                const category = button.dataset.category;
                
                // Update active button
                document.querySelector('.filter-btn.active').classList.remove('active');
                button.classList.add('active');
                
                // Filter products
                document.querySelectorAll('.product-card').forEach(product => {
                    if (category === 'all' || product.dataset.category === category) {
                        product.style.display = 'block';
                    } else {
                        product.style.display = 'none';
                    }
                });
            });
        });

        let currentProductId = null;
        let maxStock = 0;

        // Function to show notification
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            const notificationMessage = document.getElementById('notificationMessage');
            
            notification.className = `notification ${type}`;
            notificationMessage.textContent = message;
            notification.style.display = 'flex';
            
            // Hide notification after 3 seconds
            setTimeout(() => {
                notification.style.display = 'none';
            }, 3000);
        }

        // Function to clear cart items
        function clearCartItems(orderedItems) {
            let cart = JSON.parse(sessionStorage.getItem('cart') || '[]');
            const orderedIds = orderedItems.map(item => item.id);
            cart = cart.filter(item => !orderedIds.includes(item.id));
            sessionStorage.setItem('cart', JSON.stringify(cart));
        }

        // Buy Now functionality
        document.querySelectorAll('.buy-now-btn').forEach(button => {
            button.addEventListener('click', async () => {
                currentProductId = button.dataset.productId;
                
                try {
                    const response = await fetch(`get_product_stock.php?product_id=${currentProductId}`);
                    const data = await response.json();
                    
                    if (data.success) {
                        maxStock = parseInt(data.stock);
                        document.getElementById('availableStock').textContent = maxStock;
                        document.getElementById('quantityInput').value = '1';
                        showModal();
                    } else {
                        showNotification('Error: Could not fetch product stock', 'error');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showNotification('Error: Could not process request', 'error');
                }
            });
        });

        // Modal Controls
        function showModal() {
            modalOverlay.style.display = 'block';
            quantityModal.style.display = 'block';
            errorMessage.style.display = 'none';
        }

        function hideModal() {
            modalOverlay.style.display = 'none';
            quantityModal.style.display = 'none';
            currentProductId = null;
        }

        // Quantity Controls
        decreaseBtn.addEventListener('click', () => {
            let value = parseInt(quantityInput.value) || 0;
            if (value > 1) {
                quantityInput.value = value - 1;
            }
            validateQuantity();
        });

        increaseBtn.addEventListener('click', () => {
            let value = parseInt(quantityInput.value) || 0;
            if (value < maxStock) {
                quantityInput.value = value + 1;
            }
            validateQuantity();
        });

        quantityInput.addEventListener('input', (e) => {
            // Remove any non-numeric characters
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
            validateQuantity();
        });

        function validateQuantity() {
            let value = parseInt(quantityInput.value) || 0;
            
            if (value > maxStock) {
                quantityInput.value = maxStock;
                errorMessage.textContent = `Maximum available stock is ${maxStock}`;
                errorMessage.style.display = 'block';
            } else if (value < 1) {
                quantityInput.value = 1;
                errorMessage.textContent = 'Minimum quantity is 1';
                errorMessage.style.display = 'block';
            } else {
                errorMessage.style.display = 'none';
            }
        }

        // Cancel button
        cancelBtn.addEventListener('click', hideModal);

        // Handle successful order
        window.addEventListener('orderComplete', function(e) {
            if (e.detail && e.detail.orderedItems) {
                // Get current cart
                let cart = JSON.parse(sessionStorage.getItem('cart') || '[]');
                // Get ordered item IDs
                const orderedIds = e.detail.orderedItems.map(item => item.id);
                // Remove ordered items from cart
                cart = cart.filter(item => !orderedIds.includes(item.id));
                // Save updated cart
                sessionStorage.setItem('cart', JSON.stringify(cart));
            }
        });

        // Checkout button
        checkoutBtn.addEventListener('click', async () => {
            try {
                // Check if user is logged in
                const response = await fetch('check_login.php');
                const data = await response.json();

                if (!data.loggedIn) {
                    alert('Please login first to proceed with checkout');
                    window.location.href = 'loginpage.php';
                    return;
                }

                // Get product details
                const quantity = parseInt(quantityInput.value);
                const productCard = document.querySelector(`[data-product-id="${currentProductId}"]`).closest('.product-card');
                const name = productCard.querySelector('h3').textContent;
                const priceText = productCard.querySelector('.price').textContent;
                const price = parseFloat(priceText.replace('₱', ''));
                const image = productCard.querySelector('img').getAttribute('src').split('/').pop();

                // Prepare cart item
                const cartItem = {
                    id: currentProductId,
                    name: name,
                    price: price,
                    image: image,
                    quantity: quantity
                };

                // Store in session storage
                let cart = [cartItem]; // Only this item
                sessionStorage.setItem('cart', JSON.stringify(cart));
                sessionStorage.setItem('selectedItems', JSON.stringify([currentProductId]));
                sessionStorage.setItem('checkoutItems', JSON.stringify([cartItem]));

                hideModal(); // Hide the quantity modal
                window.location.href = 'checkout.php';
            } catch (error) {
                console.error('Error:', error);
                alert('Error: Could not process checkout');
            }
        });

        // Close modal when clicking outside
        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) {
                hideModal();
            }
        });
    </script>
</body>
</html>